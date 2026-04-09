<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\ListContacts\ListContactsHandler;
use App\Application\ListContacts\ListContactsQuery;
use App\Domain\Contact\ContactRepository;

class ListContactsController
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(): void
    {
        $handler  = new ListContactsHandler($this->repository);
        $contacts = $handler->handle(new ListContactsQuery());

        $title   = 'Agenda Personal';
        $storage = $GLOBALS['config']['storage'] ?? 'desconocido';
        include __DIR__ . '/../View/contact_list.php';
    }
}
