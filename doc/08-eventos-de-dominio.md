# 8. Eventos de Dominio

## ¿Qué es un evento de dominio?

Un **evento de dominio** (Domain Event) es un objeto inmutable que representa
un **hecho que ya ocurrió** dentro del sistema. No es una intención ni una
petición: es la constatación de que algo sucedió.

| Concepto | Ejemplo |
|----------|---------|
| **Command** (intención) | "Quiero crear un contacto" |
| **Evento** (hecho)      | "Se ha creado un contacto" |

Los eventos permiten **desacoplar** lo que ocurrió de las reacciones que
deben producirse. El dominio dice "ha pasado esto" y los suscriptores
deciden qué hacer con esa información.

## ¿Por qué son útiles?

1. **Desacoplamiento**: El handler que crea un contacto no necesita saber
   que hay que enviar un email, actualizar un índice o registrar un log.
   Solo publica el evento.

2. **Principio Open/Closed**: Para añadir una nueva reacción (ej: enviar
   notificación push) solo hay que crear un nuevo suscriptor. NO se toca
   el handler ni el dominio.

3. **Auditoría**: Los eventos forman un historial natural de lo que ha
   ocurrido en el sistema.

4. **Extensibilidad**: Otros sistemas o módulos pueden reaccionar a los
   eventos sin crear dependencias directas.

## El patrón Record-Release-Dispatch

En Hexample implementamos el patrón en tres fases:

```
1. RECORD    El agregado registra eventos internamente
             cuando ocurre algo relevante.

2. RELEASE   El handler obtiene los eventos acumulados
             con releaseEvents().

3. DISPATCH  El handler pasa los eventos al EventDispatcher
             para notificar a los suscriptores.
```

### ¿Por qué acumular y no despachar directamente?

Porque el **agregado pertenece al dominio** y NO debe conocer la
infraestructura (el dispatcher). El dispatch lo realiza la **capa de
aplicación** (el handler), que sí tiene acceso al puerto `EventDispatcher`.

## Implementación en el dominio

### La interfaz DomainEvent

```php
interface DomainEvent
{
    public function eventName(): string;          // "contact.created"
    public function occurredAt(): \DateTimeImmutable;
    public function payload(): array;             // Datos del evento
}
```

Todo evento implementa esta interfaz. Es la base del sistema.

### El trait RecordsEvents

```php
trait RecordsEvents
{
    private array $recordedEvents = [];

    protected function recordEvent(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
    }

    public function releaseEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];
        return $events;
    }
}
```

El agregado `Contact` usa este trait para acumular eventos:

```php
class Contact
{
    use RecordsEvents;

    public function __construct(?int $id, string $name, /* ... */)
    {
        // ... validaciones ...

        // Solo al CREAR un contacto nuevo (no al rehidratar de BD)
        if ($this->id === null) {
            $this->recordEvent(new ContactCreated($name, $surname));
        }
    }

    public function rename(string $name, string $surname = ''): void
    {
        $oldFullName = $this->fullName;
        // ... mutación ...
        $this->recordEvent(new ContactRenamed($this->id, $oldFullName, $this->fullName));
    }
}
```

### Eventos concretos

| Evento | Cuándo se registra | Payload |
|--------|--------------------|---------|
| `ContactCreated` | Al crear un contacto (id = null) | name, surname |
| `ContactRenamed` | Al llamar a rename() | contact_id, old_full_name, new_full_name |
| `ContactDeleted` | En el DeleteContactHandler | contact_id |

> **Nota sobre ContactDeleted**: Este evento se crea en el handler, no en el
> agregado. Tras la eliminación el agregado ya no existe, por lo que no puede
> registrar su propio evento de eliminación. Es un patrón habitual en DDD.

## El puerto EventDispatcher

```php
interface EventDispatcher
{
    public function dispatch(DomainEvent ...$events): void;
}
```

Al igual que `ContactRepository`, esta interfaz es un **puerto**:
define QUÉ necesita la aplicación sin decir CÓMO se implementa.

