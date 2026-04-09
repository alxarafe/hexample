<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Sqlite;

use App\Domain\Contact\Address;
use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactNotFoundException;
use App\Domain\Contact\ContactRepository;
use App\Domain\Contact\Email;
use App\Domain\Contact\Phone;
use App\Domain\Contact\PhoneType;
use PDO;

/**
 * ADAPTADOR de persistencia — Implementación SQLite (vía PDO).
 *
 * CONCEPTO CLAVE — Adaptador (Adapter):
 * Esta clase IMPLEMENTA el puerto ContactRepository usando SQLite.
 * Es un "adaptador de salida" (driven adapter) porque es invocado
 * por la aplicación, no por el usuario.
 *
 * Observa cómo el dominio (Contact, Phone, Email, Address) no sabe
 * NADA de SQL, PDO ni SQLite. Todo el "mapeo" entre objetos de dominio
 * y filas de la base de datos ocurre AQUÍ, en el adaptador.
 *
 * Si mañana quisiéramos usar PostgreSQL, crearíamos otro adaptador
 * que implemente la misma interfaz ContactRepository.
 */
class SqliteContactRepository implements ContactRepository
{
    public function __construct(
        private PDO $pdo,
    ) {
        // Activar claves foráneas en SQLite (están desactivadas por defecto)
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Guarda un contacto con todas sus relaciones.
     * Si tiene ID, actualiza. Si no, inserta.
     */
    public function save(Contact $contact): int
    {
        $this->pdo->beginTransaction();

        try {
            if ($contact->id !== null) {
                $this->update($contact);
                $contactId = $contact->id;
            } else {
                $contactId = $this->insert($contact);
            }

            // Guardar hijos: estrategia "borrar y recrear"
            // (Sencilla y perfecta para enseñar. En producción se
            //  usaría diff + merge para mayor rendimiento.)
            $this->deleteChildren($contactId);
            $this->insertPhones($contactId, $contact->phones());
            $this->insertEmails($contactId, $contact->emails());
            $this->insertAddresses($contactId, $contact->addresses());

            $this->pdo->commit();

            return $contactId;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function findById(int $id): Contact
    {
        $stmt = $this->pdo->prepare('SELECT * FROM contacts WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            throw ContactNotFoundException::withId($id);
        }

        return $this->hydrate($row);
    }

    /**
     * @return Contact[]
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM contacts ORDER BY surname, name');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn(array $row) => $this->hydrate($row), $rows);
    }

    public function delete(int $id): void
    {
        // Verificar que existe
        $this->findById($id);

        // ON DELETE CASCADE se encarga de los hijos
        $stmt = $this->pdo->prepare('DELETE FROM contacts WHERE id = ?');
        $stmt->execute([$id]);
    }

    // ── Métodos privados ─────────────────────────────────────

    private function insert(Contact $contact): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO contacts (name, surname, notes, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $contact->name,
            $contact->surname,
            $contact->notes,
            $contact->createdAt,
            $contact->updatedAt,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function update(Contact $contact): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE contacts SET name = ?, surname = ?, notes = ?, updated_at = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $contact->name,
            $contact->surname,
            $contact->notes,
            $contact->updatedAt,
            $contact->id,
        ]);
    }

    private function deleteChildren(int $contactId): void
    {
        $this->pdo->prepare('DELETE FROM phones    WHERE contact_id = ?')->execute([$contactId]);
        $this->pdo->prepare('DELETE FROM emails    WHERE contact_id = ?')->execute([$contactId]);
        $this->pdo->prepare('DELETE FROM addresses WHERE contact_id = ?')->execute([$contactId]);
    }

    /**
     * @param Phone[] $phones
     */
    private function insertPhones(int $contactId, array $phones): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO phones (contact_id, number, type, label) VALUES (?, ?, ?, ?)'
        );
        foreach ($phones as $phone) {
            $stmt->execute([
                $contactId,
                $phone->number,
                $phone->type->value,
                $phone->label,
            ]);
        }
    }

    /**
     * @param Email[] $emails
     */
    private function insertEmails(int $contactId, array $emails): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO emails (contact_id, email, label) VALUES (?, ?, ?)'
        );
        foreach ($emails as $email) {
            $stmt->execute([
                $contactId,
                $email->email,
                $email->label,
            ]);
        }
    }

    /**
     * @param Address[] $addresses
     */
    private function insertAddresses(int $contactId, array $addresses): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO addresses (contact_id, street, zip, city, province, country_code, type)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($addresses as $address) {
            $stmt->execute([
                $contactId,
                $address->street,
                $address->zip,
                $address->city,
                $address->province,
                $address->countryCode,
                $address->type,
            ]);
        }
    }

    /**
     * Hidrata un contacto completo desde una fila de BD + sus hijos.
     *
     * "Hidratar" = transformar datos crudos (filas SQL) en objetos de dominio.
     *
     * @param array<string, mixed> $row
     */
    private function hydrate(array $row): Contact
    {
        $contactId = (int) $row['id'];

        $contact = new Contact(
            id:        $contactId,
            name:      $row['name'],
            surname:   $row['surname'],
            notes:     $row['notes'],
            createdAt: $row['created_at'],
            updatedAt: $row['updated_at'],
        );

        // Cargar teléfonos
        $stmt = $this->pdo->prepare('SELECT * FROM phones WHERE contact_id = ?');
        $stmt->execute([$contactId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $phoneRow) {
            $contact->addPhone(new Phone(
                id:     (int) $phoneRow['id'],
                number: $phoneRow['number'],
                type:   PhoneType::from($phoneRow['type']),
                label:  $phoneRow['label'],
            ));
        }

        // Cargar emails
        $stmt = $this->pdo->prepare('SELECT * FROM emails WHERE contact_id = ?');
        $stmt->execute([$contactId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $emailRow) {
            $contact->addEmail(new Email(
                id:    (int) $emailRow['id'],
                email: $emailRow['email'],
                label: $emailRow['label'],
            ));
        }

        // Cargar direcciones
        $stmt = $this->pdo->prepare('SELECT * FROM addresses WHERE contact_id = ?');
        $stmt->execute([$contactId]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $addrRow) {
            $contact->addAddress(new Address(
                id:          (int) $addrRow['id'],
                street:      $addrRow['street'],
                zip:         $addrRow['zip'],
                city:        $addrRow['city'],
                province:    $addrRow['province'],
                countryCode: $addrRow['country_code'],
                type:        $addrRow['type'],
            ));
        }

        return $contact;
    }
}
