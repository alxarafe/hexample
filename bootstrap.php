<?php

declare(strict_types=1);

/**
 * Bootstrap — Inicialización y construcción del repositorio.
 *
 * Carga la configuración y crea la instancia del repositorio
 * según la opción seleccionada en config.php.
 *
 * Este archivo es incluido por ambos front controllers (index.php y api.php).
 */

require_once __DIR__ . '/vendor/autoload.php';

use App\Domain\Contact\ContactRepository;
use App\Infrastructure\Persistence\Sqlite\SqliteContactRepository;
use App\Infrastructure\Persistence\Json\JsonContactRepository;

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

/** @var ContactRepository $repository */
$repository = createRepository($config);
