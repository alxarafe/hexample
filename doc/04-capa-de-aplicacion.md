# 4. Capa de Aplicación

La capa de aplicación contiene los **casos de uso** de la aplicación.
Orquesta la interacción entre el dominio y los puertos.

## Patrón Command/Query

Cada caso de uso se compone de dos clases:

1. **Command o Query**: un DTO que describe la intención del usuario.
2. **Handler**: la lógica que ejecuta esa intención.

### ¿Command o Query?

| Tipo | ¿Modifica estado? | Ejemplo |
|------|-------------------|---------|
| **Command** | Sí | Crear contacto, Actualizar, Eliminar |
| **Query** | No | Listar contactos, Ver contacto |

Esta separación se llama **CQS** (Command-Query Separation).

## Ejemplo: Crear Contacto

### El Command (DTO de entrada)

```php
class CreateContactCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $surname,
        public readonly array  $phones,
        public readonly array  $emails,
        public readonly array  $addresses,
    ) {}
}
```

- Es un objeto **inmutable** (readonly).
- Solo transporta datos, sin lógica.
- Actúa como "contrato" entre infraestructura y aplicación.

### El Handler (lógica del caso de uso)

```php
class CreateContactHandler
{
    public function __construct(
        private ContactRepository $repository,  // ← Puerto inyectado
    ) {}

    public function handle(CreateContactCommand $command): int
    {
        // 1. Crear entidad de dominio
        $contact = new Contact(null, $command->name, $command->surname);

        // 2. Añadir hijos
        foreach ($command->phones as $data) {
            $contact->addPhone(Phone::fromArray($data));
        }

        // 3. Persistir a través del puerto
        return $this->repository->save($contact);
    }
}
```

Observa que el handler:
- **Recibe** el puerto (repositorio) por inyección de dependencias.
- **NO sabe** si el repositorio es SQLite, JSON o MySQL.
- **Solo usa** el dominio y la interfaz del puerto.

## Los 5 casos de uso del proyecto

| Caso de uso | Tipo | Archivo |
|---|---|---|
| Crear contacto | Command | `CreateContact/` |
| Listar contactos | Query | `ListContacts/` |
| Ver un contacto | Query | `GetContact/` |
| Actualizar contacto | Command | `UpdateContact/` |
| Eliminar contacto | Command | `DeleteContact/` |

## Ventajas de esta capa

1. **Testeable**: se puede probar sin web ni base de datos.
2. **Reutilizable**: el mismo handler sirve para web, API, CLI, etc.
3. **Clara**: cada archivo tiene UNA responsabilidad.
4. **Documentadora**: la lista de handlers ES la lista de "cosas que hace la aplicación".

## Despacho de eventos

Los handlers que mutan estado (crear, actualizar, eliminar) también
se encargan de **despachar los eventos de dominio** acumulados por
el agregado. Esto se hace **después** de persistir:

```php
$id = $this->repository->save($contact);
$this->dispatcher->dispatch(...$contact->releaseEvents());
```

El `EventDispatcher` es un segundo puerto que recibe el handler
por inyección de dependencias, al igual que el repositorio.

➡ Para más detalle, consulta el [Capítulo 8 — Eventos de Dominio](08-eventos-de-dominio.md).
