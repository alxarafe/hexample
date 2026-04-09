<?php

declare(strict_types=1);

namespace App\Domain\Contact;

/**
 * PUERTO de salida — Interfaz del repositorio de contactos.
 *
 * CONCEPTO CLAVE — Puerto (Port):
 * Esta interfaz es un PUERTO en la arquitectura hexagonal.
 * Define QUÉ necesita el dominio, pero NO CÓMO se implementa.
 *
 * La capa de infraestructura proporcionará los ADAPTADORES:
 * - SqliteContactRepository (persistencia en SQLite)
 * - JsonContactRepository   (persistencia en archivos JSON)
 * - InMemoryContactRepository (para tests)
 *
 * ¡Esta es la CLAVE de la arquitectura hexagonal!
 * El dominio define la interfaz, la infraestructura la implementa.
 * Si mañana queremos MongoDB, solo necesitamos un nuevo adaptador.
 */
interface ContactRepository
{
    /**
     * Guarda un contacto (crear o actualizar).
     * Devuelve el ID del contacto guardado.
     */
    public function save(Contact $contact): int;

    /**
     * Busca un contacto por su ID.
     *
     * @throws ContactNotFoundException si no se encuentra.
     */
    public function findById(int $id): Contact;

    /**
     * Devuelve todos los contactos.
     *
     * @return Contact[]
     */
    public function findAll(): array;

    /**
     * Elimina un contacto por su ID.
     *
     * @throws ContactNotFoundException si no se encuentra.
     */
    public function delete(int $id): void;
}
