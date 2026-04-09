<?php

declare(strict_types=1);

namespace App\Application\GetContact;

use App\Domain\Contact\Contact;
use App\Domain\Contact\ContactRepository;

class GetContactHandler
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(GetContactQuery $query): Contact
    {
        return $this->repository->findById($query->id);
    }
}
