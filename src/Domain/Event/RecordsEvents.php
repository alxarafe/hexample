<?php

declare(strict_types=1);

namespace App\Domain\Event;

/**
 * Trait que permite a un agregado ACUMULAR eventos de dominio.
 *
 * CONCEPTO CLAVE — Patrón Record-Release-Dispatch:
 * 1. RECORD: El agregado registra eventos internamente cuando algo ocurre.
 * 2. RELEASE: El handler obtiene los eventos acumulados con releaseEvents().
 * 3. DISPATCH: El handler pasa los eventos al EventDispatcher para notificar
 *    a los suscriptores.
 *
 * ¿Por qué acumular y no despachar inmediatamente?
 * Porque el agregado pertenece al dominio y NO debe conocer la infraestructura.
 * El dispatch lo realiza la capa de aplicación (el handler), que sí tiene
 * acceso al puerto EventDispatcher.
 *
 * Uso típico en un agregado:
 *
 *     class Contact {
 *         use RecordsEvents;
 *
 *         public function rename(string $name): void {
 *             $this->name = $name;
 *             $this->recordEvent(new ContactRenamed($this->id, $name));
 *         }
 *     }
 *
 * Y en el handler:
 *
 *     $this->repository->save($contact);
 *     $this->dispatcher->dispatch(...$contact->releaseEvents());
 */
trait RecordsEvents
{
    /** @var DomainEvent[] */
    private array $recordedEvents = [];

    /**
     * Registra un evento de dominio.
     *
     * Se usa dentro del agregado cuando ocurre un hecho relevante.
     * El evento queda en cola hasta que alguien llame a releaseEvents().
     */
    protected function recordEvent(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    /**
     * Devuelve todos los eventos acumulados y vacía la cola.
     *
     * El handler llama a este método DESPUÉS de persistir el agregado.
     * Es importante vaciar la cola para evitar que los eventos se
     * despachen más de una vez.
     *
     * @return DomainEvent[]
     */
    public function releaseEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }
}
