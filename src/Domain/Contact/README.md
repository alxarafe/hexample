# 📇 Contact/ — Agregado de Contacto

Este directorio contiene el **agregado Contacto**, la unidad central
de la agenda personal.

## Archivos

### Entidad raíz

- **`Contact.php`** — El Aggregate Root. Gestiona teléfonos, emails y
  direcciones como colecciones hijas. Toda operación sobre los hijos
  debe pasar por esta clase.

### Value Objects

- **`Phone.php`** — Representa un número de teléfono con tipo y etiqueta.
  Valida que el número no esté vacío.
- **`Email.php`** — Representa un correo electrónico.
  Valida el formato del email al crearse.
- **`Address.php`** — Representa una dirección postal con calle, CP,
  localidad, provincia y país.
- **`PhoneType.php`** — Enum con los tipos: `movil`, `fijo`, `trabajo`, `fax`.

### Puerto

- **`ContactRepository.php`** — Interfaz (puerto) que define las operaciones
  de persistencia que el dominio necesita: `save`, `findById`, `findAll`, `delete`.
  La infraestructura proporcionará las implementaciones concretas (adaptadores).

### Excepciones

- **`ContactNotFoundException.php`** — Excepción que se lanza cuando se intenta
  acceder a un contacto que no existe. La infraestructura (controlador web, API)
  decidirá cómo presentar este error.

## Diagrama del agregado

```
Contact (raíz)
  ├── Phone[]      (colección de teléfonos)
  ├── Email[]      (colección de emails)
  └── Address[]    (colección de direcciones)
```
