<?php

declare(strict_types=1);

namespace App\Application\ListContacts;

use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactRepository;

class ListContactsHandler
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    /**
     * @return Contact[]
     */
    public function handle(ListContactsQuery $query): array
    {
        return $this->repository->findAll();
    }
}
