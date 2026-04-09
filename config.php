<?php

declare(strict_types=1);

/**
 * Configuración de la aplicación.
 *
 * CONCEPTO CLAVE — Composición raíz (Composition Root):
 * Aquí es donde se decide QUÉ adaptador se usa para cada puerto.
 * Este es el ÚNICO lugar donde se elige la implementación concreta.
 *
 * Para cambiar de SQLite a JSON, solo hay que cambiar ESTE archivo.
 * Ni el dominio, ni la aplicación, ni los controladores se tocan.
 *
 * Opciones:
 *   'storage' => 'sqlite'  → usa SQLite (base de datos relacional)
 *   'storage' => 'sqlite'    → usa archivos JSON en disco
 */

return [
    // ┌─────────────────────────────────────────────────┐
    // │  Cambia este valor para cambiar la tecnología   │
    // │  de persistencia SIN TOCAR nada más.            │
    // └─────────────────────────────────────────────────┘
    'storage' => 'sqlite',

    // Ruta al archivo SQLite (relativa a la raíz del proyecto)
    'sqlite_path' => __DIR__ . '/data/agenda.sqlite',

    // Ruta al archivo JSON
    'json_path' => __DIR__ . '/data/contacts.json',

    // Ruta al schema SQL para inicializar SQLite
    'schema_path' => __DIR__ . '/database/schema.sql',
];
