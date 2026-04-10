<?php

declare(strict_types=1);

namespace App\Application\EventSubscriber;

use App\Domain\Event\DomainEvent;

/**
 * Suscriptor que registra la actividad de contactos en un log.
 *
 * CONCEPTO CLAVE — Suscriptor de eventos (Event Subscriber):
 * Un suscriptor es una función o clase que REACCIONA a un evento
 * de dominio. Se registra en el EventDispatcher y se ejecuta
 * automáticamente cuando ocurre el evento.
 *
 * VENTAJA — Principio Open/Closed:
 * Si mañana queremos enviar un email cuando se crea un contacto,
 * simplemente creamos un nuevo suscriptor y lo registramos.
 * NO tocamos el handler ni el dominio.
 *
 * Este suscriptor es un ejemplo didáctico que simplemente escribe
 * en un fichero de log. En una aplicación real podría:
 * - Enviar notificaciones por email
 * - Publicar en una cola de mensajes
 * - Actualizar un índice de búsqueda
 * - Sincronizar con un CRM externo
 * - Generar estadísticas en tiempo real
 */
class LogContactActivity
{
    public function __construct(
        private string $logPath,
    ) {}

    /**
     * Maneja cualquier evento de dominio escribiéndolo en el log.
     *
     * Se usa como callable: $dispatcher->subscribe('*', $logger);
     */
    public function __invoke(DomainEvent $event): void
    {
        $line = sprintf(
            "[%s] %s — %s\n",
            $event->occurredAt()->format('Y-m-d H:i:s'),
            $event->eventName(),
            json_encode($event->payload(), JSON_UNESCAPED_UNICODE),
        );

        // Asegurar que existe el directorio
        $dir = dirname($this->logPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($this->logPath, $line, FILE_APPEND | LOCK_EX);
    }
}
