# 🟢 Application/ — Capa de Aplicación (Casos de Uso)

La capa de aplicación contiene los **casos de uso** de la agenda.
Cada caso de uso sigue el patrón **Command/Query + Handler**:

- Un **Command** o **Query** (DTO) describe la intención del usuario.
- Un **Handler** ejecuta esa intención usando el dominio y los puertos.

## Estructura

```
Application/
├── CreateContact/       ➕ Crear un nuevo contacto
│   ├── CreateContactCommand.php
│   └── CreateContactHandler.php
├── ListContacts/        📋 Listar todos los contactos
│   ├── ListContactsQuery.php
│   └── ListContactsHandler.php
├── GetContact/          🔍 Obtener un contacto por ID
│   ├── GetContactQuery.php
│   └── GetContactHandler.php
├── UpdateContact/       ✏️ Actualizar un contacto existente
│   ├── UpdateContactCommand.php
│   └── UpdateContactHandler.php
└── DeleteContact/       🗑️ Eliminar un contacto
    ├── DeleteContactCommand.php
    └── DeleteContactHandler.php
```

## Command vs. Query (CQS)

| Tipo | ¿Modifica estado? | Ejemplo |
|------|-------------------|---------|
| **Command** | Sí | Crear, Actualizar, Eliminar |
| **Query** | No | Listar, Obtener |

## Regla de dependencias

Esta capa **solo depende del dominio** (`Domain/`).
No debe importar nada de `Infrastructure/`.

Los handlers reciben el repositorio como **interfaz** (puerto),
nunca como implementación concreta.
