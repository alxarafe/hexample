<?php

declare(strict_types=1);

namespace App\Domain\Event;

/**
 * PUERTO de salida — Interfaz para despachar eventos de dominio.
 *
 * CONCEPTO CLAVE — Puerto (Port):
 * Al igual que ContactRepository, esta interfaz es un PUERTO.
 * Define QUÉ necesita la aplicación (despachar eventos),
 * pero NO CÓMO se implementa.
 *
 * La infraestructura proporcionará el ADAPTADOR:
 * - InMemoryEventDispatcher (para desarrollo y tests)
 * - Futuro: RabbitMqEventDispatcher, RedisEventDispatcher, etc.
 *
 * Esto es la esencia de la arquitectura hexagonal:
 * el dominio/aplicación define la interfaz,
 * la infraestructura la implementa.
 */
interface EventDispatcher
{
    /**
     * Despacha uno o más eventos de dominio a los suscriptores registrados.
     *
     * Se usa en los handlers DESPUÉS de persistir el agregado:
     *
     *     $this->repository->save($contact);
     *     $this->dispatcher->dispatch(...$contact->releaseEvents());
     */
    public function dispatch(DomainEvent ...$events): void;
}
