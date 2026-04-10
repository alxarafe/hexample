<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Contact;

use App\Domain\Contact\Contact;
use App\Domain\Contact\Event\ContactCreated;
use App\Domain\Contact\Event\ContactRenamed;
use PHPUnit\Framework\TestCase;

/**
 * Tests de los eventos de dominio del agregado Contact.
 *
 * Verifica que:
 * - Al crear un contacto NUEVO se registra ContactCreated.
 * - Al renombrar un contacto se registra ContactRenamed.
 * - Al rehidratar con fromArray() NO se generan eventos.
 */
class ContactEventsTest extends TestCase
{
    public function testCrearContactoNuevoRegistraContactCreated(): void
    {
        $contact = new Contact(null, 'María', 'García');
        $events  = $contact->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(ContactCreated::class, $events[0]);
        $this->assertSame('contact.created', $events[0]->eventName());

        $payload = $events[0]->payload();
        $this->assertSame('María', $payload['name']);
        $this->assertSame('García', $payload['surname']);
    }

    public function testCrearContactoConIdNoRegistraEvento(): void
    {
        // Simula rehidratación: el contacto ya existe (tiene ID)
        $contact = new Contact(5, 'Existente');
        $events  = $contact->releaseEvents();

        $this->assertEmpty($events);
    }

    public function testRenombrarRegistraContactRenamed(): void
    {
        $contact = new Contact(1, 'Juan', 'López');
        $contact->releaseEvents(); // Limpiar el evento de creación (tiene id=1, no habrá)

        $contact->rename('Juan', 'García');
        $events = $contact->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(ContactRenamed::class, $events[0]);
        $this->assertSame('contact.renamed', $events[0]->eventName());

        $payload = $events[0]->payload();
        $this->assertSame(1, $payload['contact_id']);
        $this->assertSame('Juan López', $payload['old_full_name']);
        $this->assertSame('Juan García', $payload['new_full_name']);
    }

    public function testFromArrayNoRegistraEventos(): void
    {
        $data = [
            'id'         => 10,
            'name'       => 'Rehidratado',
            'surname'    => 'Desde BD',
            'notes'      => '',
            'created_at' => '2024-01-01 00:00:00',
            'updated_at' => '2024-01-01 00:00:00',
            'phones'     => [],
            'emails'     => [],
            'addresses'  => [],
        ];

        $contact = Contact::fromArray($data);
        $events  = $contact->releaseEvents();

        $this->assertEmpty($events, 'fromArray() no debe generar eventos de dominio');
    }

    public function testMultiplesAccionesAcumulanEventos(): void
    {
        $contact = new Contact(null, 'Ana', 'Ruiz');
        // ContactCreated ya registrado

        $contact->rename('Ana María', 'Ruiz');
        // ContactRenamed registrado

        $events = $contact->releaseEvents();

        $this->assertCount(2, $events);
        $this->assertInstanceOf(ContactCreated::class, $events[0]);
        $this->assertInstanceOf(ContactRenamed::class, $events[1]);
    }

    public function testEventoTieneTimestamp(): void
    {
        $before  = new \DateTimeImmutable();
        $contact = new Contact(null, 'Test');
        $after   = new \DateTimeImmutable();

        $events = $contact->releaseEvents();
        $this->assertCount(1, $events);

        $occurredAt = $events[0]->occurredAt();
        $this->assertGreaterThanOrEqual($before, $occurredAt);
        $this->assertLessThanOrEqual($after, $occurredAt);
    }
}
