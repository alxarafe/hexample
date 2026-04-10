<?php

declare(strict_types=1);

namespace App\Domain\Contact\Event;

use App\Domain\Event\DomainEvent;

/**
 * Evento: se ha renombrado un contacto.
 *
 * Este evento se registra en el método rename() del agregado Contact.
 * Captura tanto el nombre anterior como el nuevo, lo que permite
 * a los suscriptores conocer el cambio exacto que se produjo.
 *
 * Ejemplo de reacción:
 * - Log de auditoría: "Contacto 5: 'Juan López' → 'Juan García'"
 */
final readonly class ContactRenamed implements DomainEvent
{
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        private ?int   $contactId,
        private string $oldFullName,
        private string $newFullName,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function eventName(): string
    {
        return 'contact.renamed';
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
            'contact_id'   => $this->contactId,
            'old_full_name' => $this->oldFullName,
            'new_full_name' => $this->newFullName,
        ];
    }
}
