<?php

declare(strict_types=1);

namespace App\Application\DeleteContact;

use App\Domain\Contact\ContactRepository;

class DeleteContactHandler
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(DeleteContactCommand $command): void
    {
        $this->repository->delete($command->id);
    }
}
