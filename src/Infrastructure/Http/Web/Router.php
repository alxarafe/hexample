<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web;

use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

/**
 * Router web sencillo basado en query string.
 *
 * Enruta peticiones del tipo ?action=list, ?action=create, etc.
 * a los controladores correspondientes.
 *
 * En una aplicación con framework se usaría un router más sofisticado.
 * Aquí lo mantenemos simple para centrar la atención en la arquitectura.
 */
class Router
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function dispatch(): void
    {
        $action = $_GET['action'] ?? 'list';
        $id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

        try {
            match ($action) {
                'list'   => (new Controller\ListContactsController($this->repository))->handle(),
                'show'   => (new Controller\ShowContactController($this->repository))->handle($id),
                'create' => (new Controller\CreateContactController($this->repository, $this->dispatcher))->handle(),
                'edit'   => (new Controller\UpdateContactController($this->repository, $this->dispatcher))->handle($id),
                'delete' => (new Controller\DeleteContactController($this->repository, $this->dispatcher))->handle($id),
                default  => (new Controller\ListContactsController($this->repository))->handle(),
            };
        } catch (\App\Domain\Contact\ContactNotFoundException $e) {
            http_response_code(404);
            $error = $e->getMessage();
            include __DIR__ . '/View/error.php';
        } catch (\InvalidArgumentException $e) {
            // Errores de validación de dominio
            $_SESSION['error'] = $e->getMessage();
            header('Location: index.php?action=' . ($action === 'edit' ? "edit&id={$id}" : 'create'));
        }
    }
}
