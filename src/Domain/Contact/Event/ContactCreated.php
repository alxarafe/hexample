<?php

declare(strict_types=1);

namespace App\Domain\Contact\Event;

use App\Domain\Event\DomainEvent;

/**
 * Evento: se ha creado un nuevo contacto.
 *
 * Este evento se registra en el constructor del agregado Contact
 * cuando se crea un contacto NUEVO (id = null).
 *
 * NO se registra al rehidratar un contacto desde la base de datos
 * (fromArray), porque eso no es una acción nueva, sino una
 * reconstrucción del estado existente.
 *
 * Posibles reacciones a este evento:
 * - Registrar la actividad en un log de auditoría.
 * - Enviar una notificación al administrador.
 * - Actualizar contadores o estadísticas.
 * - Sincronizar con un sistema externo (CRM, etc.).
 *
 * Todas estas reacciones se implementan como SUSCRIPTORES,
 * sin tocar el código del dominio ni del handler.
 */
final readonly class ContactCreated implements DomainEvent
{
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        private string $name,
        private string $surname,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function eventName(): string
    {
        return 'contact.created';
    }

    public function occurredAt(): \DateTimeImmutable
    {
        return $this->occurredAt;
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'name'    => $this->name,
            'surname' => $this->surname,
        ];
    }
}
