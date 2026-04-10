<?php

declare(strict_types=1);

namespace App\Infrastructure\Event;

use App\Domain\Event\DomainEvent;
use App\Domain\Event\EventDispatcher;

/**
 * ADAPTADOR — Dispatcher de eventos en memoria.
 *
 * CONCEPTO CLAVE — Adaptador (Adapter):
 * Esta clase es un ADAPTADOR que implementa el puerto EventDispatcher.
 * Mantiene los suscriptores en un array en memoria y los ejecuta
 * síncronamente cuando se despacha un evento.
 *
 * Es la implementación más sencilla posible, ideal para:
 * - Desarrollo local
 * - Tests
 * - Aplicaciones sin necesidad de colas de mensajes
 *
 * En una aplicación con mayor escala se podría sustituir por:
 * - RabbitMqEventDispatcher (colas de mensajes)
 * - RedisEventDispatcher (pub/sub)
 * - SymfonyEventDispatcher (integración con framework)
 *
 * ¡Y el dominio y la aplicación NO se enterarían del cambio!
 * Esa es la magia de los puertos y adaptadores.
 */
class InMemoryEventDispatcher implements EventDispatcher
{
    /**
     * Suscriptores por nombre de evento.
     *
     * La clave especial '*' permite suscribirse a TODOS los eventos.
     *
     * @var array<string, callable[]>
     */
    private array $listeners = [];

    /**
     * Registra un suscriptor para un tipo de evento concreto.
     *
     * @param string   $eventName Nombre del evento (ej: "contact.created")
     *                            o "*" para suscribirse a todos.
     * @param callable $listener  Función que recibe el DomainEvent.
     *
     * Ejemplo:
     *     $dispatcher->subscribe('contact.created', function (DomainEvent $e) {
     *         echo "¡Nuevo contacto!";
     *     });
     *
     *     // O para TODOS los eventos:
     *     $dispatcher->subscribe('*', new LogContactActivity($logPath));
     */
    public function subscribe(string $eventName, callable $listener): void
    {
        $this->listeners[$eventName][] = $listener;
    }

    /**
     * Despacha uno o más eventos a sus suscriptores.
     *
     * Para cada evento, se ejecutan:
     * 1. Los suscriptores registrados para ese eventName concreto.
     * 2. Los suscriptores registrados con "*" (wildcard).
     */
    public function dispatch(DomainEvent ...$events): void
    {
        foreach ($events as $event) {
            $name = $event->eventName();

            // Suscriptores específicos para este tipo de evento
            foreach ($this->listeners[$name] ?? [] as $listener) {
                $listener($event);
            }

            // Suscriptores globales (wildcard "*")
            foreach ($this->listeners['*'] ?? [] as $listener) {
                $listener($event);
            }
        }
    }
}
