-- ============================================================
-- SCHEMA SQLite para Hexample — Agenda Personal
-- ============================================================
-- Este schema crea las tablas necesarias para la persistencia
-- de contactos con sus teléfonos, emails y direcciones.
--
-- SQLite no soporta ENUM, por lo que usamos TEXT con CHECK.
-- ============================================================

CREATE TABLE IF NOT EXISTS contacts (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT    NOT NULL,
    surname    TEXT    NOT NULL DEFAULT '',
    notes      TEXT    NOT NULL DEFAULT '',
    created_at TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS phones (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    contact_id INTEGER NOT NULL,
    number     TEXT    NOT NULL,
    type       TEXT    NOT NULL DEFAULT 'movil'
                       CHECK (type IN ('movil', 'fijo', 'trabajo', 'fax')),
    label      TEXT    NOT NULL DEFAULT '',
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS emails (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    contact_id INTEGER NOT NULL,
    email      TEXT    NOT NULL,
    label      TEXT    NOT NULL DEFAULT '',
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS addresses (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    contact_id   INTEGER NOT NULL,
    street       TEXT    NOT NULL,
    zip          TEXT    NOT NULL DEFAULT '',
    city         TEXT    NOT NULL DEFAULT '',
    province     TEXT    NOT NULL DEFAULT '',
    country_code TEXT    NOT NULL DEFAULT 'ES',
    type         TEXT    NOT NULL DEFAULT 'domicilio'
                         CHECK (type IN ('domicilio', 'trabajo', 'envio')),
    FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
);

-- ============================================================
-- Datos de ejemplo para poder probar la aplicación
-- ============================================================

INSERT INTO contacts (id, name, surname, notes) VALUES
(1, 'María',    'García López',     'Amiga de la universidad'),
(2, 'Carlos',   'Rodríguez Pérez',  'Compañero de trabajo'),
(3, 'Ana',      'Martínez Ruiz',    'Vecina del 3ºB');

INSERT INTO phones (contact_id, number, type, label) VALUES
(1, '612345678', 'movil',   'Personal'),
(1, '922112233', 'fijo',    'Casa'),
(2, '698765432', 'movil',   'Personal'),
(2, '912223344', 'trabajo', 'Oficina'),
(3, '634567890', 'movil',   '');

INSERT INTO emails (contact_id, email, label) VALUES
(1, 'maria.garcia@email.com',   'Personal'),
(1, 'mgarcia@empresa.es',       'Trabajo'),
(2, 'carlos.r@empresa.es',      'Trabajo'),
(3, 'ana.martinez@gmail.com',   'Personal');

INSERT INTO addresses (contact_id, street, zip, city, province, country_code, type) VALUES
(1, 'Calle Mayor, 15 3ºA',          '28001', 'Madrid',         'Madrid',                  'ES', 'domicilio'),
(2, 'Av. de la Constitución, 42',   '41001', 'Sevilla',        'Sevilla',                 'ES', 'domicilio'),
(2, 'Polígono Industrial Norte, 7', '41007', 'Sevilla',        'Sevilla',                 'ES', 'trabajo'),
(3, 'C/ Puerto Rico, 8 3ºB',        '38009', 'Santa Cruz de Tenerife', 'Santa Cruz de Tenerife', 'ES', 'domicilio');
