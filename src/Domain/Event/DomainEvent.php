<?php

declare(strict_types=1);

namespace App\Domain\Event;

/**
 * Interfaz base para todos los eventos de dominio.
 *
 * CONCEPTO CLAVE — Evento de Dominio (Domain Event):
 * Un evento de dominio es un objeto inmutable que representa
 * un HECHO que ya ocurrió dentro del dominio. Ejemplos:
 *   - "Se creó un contacto"
 *   - "Se renombró un contacto"
 *   - "Se eliminó un contacto"
 *
 * DIFERENCIA con un Command:
 * - Command = INTENCIÓN futura ("quiero crear un contacto")
 * - Event   = HECHO pasado   ("se ha creado un contacto")
 *
 * Los eventos permiten:
 * 1. Desacoplar el dominio de las reacciones (enviar email, auditar, etc.)
 * 2. Cumplir el principio Open/Closed: añadir reacciones sin tocar código existente.
 * 3. Registrar un historial de lo que ha ocurrido en el sistema.
 *
 * @see https://martinfowler.com/eaaDev/DomainEvent.html
 */
interface DomainEvent
{
    /**
     * Nombre descriptivo del evento (ej: "contact.created").
     *
     * Utilizado por el dispatcher para enrutar el evento
     * a los suscriptores interesados.
     */
    public function eventName(): string;

    /**
     * Momento exacto en que ocurrió el evento.
     *
     * Usamos DateTimeImmutable para garantizar que el timestamp
     * no pueda ser modificado una vez creado el evento.
     */
    public function occurredAt(): \DateTimeImmutable;

    /**
     * Datos serializables del evento.
     *
     * Contiene toda la información relevante del hecho ocurrido.
     * Debe ser serializable a JSON para poder almacenarse o
     * transmitirse si fuera necesario.
     *
     * @return array<string, mixed>
     */
    public function payload(): array;
}
