<?php

declare(strict_types=1);

namespace App\Application\ListContacts;

/**
 * Query para listar contactos.
 *
 * CONCEPTO CLAVE — Query vs Command:
 * - Un Command MODIFICA estado (crear, actualizar, eliminar).
 * - Un Query solo CONSULTA estado (sin efectos secundarios).
 *
 * Separar Commands y Queries es el principio CQS
 * (Command-Query Separation), una práctica habitual en
 * arquitectura hexagonal.
 */
class ListContactsQuery
{
    // En este caso, la query no necesita parámetros.
    // En una aplicación real podría tener filtros, paginación, etc.
}
