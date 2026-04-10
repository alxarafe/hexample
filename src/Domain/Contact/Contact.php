<?php

declare(strict_types=1);

namespace App\Domain\Contact;

use App\Domain\Contact\Event\ContactCreated;
use App\Domain\Contact\Event\ContactRenamed;
use App\Domain\Event\RecordsEvents;

/**
 * Entidad raíz del agregado Contacto.
 *
 * CONCEPTO CLAVE — Agregado (Aggregate Root):
 * El Contacto es la entidad raíz que agrupa y protege la consistencia
 * de sus hijos: teléfonos, emails y direcciones.
 *
 * Toda operación sobre los hijos DEBE pasar por el Contacto.
 * No se puede crear un teléfono suelto sin contacto.
 *
 * El repositorio (puerto) trabaja con el agregado completo:
 * guarda y recupera el contacto CON todos sus hijos.
 */
class Contact
{
    use RecordsEvents;

    /** @var Phone[] */
    private array $phones = [];

    /** @var Email[] */
    private array $emails = [];

    /** @var Address[] */
    private array $addresses = [];

    public function __construct(
        public readonly ?int   $id,
        public private(set) string $name,
        public private(set) string $surname   = '',
        public private(set) string $notes     = '',
        public private(set) ?string $createdAt = null,
        public private(set) ?string $updatedAt = null,
    ) {
        $this->assertNameNotEmpty($name);
        $this->createdAt ??= date('Y-m-d H:i:s');
        $this->updatedAt ??= date('Y-m-d H:i:s');

        // Registrar evento solo al CREAR un contacto nuevo (id = null).
        // Cuando se rehidrata desde BD (fromArray pasa un id),
        // NO se debe generar evento: no es una acción nueva.
        if ($this->id === null) {
            $this->recordEvent(new ContactCreated($this->name, $this->surname));
        }
    }

    public string $fullName {
        get => trim("{$this->name} {$this->surname}");
    }

    // ── Teléfonos ────────────────────────────────────────────

    /** @return Phone[] */
    public function phones(): array
    {
        return $this->phones;
    }

    public function addPhone(Phone $phone): void
    {
        $this->phones[] = $phone;
        $this->touch();
    }

    /**
     * @param Phone[] $phones
     */
    public function setPhones(array $phones): void
    {
        $this->phones = $phones;
    }

    // ── Emails ───────────────────────────────────────────────

    /** @return Email[] */
    public function emails(): array
    {
        return $this->emails;
    }

    public function addEmail(Email $email): void
    {
        $this->emails[] = $email;
        $this->touch();
    }

    /**
     * @param Email[] $emails
     */
    public function setEmails(array $emails): void
    {
        $this->emails = $emails;
    }

    // ── Direcciones ──────────────────────────────────────────

    /** @return Address[] */
    public function addresses(): array
    {
        return $this->addresses;
    }

    public function addAddress(Address $address): void
    {
        $this->addresses[] = $address;
        $this->touch();
    }

    /**
     * @param Address[] $addresses
     */
    public function setAddresses(array $addresses): void
    {
        $this->addresses = $addresses;
    }

    // ── Mutadores ────────────────────────────────────────────

    public function rename(string $name, string $surname = ''): void
    {
        $this->assertNameNotEmpty($name);
        $oldFullName    = $this->fullName;
        $this->name     = $name;
        $this->surname  = $surname;
        $this->touch();

        $this->recordEvent(new ContactRenamed($this->id, $oldFullName, $this->fullName));
    }

    public function updateNotes(string $notes): void
    {
        $this->notes = $notes;
        $this->touch();
    }

    // ── Serialización ────────────────────────────────────────

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'surname'    => $this->surname,
            'notes'      => $this->notes,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'phones'     => array_map(fn(Phone $p)   => $p->toArray(), $this->phones),
            'emails'     => array_map(fn(Email $e)    => $e->toArray(), $this->emails),
            'addresses'  => array_map(fn(Address $a)  => $a->toArray(), $this->addresses),
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $contact = new self(
            id:        $data['id'] ?? null,
            name:      $data['name'],
            surname:   $data['surname'] ?? '',
            notes:     $data['notes'] ?? '',
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
        );

        foreach ($data['phones'] ?? [] as $phone) {
            $contact->addPhone(Phone::fromArray($phone));
        }

        foreach ($data['emails'] ?? [] as $email) {
            $contact->addEmail(Email::fromArray($email));
        }

        foreach ($data['addresses'] ?? [] as $address) {
            $contact->addAddress(Address::fromArray($address));
        }

        // Restaurar updatedAt original (addPhone/addEmail/addAddress hace touch)
        $contact->updatedAt = $data['updated_at'] ?? $contact->updatedAt;

        return $contact;
    }

    // ── Internos ─────────────────────────────────────────────

    /**
     * Actualiza la marca de tiempo de última modificación.
     */
    private function touch(): void
    {
        $this->updatedAt = date('Y-m-d H:i:s');
    }

    private function assertNameNotEmpty(string $name): void
    {
        if (trim($name) === '') {
            throw new \InvalidArgumentException(
                'El nombre del contacto no puede estar vacío.'
            );
        }
    }
}
