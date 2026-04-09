<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\GetContact\GetContactHandler;
use App\Application\GetContact\GetContactQuery;
use App\Domain\Contact\ContactRepository;

class ShowContactController
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(?int $id): void
    {
        $handler = new GetContactHandler($this->repository);
        $contact = $handler->handle(new GetContactQuery($id));

        $title = $contact->fullName;
        include __DIR__ . '/../View/contact_show.php';
    }
}
