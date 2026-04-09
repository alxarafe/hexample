# 💾 Persistence/ — Adaptadores de Persistencia

Este directorio contiene las implementaciones concretas del puerto
`ContactRepository` definido en el dominio.

## Implementaciones disponibles

### `Sqlite/SqliteContactRepository.php`

- Usa **PDO** con un archivo SQLite local.
- Base de datos relacional con 4 tablas: `contacts`, `phones`, `emails`, `addresses`.
- Soporta transacciones, claves foráneas y `ON DELETE CASCADE`.
- Estrategia de actualización: "borrar hijos y recrear" (sencilla y didáctica).

### `Json/JsonContactRepository.php`

- Almacena todos los contactos en un **archivo JSON** plano.
- Auto-incremento de IDs gestionado manualmente.
- Carga el archivo completo en memoria al instanciar.
- Ideal para demostrar que la misma aplicación funciona con una
  tecnología de persistencia radicalmente diferente.

## Cómo cambiar de uno a otro

Editar `config.php` en la raíz del proyecto:

```php
'storage' => 'sqlite',   // Base de datos SQLite
'storage' => 'json',     // Archivos JSON en disco
```

**No es necesario cambiar ningún otro archivo.** El dominio y la
aplicación funcionan exactamente igual con cualquiera de los dos.
