<?php

declare(strict_types=1);

namespace App\Application\DeleteContact;

class DeleteContactCommand
{
    public function __construct(
        public readonly int $id,
    ) {}
}
