# 3. Capa de Dominio

La capa de dominio es el **corazón** de la aplicación. Contiene toda la lógica
de negocio y NO depende de ninguna tecnología externa.

## Conceptos clave

### Entidad (Entity)

Una entidad tiene **identidad** (un ID que la distingue de otras).
Dos entidades con los mismos datos pero diferente ID son diferentes.

En nuestro proyecto: **Contact** es la entidad principal.

```php
class Contact
{
    public function __construct(
        private ?int   $id,       // ← identidad
        private string $name,
        private string $surname,
        // ...
    ) {}
}
```

### Value Object

Un Value Object se define por su **valor**, no por su identidad.
Dos Value Objects con los mismos datos son considerados iguales.

En nuestro proyecto: **Phone**, **Email** y **Address**.

```php
// Dos teléfonos con el mismo número y tipo son iguales,
// aunque tengan diferente ID en la base de datos.
$a = new Phone(1, '612345678', PhoneType::Movil);
$b = new Phone(2, '612345678', PhoneType::Movil);
$a->equals($b); // true
```

### Agregado (Aggregate)

Un agregado es un grupo de objetos que forman una unidad coherente.
El **Aggregate Root** (raíz del agregado) es la entidad principal
que protege la consistencia del grupo.

En nuestro proyecto: **Contact** es el Aggregate Root que contiene
teléfonos, emails y direcciones.

```
Contact (Aggregate Root)
  ├── Phone[]    (hijos)
  ├── Email[]    (hijos)
  └── Address[]  (hijos)
```

**Regla**: toda operación sobre los hijos DEBE pasar por el Contact.
No se puede crear un teléfono suelto sin contacto.

### Puerto (Port)

Un puerto es una **interfaz** que define lo que el dominio necesita
del mundo exterior.

```php
interface ContactRepository
{
    public function save(Contact $contact): int;
    public function findById(int $id): Contact;
    public function findAll(): array;
    public function delete(int $id): void;
}
```

El dominio dice "necesito poder guardar y buscar contactos",
pero NO dice CÓMO hacerlo. Eso lo decidirá la infraestructura.

## Validaciones en el dominio

Las validaciones de negocio ocurren AQUÍ. Nunca en el controlador.

```php
// En Email.php:
private function assertValidEmail(string $email): void
{
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new \InvalidArgumentException(
            "El correo '{$email}' no tiene formato válido."
        );
    }
}
```

Esto garantiza que **nunca puede existir** un Email inválido en el sistema,
sin importar si el dato viene de la web, la API, o una migración.

## Excepciones de dominio

Las excepciones de dominio comunican errores de negocio sin acoplarse
a la infraestructura:

```php
class ContactNotFoundException extends \RuntimeException
{
    public static function withId(int $id): self
    {
        return new self("No se encontró contacto con ID {$id}.");
    }
}
```

La infraestructura (controlador web o API) decidirá cómo mostrar
este error: como un 404 HTTP, un mensaje en pantalla, etc.

## Eventos de dominio

Los agregados pueden registrar **eventos de dominio** cuando ocurre algo
relevante. Por ejemplo, al crear un contacto se registra `ContactCreated`,
y al renombrarlo se registra `ContactRenamed`.

Estos eventos permiten desacoplar el dominio de las reacciones
(enviar emails, auditar, etc.) usando el patrón Record-Release-Dispatch.

➡ Para más detalle, consulta el [Capítulo 8 — Eventos de Dominio](08-eventos-de-dominio.md).
