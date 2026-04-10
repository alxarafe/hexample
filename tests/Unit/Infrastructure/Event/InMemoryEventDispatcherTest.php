<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Event;

use App\Domain\Event\DomainEvent;
use App\Infrastructure\Event\InMemoryEventDispatcher;
use PHPUnit\Framework\TestCase;

/**
 * Tests del InMemoryEventDispatcher.
 *
 * Verifica que:
 * - Los suscriptores específicos reciben sus eventos.
 * - Los suscriptores globales (*) reciben todos los eventos.
 * - Los suscriptores no relacionados NO reciben eventos ajenos.
 */
class InMemoryEventDispatcherTest extends TestCase
{
    public function testSuscriptorEspecificoRecibeEvento(): void
    {
        $dispatcher = new InMemoryEventDispatcher();
        $received   = [];

        $dispatcher->subscribe('contact.created', function (DomainEvent $e) use (&$received) {
            $received[] = $e;
        });

        $event = $this->createFakeEvent('contact.created');
        $dispatcher->dispatch($event);

        $this->assertCount(1, $received);
        $this->assertSame($event, $received[0]);
    }

    public function testSuscriptorGlobalRecibeTodasLosEventos(): void
    {
        $dispatcher = new InMemoryEventDispatcher();
        $received   = [];

        $dispatcher->subscribe('*', function (DomainEvent $e) use (&$received) {
            $received[] = $e;
        });

        $dispatcher->dispatch(
            $this->createFakeEvent('contact.created'),
            $this->createFakeEvent('contact.renamed'),
        );

        $this->assertCount(2, $received);
        $this->assertSame('contact.created', $received[0]->eventName());
        $this->assertSame('contact.renamed', $received[1]->eventName());
    }

    public function testSuscriptorNoRelacionadoNoRecibeEvento(): void
    {
        $dispatcher = new InMemoryEventDispatcher();
        $received   = [];

        $dispatcher->subscribe('contact.deleted', function (DomainEvent $e) use (&$received) {
            $received[] = $e;
        });

        $dispatcher->dispatch($this->createFakeEvent('contact.created'));

        $this->assertEmpty($received);
    }

    public function testSinSuscriptoresNoPasaNada(): void
    {
        $dispatcher = new InMemoryEventDispatcher();

        // No debería lanzar ninguna excepción
        $dispatcher->dispatch($this->createFakeEvent('contact.created'));

        $this->assertTrue(true); // Si llegamos aquí, todo bien
    }

    public function testMultiplesSuscriptoresParaMismoEvento(): void
    {
        $dispatcher = new InMemoryEventDispatcher();
        $counter    = 0;

        $dispatcher->subscribe('contact.created', function () use (&$counter) {
            $counter++;
        });
        $dispatcher->subscribe('contact.created', function () use (&$counter) {
            $counter++;
        });

        $dispatcher->dispatch($this->createFakeEvent('contact.created'));

        $this->assertSame(2, $counter);
    }

    public function testCombinacionEspecificoYGlobal(): void
    {
        $dispatcher    = new InMemoryEventDispatcher();
        $specificCalls = 0;
        $globalCalls   = 0;

        $dispatcher->subscribe('contact.created', function () use (&$specificCalls) {
            $specificCalls++;
        });
        $dispatcher->subscribe('*', function () use (&$globalCalls) {
            $globalCalls++;
        });

        $dispatcher->dispatch($this->createFakeEvent('contact.created'));

        $this->assertSame(1, $specificCalls);
        $this->assertSame(1, $globalCalls);
    }

    private function createFakeEvent(string $name): DomainEvent
    {
        return new class($name) implements DomainEvent {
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
        };
    }
}
