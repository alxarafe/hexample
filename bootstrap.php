<?php

declare(strict_types=1);

/**
 * Bootstrap — Inicialización y construcción de dependencias.
 *
 * Carga la configuración y crea las instancias del repositorio
 * y del dispatcher de eventos según la configuración.
 *
 * Este archivo es incluido por ambos front controllers (index.php y api.php).
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;
use App\Infrastructure\Persistence\Sqlite\SqliteContactRepository;
use App\Infrastructure\Persistence\Json\JsonContactRepository;
use App\Infrastructure\Event\InMemoryEventDispatcher;
use App\Application\EventSubscriber\LogContactActivity;

$config = require __DIR__ . '/config.php';

/**
 * Crea el repositorio adecuado según la configuración.
 *
 * CONCEPTO CLAVE — Inyección de dependencias manual:
 * Aquí "inyectamos" el adaptador concreto. En una aplicación
 * con framework se usaría un contenedor de inyección de dependencias.
 */
function createRepository(array $config): ContactRepository
{
    return match ($config['storage']) {
        'sqlite' => createSqliteRepository($config),
        'json'   => createJsonRepository($config),
        default  => throw new \RuntimeException(
            "Tipo de almacenamiento no soportado: {$config['storage']}"
        ),
    };
}

function createSqliteRepository(array $config): SqliteContactRepository
{
    $dbPath = $config['sqlite_path'];
    $isNew  = !file_exists($dbPath);

    // Asegurar que existe el directorio
    $dir = dirname($dbPath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $pdo = new PDO("sqlite:{$dbPath}");
    $repo = new SqliteContactRepository($pdo);

    // Si la BD es nueva, ejecutar el schema
    if ($isNew && file_exists($config['schema_path'])) {
        $sql = file_get_contents($config['schema_path']);
        $pdo->exec($sql);
    }

    return $repo;
}

function createJsonRepository(array $config): JsonContactRepository
{
    return new JsonContactRepository($config['json_path']);
}

/**
 * Crea el dispatcher de eventos y registra los suscriptores.
 *
 * CONCEPTO CLAVE — Composición en el bootstrap:
 * Aquí es donde "cableamos" los suscriptores con el dispatcher.
 * Es el único lugar donde se conocen las implementaciones concretas.
 *
 * Para añadir una nueva reacción a un evento (ej: enviar email),
 * solo hay que registrar un nuevo suscriptor aquí.
 * NO hace falta tocar el dominio ni los handlers.
 */
function createEventDispatcher(): InMemoryEventDispatcher
{
    $dispatcher = new InMemoryEventDispatcher();

    // Suscriptor global: registra TODOS los eventos en un log.
    // El "*" indica que se suscribe a todos los tipos de evento.
    $logPath = __DIR__ . '/data/events.log';
    $dispatcher->subscribe('*', new LogContactActivity($logPath));

    return $dispatcher;
}

/** @var ContactRepository $repository */
$repository = createRepository($config);

/** @var EventDispatcher $dispatcher */
$dispatcher = createEventDispatcher();
