# 🗄️ database/ — Esquemas de Base de Datos

Contiene los scripts SQL para crear las tablas de la aplicación.

## Archivos

### `schema.sql`

Esquema SQLite que crea las 4 tablas del modelo de datos:

| Tabla | Descripción |
|-------|-------------|
| `contacts` | Tabla principal de contactos (nombre, apellidos, notas) |
| `phones` | Teléfonos del contacto (número, tipo, etiqueta) |
| `emails` | Correos electrónicos del contacto |
| `addresses` | Direcciones postales del contacto |

Incluye:
- Claves foráneas con `ON DELETE CASCADE` (al borrar un contacto se borran sus hijos).
- Restricciones `CHECK` para validar tipos ('movil', 'fijo', etc.).
- **Datos de ejemplo** para poder probar la aplicación inmediatamente.

## Uso

El esquema se ejecuta automáticamente la primera vez que la aplicación
crea la base de datos SQLite (ver `bootstrap.php`).

También se puede ejecutar manualmente:

```bash
sqlite3 data/agenda.sqlite < database/schema.sql
```