## Uso en los handlers

```php
class CreateContactHandler
{
    public function __construct(
        private ContactRepository $repository,
        private EventDispatcher $dispatcher,   // ← Segundo puerto
    ) {}

    public function handle(CreateContactCommand $command): int
    {
        $contact = new Contact(null, $command->name, /* ... */);

        // Persistir primero
        $id = $this->repository->save($contact);

        // Despachar eventos DESPUÉS de persistir
        $this->dispatcher->dispatch(...$contact->releaseEvents());

        return $id;
    }
}
```

Los eventos se despachan **después** de persistir para garantizar que
el hecho ya se ha materializado en la base de datos.

## El adaptador InMemoryEventDispatcher

```php
class InMemoryEventDispatcher implements EventDispatcher
{
    private array $listeners = [];

    public function subscribe(string $eventName, callable $listener): void
    {
        $this->listeners[$eventName][] = $listener;
    }

    public function dispatch(DomainEvent ...$events): void
    {
        foreach ($events as $event) {
            // Suscriptores específicos
            foreach ($this->listeners[$event->eventName()] ?? [] as $listener) {
                $listener($event);
            }
            // Suscriptores globales (wildcard "*")
            foreach ($this->listeners['*'] ?? [] as $listener) {
                $listener($event);
            }
        }
    }
}
```

La clave `"*"` permite suscribirse a **todos** los eventos. Perfecto para
logging o auditoría general.

## El suscriptor LogContactActivity

En `bootstrap.php` registramos un suscriptor que logea toda la actividad:

```php
$dispatcher = new InMemoryEventDispatcher();
$dispatcher->subscribe('*', new LogContactActivity($logPath));
```

El resultado en `data/events.log`:

```
[2024-06-15 10:30:45] contact.created — {"name":"María","surname":"García"}
[2024-06-15 10:31:02] contact.renamed — {"contact_id":1,"old_full_name":"María García","new_full_name":"María López"}
[2024-06-15 10:32:10] contact.deleted — {"contact_id":1}
```

## Añadir nuevos suscriptores

Para añadir una nueva reacción, **solo** hay que:

1. Crear la clase suscriptora.
2. Registrarla en `bootstrap.php`.

**No se toca** el dominio ni los handlers. Ejemplo:

```php
// Nuevo suscriptor que envía notificaciones
class NotifyAdminOnContactCreated
{
    public function __invoke(DomainEvent $event): void
    {
        // Enviar email al administrador
        mail('admin@example.com', 'Nuevo contacto', json_encode($event->payload()));
    }
}

// En bootstrap.php:
$dispatcher->subscribe('contact.created', new NotifyAdminOnContactCreated());
```

## Estructura de archivos de eventos

```
src/
├── Domain/
│   ├── Event/                        ← Infraestructura base
│   │   ├── DomainEvent.php           Interfaz base
│   │   ├── RecordsEvents.php         Trait para agregados
│   │   └── EventDispatcher.php       Puerto de salida
│   └── Contact/
│       └── Event/                    ← Eventos del agregado
│           ├── ContactCreated.php
│           ├── ContactRenamed.php
│           └── ContactDeleted.php
├── Application/
│   └── EventSubscriber/              ← Suscriptores
│       └── LogContactActivity.php
└── Infrastructure/
    └── Event/                        ← Adaptadores
        └── InMemoryEventDispatcher.php
```

## Resumen

| Concepto | Qué es | Ejemplo en Hexample |
|----------|--------|---------------------|
| **Evento de dominio** | Hecho que ya ocurrió | `ContactCreated` |
| **RecordsEvents** | Mecanismo de acumulación | Trait en `Contact` |
| **EventDispatcher** | Puerto para despachar | Interfaz |
| **Suscriptor** | Reacción a un evento | `LogContactActivity` |
| **InMemoryEventDispatcher** | Adaptador síncrono | Implementación |
