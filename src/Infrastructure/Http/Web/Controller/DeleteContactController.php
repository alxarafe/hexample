<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Web\Controller;

use App\Application\DeleteContact\DeleteContactCommand;
use App\Application\DeleteContact\DeleteContactHandler;
use App\Domain\Contact\ContactRepository;
use App\Domain\Event\EventDispatcher;

class DeleteContactController
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function handle(?int $id): void
    {
        $handler = new DeleteContactHandler($this->repository, $this->dispatcher);
        $handler->handle(new DeleteContactCommand($id));

        header('Location: index.php?action=list');
    }
}
