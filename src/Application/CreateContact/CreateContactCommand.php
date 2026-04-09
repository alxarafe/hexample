<?php

declare(strict_types=1);

namespace App\Application\CreateContact;

/**
 * Comando para crear un contacto.
 *
 * CONCEPTO CLAVE — Command:
 * Un Command es un DTO (Data Transfer Object) que transporta los datos
 * necesarios para ejecutar un caso de uso. Es un objeto simple, sin lógica.
 * Actúa como "contrato" entre la infraestructura de entrada y la aplicación.
 */
class CreateContactCommand
{
    /**
     * @param string               $name      Nombre del contacto
     * @param string               $surname   Apellidos
     * @param string               $notes     Observaciones
     * @param array<array<string, string>> $phones    Teléfonos [{number, type, label}]
     * @param array<array<string, string>> $emails    Emails [{email, label}]
     * @param array<array<string, string>> $addresses Direcciones [{street, zip, city, ...}]
     */
    public function __construct(
        public readonly string $name,
        public readonly string $surname   = '',
        public readonly string $notes     = '',
        public readonly array  $phones    = [],
        public readonly array  $emails    = [],
        public readonly array  $addresses = [],
    ) {}
}
