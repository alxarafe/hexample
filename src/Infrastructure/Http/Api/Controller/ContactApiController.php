<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Api\Controller;

use App\Application\CreateContact\CreateContactCommand;
use App\Application\CreateContact\CreateContactHandler;
use App\Application\DeleteContact\DeleteContactCommand;
use App\Application\DeleteContact\DeleteContactHandler;
use App\Application\GetContact\GetContactHandler;
use App\Application\GetContact\GetContactQuery;
use App\Application\ListContacts\ListContactsHandler;
use App\Application\ListContacts\ListContactsQuery;
use App\Application\UpdateContact\UpdateContactCommand;
use App\Application\UpdateContact\UpdateContactHandler;
use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

/**
 * Controlador API REST para contactos.
 *
 * Observa cómo usa los MISMOS handlers que los controladores web.
 * La única diferencia es el formato de entrada/salida: JSON en vez de HTML.
 */
class ContactApiController
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    /**
     * GET api.php?action=list
     *
     * @return array<string, mixed>
     */
    public function list(): array
    {
        $handler  = new ListContactsHandler($this->repository);
        $contacts = $handler->handle(new ListContactsQuery());

        return [
            'data'  => array_map(fn($c) => $c->toArray(), $contacts),
            'total' => count($contacts),
        ];
    }

    /**
     * GET api.php?action=show&id=1
     *
     * @return array<string, mixed>
     */
    public function show(?int $id): array
    {
        $handler = new GetContactHandler($this->repository);
        $contact = $handler->handle(new GetContactQuery($id));

        return ['data' => $contact->toArray()];
    }

    /**
     * POST api.php?action=create
     * Body: JSON con {name, surname, notes, phones[], emails[], addresses[]}
     *
     * @return array<string, mixed>
     */
    public function create(): array
    {
        $data = $this->getJsonInput();

        $command = new CreateContactCommand(
            name:      $data['name'] ?? '',
            surname:   $data['surname'] ?? '',
            notes:     $data['notes'] ?? '',
            phones:    $data['phones'] ?? [],
            emails:    $data['emails'] ?? [],
            addresses: $data['addresses'] ?? [],
        );

        $handler = new CreateContactHandler($this->repository, $this->dispatcher);
        $id = $handler->handle($command);

        http_response_code(201);

        return ['data' => ['id' => $id], 'message' => 'Contacto creado'];
    }

    /**
     * POST/PUT api.php?action=update&id=1
     * Body: JSON con {name, surname, notes, phones[], emails[], addresses[]}
     *
     * @return array<string, mixed>
     */
    public function update(?int $id): array
    {
        $data = $this->getJsonInput();

        $command = new UpdateContactCommand(
            id:        $id,
            name:      $data['name'] ?? '',
            surname:   $data['surname'] ?? '',
            notes:     $data['notes'] ?? '',
            phones:    $data['phones'] ?? [],
            emails:    $data['emails'] ?? [],
            addresses: $data['addresses'] ?? [],
        );

        $handler = new UpdateContactHandler($this->repository, $this->dispatcher);
        $handler->handle($command);

        return ['message' => 'Contacto actualizado'];
    }

    /**
     * DELETE api.php?action=delete&id=1
     *
     * @return array<string, mixed>
     */
    public function delete(?int $id): array
    {
        $handler = new DeleteContactHandler($this->repository, $this->dispatcher);
        $handler->handle(new DeleteContactCommand($id));

        return ['message' => 'Contacto eliminado'];
    }

    /**
     * Lee y decodifica el cuerpo JSON de la petición.
     *
     * @return array<string, mixed>
     */
    private function getJsonInput(): array
    {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            throw new \InvalidArgumentException(
                'El cuerpo de la petición debe ser un JSON válido.'
            );
        }

        return $data;
    }
}
