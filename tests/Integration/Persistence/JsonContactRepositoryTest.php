<?php

declare(strict_types=1);

namespace Tests\Integration\Persistence;

use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactNotFoundException;
use App\Domain\Contact\Email;
use App\Domain\Contact\Phone;
use App\Domain\Contact\PhoneType;
use App\Infrastructure\Persistence\Json\JsonContactRepository;
use PHPUnit\Framework\TestCase;

/**
 * Test de integración del repositorio JSON.
 *
 * Usa un archivo temporal que se elimina al finalizar cada test.
 */
class JsonContactRepositoryTest extends TestCase
{
    private string $tmpFile;

    protected function setUp(): void
    {
        $this->tmpFile = sys_get_temp_dir() . '/hexample_test_' . uniqid() . '.json';
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tmpFile)) {
            unlink($this->tmpFile);
        }
    }

    public function testGuardarYRecuperarContacto(): void
    {
        $repo = new JsonContactRepository($this->tmpFile);

        $contact = new Contact(null, 'Test', 'User');
        $contact->addPhone(new Phone(null, '555', PhoneType::Movil));
        $contact->addEmail(new Email(null, 'test@test.com'));

        $id = $repo->save($contact);
        $this->assertSame(1, $id);

        // Crear nueva instancia para forzar lectura del archivo
        $repo2  = new JsonContactRepository($this->tmpFile);
        $loaded = $repo2->findById($id);

        $this->assertSame('Test', $loaded->name);
        $this->assertCount(1, $loaded->phones());
        $this->assertCount(1, $loaded->emails());
    }

    public function testListarContactos(): void
    {
        $repo = new JsonContactRepository($this->tmpFile);
        $repo->save(new Contact(null, 'B', 'Segundo'));
        $repo->save(new Contact(null, 'A', 'Primero'));

        $all = $repo->findAll();
        $this->assertCount(2, $all);
        $this->assertSame('Primero', $all[0]->surname);
    }

    public function testEliminarContacto(): void
    {
        $repo = new JsonContactRepository($this->tmpFile);
        $id   = $repo->save(new Contact(null, 'Temp'));

        $repo->delete($id);

        $this->expectException(ContactNotFoundException::class);
        $repo->findById($id);
    }

    public function testPersistenciaEnDisco(): void
    {
        // Guardar con una instancia
        $repo1 = new JsonContactRepository($this->tmpFile);
        $repo1->save(new Contact(null, 'Persistente'));

        // Verificar que el archivo existe
        $this->assertFileExists($this->tmpFile);

        // Leer con otra instancia (simula reinicio)
        $repo2 = new JsonContactRepository($this->tmpFile);
        $all   = $repo2->findAll();
        $this->assertCount(1, $all);
        $this->assertSame('Persistente', $all[0]->name);
    }
}
