<?php

declare(strict_types=1);

namespace App\Application\DeleteContact;

use App\Domain\Contact\ContactRepository;
use App\Domain\Contact\Event\ContactDeleted;
use App\Domain\Event\EventDispatcher;

class DeleteContactHandler
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,
    ) {}

    public function handle(DeleteContactCommand $command): void
    {
        $this->repository->delete($command->id);

        // El evento ContactDeleted se crea AQUÍ, en el handler,
        // porque tras la eliminación el agregado ya no existe.
        $this->dispatcher->dispatch(new ContactDeleted($command->id));
    }
}
