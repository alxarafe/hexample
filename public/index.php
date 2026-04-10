<?php

declare(strict_types=1);

/**
 * Front Controller WEB — Punto de entrada para la interfaz web.
 *
 * CONCEPTO CLAVE — Adaptador de entrada:
 * Este archivo es el ADAPTADOR de entrada web. Recibe peticiones HTTP
 * del navegador y las delega al router web, que a su vez usa los
 * handlers de la capa de aplicación.
 *
 * La cadena completa es:
 *   Navegador → index.php → Router → Controller → Handler → Repository
 *   (HTTP)      (infra)    (infra)   (infra)     (app)     (dominio→infra)
 */

session_start();

require_once __DIR__ . '/../bootstrap.php';

$GLOBALS['config'] = $config;

$router = new \App\Infrastructure\Http\Web\Router($repository, $dispatcher);
$router->dispatch();
