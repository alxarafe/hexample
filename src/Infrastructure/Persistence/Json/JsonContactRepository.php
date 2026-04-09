<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Json;

use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactNotFoundException;
use App\Domain\Contact\ContactRepository;

/**
 * ADAPTADOR de persistencia — Implementación JSON en disco.
 *
 * CONCEPTO CLAVE — Intercambiabilidad de adaptadores:
 * Este adaptador implementa LA MISMA interfaz (ContactRepository)
 * que SqliteContactRepository, pero almacena los datos en un
 * archivo JSON plano en disco.
 *
 * Esto demuestra la VENTAJA PRINCIPAL de la arquitectura hexagonal:
 * puedes cambiar completamente la tecnología de persistencia
 * SIN TOCAR ni una sola línea del dominio ni de la aplicación.
 *
 * Para cambiar de SQLite a JSON solo hay que cambiar qué adaptador
 * se inyecta al crear los handlers. El resto funciona igual.
 */
class JsonContactRepository implements ContactRepository
{
    /** @var Contact[] indexados por ID */
    private array $contacts = [];

    /** Auto-incremento manual */
    private int $nextId = 1;

    public function __construct(
        private string $filePath,
    ) {
        $this->load();
    }

    public function save(Contact $contact): int
    {
        if ($contact->id !== null) {
            // Actualizar existente
            if (!isset($this->contacts[$contact->id])) {
                throw ContactNotFoundException::withId($contact->id);
            }
            $this->contacts[$contact->id] = $contact;

            $this->persist();

            return $contact->id;
        }

        // Crear nuevo: asignar ID
        $id = $this->nextId++;

        // Recrear el contacto con el ID asignado
        $data       = $contact->toArray();
        $data['id'] = $id;
        $saved      = Contact::fromArray($data);

        $this->contacts[$id] = $saved;
        $this->persist();

        return $id;
    }

    public function findById(int $id): Contact
    {
        if (!isset($this->contacts[$id])) {
            throw ContactNotFoundException::withId($id);
        }

        return $this->contacts[$id];
    }

    /**
     * @return Contact[]
     */
    public function findAll(): array
    {
        // Ordenar por apellido + nombre (como en SQLite)
        $contacts = array_values($this->contacts);
        usort($contacts, fn(Contact $a, Contact $b) =>
            ($a->surname . $a->name) <=> ($b->surname . $b->name)
        );

        return $contacts;
    }

    public function delete(int $id): void
    {
        if (!isset($this->contacts[$id])) {
            throw ContactNotFoundException::withId($id);
        }

        unset($this->contacts[$id]);
        $this->persist();
    }

    // ── Persistencia en archivo JSON ────────────────────────

    /**
     * Carga los contactos desde el archivo JSON.
     * Si el archivo no existe, empieza en vacío.
     */
    private function load(): void
    {
        if (!file_exists($this->filePath)) {
            return;
        }

        $json = file_get_contents($this->filePath);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            return;
        }

        $this->nextId = $data['next_id'] ?? 1;

        foreach ($data['contacts'] ?? [] as $contactData) {
            $contact = Contact::fromArray($contactData);
            $this->contacts[$contact->id] = $contact;
        }
    }

    /**
     * Escribe todos los contactos al archivo JSON.
     */
    private function persist(): void
    {
        $dir = dirname($this->filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $data = [
            'next_id'  => $this->nextId,
            'contacts' => array_map(
                fn(Contact $c) => $c->toArray(),
                array_values($this->contacts),
            ),
        ];

        file_put_contents(
            $this->filePath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        );
    }
}
