<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Api;

use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

/**
 * Router API REST.
 *
 * CONCEPTO CLAVE — Segundo adaptador de entrada:
 * Este router demuestra que la MISMA capa de aplicación (los mismos
 * handlers) puede servir a interfaces completamente distintas.
 *
 * El frontend web usa formularios HTML → controladores web → handlers.
 * La API REST usa JSON → controlador API → LOS MISMOS handlers.
 *
 * Esto es la esencia de la arquitectura hexagonal: los puertos de
 * entrada son independientes y el núcleo es reutilizable.
 */
class ApiRouter
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function dispatch(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $action = $_GET['action'] ?? 'list';
        $id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

        try {
            $controller = new Controller\ContactApiController($this->repository, $this->dispatcher);

            $result = match ($action) {
                'list'   => $controller->list(),
                'show'   => $controller->show($id),
                'create' => $controller->create(),
                'update' => $controller->update($id),
                'delete' => $controller->delete($id),
                default  => $controller->list(),
            };

            echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        } catch (\App\Domain\Contact\ContactNotFoundException $e) {
            http_response_code(404);
            echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        } catch (\InvalidArgumentException $e) {
            http_response_code(422);
            echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Error interno del servidor'], JSON_UNESCAPED_UNICODE);
        }
    }
}
