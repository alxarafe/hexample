<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * Excepción de dominio: contacto no encontrado.
 *
 * Las excepciones de dominio permiten comunicar errores de negocio
 * sin acoplar el dominio a la infraestructura (HTTP, CLI, etc.).
 *
 * El adaptador de infraestructura (controlador web, API…) decidirá
 * cómo presentar este error al usuario (404, mensaje, etc.).
 */
class ContactNotFoundException extends \RuntimeException
{
    public static function withId(int $id): self
    {
        return new self(
            "No se encontró ningún contacto con el ID {$id}."
        );
    }
}
