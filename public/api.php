<?php

declare(strict_types=1);

/**
 * Front Controller API — Punto de entrada para la API REST.
 *
 * CONCEPTO CLAVE — Mismo núcleo, diferente adaptador:
 * Este archivo usa el MISMO bootstrap.php (mismo repositorio, misma
 * capa de aplicación) pero con un adaptador de entrada diferente:
 * en vez de HTML, devuelve JSON.
 *
 * Esta es la demostración más clara de la ventaja hexagonal:
 * dos interfaces de usuario completamente distintas (web y API)
 * usando el mismo núcleo de negocio sin duplicar código.
 */

require_once __DIR__ . '/../bootstrap.php';

$GLOBALS['config'] = $config;

$router = new \App\Infrastructure\Http\Api\ApiRouter($repository, $dispatcher);
$router->dispatch();
