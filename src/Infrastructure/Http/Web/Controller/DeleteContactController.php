<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\DeleteContact\DeleteContactCommand;
use App\Application\DeleteContact\DeleteContactHandler;
use App\Domain\Contact\ContactRepository;

class DeleteContactController
{
    public function __construct(
        private ContactRepository $repository,
    ) {}

    public function handle(?int $id): void
    {
        $handler = new DeleteContactHandler($this->repository);
        $handler->handle(new DeleteContactCommand($id));

        header('Location: index.php?action=list');
    }
}
