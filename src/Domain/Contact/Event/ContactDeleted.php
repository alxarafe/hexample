<?php

declare(strict_types=1);

namespace App\Domain\Contact\Event;

use App\Domain\Event\DomainEvent;

/**
 * Evento: se ha eliminado un contacto.
 *
 * NOTA sobre dónde se crea este evento:
 * A diferencia de ContactCreated y ContactRenamed, que se registran
 * DENTRO del agregado Contact, este evento se crea en el
 * DeleteContactHandler (capa de aplicación).
 *
 * ¿Por qué? Porque tras eliminar un contacto, el agregado ya no
 * existe. No tendría sentido pedirle al agregado que registre un
 * evento sobre su propia eliminación.
 *
 * Esta es una decisión de diseño habitual en DDD:
 * los eventos de eliminación los gestiona el caso de uso,
 * no el agregado eliminado.
 */
final readonly class ContactDeleted implements DomainEvent
{
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        private int $contactId,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function eventName(): string
    {
        return 'contact.deleted';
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
            'contact_id' => $this->contactId,
        ];
    }
}
