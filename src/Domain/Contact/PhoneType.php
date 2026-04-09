<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * Tipos de teléfono disponibles en la agenda.
 *
 * En arquitectura hexagonal, los enums forman parte del DOMINIO:
 * representan un concepto de negocio (el tipo de un teléfono)
 * y NO dependen de ninguna tecnología externa.
 */
enum PhoneType: string
{
    case Movil   = 'movil';
    case Fijo    = 'fijo';
    case Trabajo = 'trabajo';
    case Fax     = 'fax';
}
