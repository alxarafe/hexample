<?php

declare(strict_types=1);

namespace App\Application\UpdateContact;

class UpdateContactCommand
{
    /**
     * @param int                          $id        ID del contacto a actualizar
     * @param string                       $name      Nombre
     * @param string                       $surname   Apellidos
     * @param string                       $notes     Observaciones
     * @param array<array<string, string>> $phones    Teléfonos
     * @param array<array<string, string>> $emails    Emails
     * @param array<array<string, string>> $addresses Direcciones
     */
    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly string $surname   = '',
        public readonly string $notes     = '',
        public readonly array  $phones    = [],
        public readonly array  $emails    = [],
        public readonly array  $addresses = [],
    ) {}
}
