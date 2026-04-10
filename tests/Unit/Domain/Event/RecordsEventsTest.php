<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Event;

use App\Domain\Event\DomainEvent;
use App\Domain\Event\RecordsEvents;
use PHPUnit\Framework\TestCase;

/**
 * Tests del trait RecordsEvents.
 *
 * Verifica el patrón Record-Release:
 * - Los eventos se acumulan correctamente.
 * - releaseEvents() devuelve todos y vacía la cola.
 * - Múltiples llamadas a releaseEvents() no duplican eventos.
 */
class RecordsEventsTest extends TestCase
{
    public function testRecordYReleaseEventos(): void
    {
        $aggregate = new class {
            use RecordsEvents;

            public function doSomething(): void
            {
                $this->recordEvent(new FakeDomainEvent('test.action'));
            }
        };

        // Sin acciones, no hay eventos
        $this->assertEmpty($aggregate->releaseEvents());

        // Tras una acción, hay un evento
        $aggregate->doSomething();
        $events = $aggregate->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertSame('test.action', $events[0]->eventName());
    }

    public function testReleaseVaciaLaCola(): void
    {
        $aggregate = new class {
            use RecordsEvents;

            public function doSomething(): void
            {
                $this->recordEvent(new FakeDomainEvent('test.action'));
            }
        };

        $aggregate->doSomething();
        $aggregate->doSomething();

        // Primera llamada: 2 eventos
        $events = $aggregate->releaseEvents();
        $this->assertCount(2, $events);

        // Segunda llamada: cola vacía
        $this->assertEmpty($aggregate->releaseEvents());
    }

    public function testMultiplesEventosSeMantienen(): void
    {
        $aggregate = new class {
            use RecordsEvents;

            public function action1(): void
            {
                $this->recordEvent(new FakeDomainEvent('action.one'));
            }

            public function action2(): void
            {
                $this->recordEvent(new FakeDomainEvent('action.two'));
            }
        };

        $aggregate->action1();
        $aggregate->action2();

        $events = $aggregate->releaseEvents();

        $this->assertCount(2, $events);
        $this->assertSame('action.one', $events[0]->eventName());
        $this->assertSame('action.two', $events[1]->eventName());
    }
}

/**
 * Evento de dominio falso para los tests.
 */
class FakeDomainEvent implements DomainEvent
{
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        private string $name,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function eventName(): string
    {
        return $this->name;
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }

    public function payload(): array
    {
        return ['name' => $this->name];
    }
}
