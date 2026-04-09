<?php

declare(strict_types=1);

namespace Tests\Integration\Persistence;

use App\Domain\Contact\Address;
use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactNotFoundException;
use App\Domain\Contact\Email;
use App\Domain\Contact\Phone;
use App\Domain\Contact\PhoneType;
use App\Infrastructure\Persistence\Sqlite\SqliteContactRepository;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Test de integración del repositorio SQLite.
 *
 * Usa una base de datos SQLite en memoria (:memory:), por lo que:
 * - No deja archivos residuales
 * - Cada test empieza con la BD limpia
 * - Es muy rápido
 */
class SqliteContactRepositoryTest extends TestCase
{
    private SqliteContactRepository $repository;

    protected function setUp(): void
    {
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec(file_get_contents(__DIR__ . '/../../../database/schema.sql'));

        // Limpiar datos de ejemplo del schema
        $pdo->exec('DELETE FROM addresses');
        $pdo->exec('DELETE FROM emails');
        $pdo->exec('DELETE FROM phones');
        $pdo->exec('DELETE FROM contacts');

        $this->repository = new SqliteContactRepository($pdo);
    }

    public function testGuardarYRecuperarContacto(): void
    {
        $contact = $this->crearContactoDeEjemplo();

        $id = $this->repository->save($contact);
        $this->assertGreaterThan(0, $id);

        $loaded = $this->repository->findById($id);
        $this->assertSame('María', $loaded->name);
        $this->assertSame('García', $loaded->surname);
        $this->assertCount(1, $loaded->phones());
        $this->assertCount(1, $loaded->emails());
        $this->assertCount(1, $loaded->addresses());
    }

    public function testListarTodosLosContactos(): void
    {
        $this->repository->save(new Contact(null, 'Ana', 'B'));
        $this->repository->save(new Contact(null, 'Carlos', 'A'));

        $all = $this->repository->findAll();
        $this->assertCount(2, $all);
        // Ordenados por apellido
        $this->assertSame('A', $all[0]->surname);
    }

    public function testActualizarContacto(): void
    {
        $contact = new Contact(null, 'Old', 'Name');
        $id = $this->repository->save($contact);

        $loaded = $this->repository->findById($id);
        $loaded->rename('New', 'Name');
        $loaded->addPhone(new Phone(null, '999', PhoneType::Fijo));
        $this->repository->save($loaded);

        $updated = $this->repository->findById($id);
        $this->assertSame('New', $updated->name);
        $this->assertCount(1, $updated->phones());
    }

    public function testEliminarContacto(): void
    {
        $id = $this->repository->save(new Contact(null, 'Temp'));

        $this->repository->delete($id);

        $this->expectException(ContactNotFoundException::class);
        $this->repository->findById($id);
    }

    public function testBuscarContactoInexistenteLanzaExcepcion(): void
    {
        $this->expectException(ContactNotFoundException::class);
        $this->repository->findById(9999);
    }

    private function crearContactoDeEjemplo(): Contact
    {
        $contact = new Contact(null, 'María', 'García', 'Nota de prueba');
        $contact->addPhone(new Phone(null, '612345678', PhoneType::Movil, 'Personal'));
        $contact->addEmail(new Email(null, 'maria@test.com', 'Personal'));
        $contact->addAddress(new Address(null, 'Calle Test, 1', '28001', 'Madrid', 'Madrid', 'ES'));

        return $contact;
    }
}
