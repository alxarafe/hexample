# 2. Estructura del Proyecto

## Organización de carpetas

La estructura sigue la convención PSR-4 de PHP y refleja las tres capas
de la arquitectura hexagonal:

```
src/
├── Domain/          🟡 Capa de DOMINIO
├── Application/     🟢 Capa de APLICACIÓN
└── Infrastructure/  🔵 Capa de INFRAESTRUCTURA
```

## Regla fundamental

**Cada capa solo puede depender de las capas interiores.**

| Capa | Puede usar | NO puede usar |
|------|-----------|---------------|
| Domain | Nada externo (solo PHP puro) | Application, Infrastructure |
| Application | Domain | Infrastructure |
| Infrastructure | Domain, Application | — |

## Autoload PSR-4

En `composer.json`:

```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

Esto significa que:

- `App\Domain\Contact\Contact` → `src/Domain/Contact/Contact.php`
- `App\Application\CreateContact\CreateContactHandler` → `src/Application/CreateContact/CreateContactHandler.php`
- `App\Infrastructure\Persistence\Sqlite\SqliteContactRepository` → `src/Infrastructure/Persistence/Sqlite/SqliteContactRepository.php`

## Archivos fuera de src/

| Archivo/Directorio | Propósito |
|---|---|
| `public/index.php` | Punto de entrada web (front controller) |
| `public/api.php` | Punto de entrada API |
| `config.php` | Selección de infraestructura |
| `bootstrap.php` | Inicialización y construcción de dependencias |
| `database/` | Schemas SQL |
| `data/` | Archivos generados (SQLite, JSON) |
| `tests/` | Tests PHPUnit |
| `docs/` | Esta documentación |
| `docker/` | Configuración Docker |

## Flujo de una petición

```
1. Navegador solicita: GET /index.php?action=show&id=1

2. public/index.php
   → Carga bootstrap.php (crea el repositorio)
   → Crea Router y ejecuta dispatch()

3. Router (Infrastructure)
   → Identifica action=show, id=1
   → Crea ShowContactController

4. ShowContactController (Infrastructure)
   → Crea GetContactHandler (Application)
   → Ejecuta handler.handle(query)

5. GetContactHandler (Application)
   → Llama repository.findById(1) — el puerto

6. SqliteContactRepository (Infrastructure, implementa el puerto)
   → Ejecuta SQL, hidrata Contact con sus hijos

7. Vuelta:
   Handler devuelve Contact → Controller incluye vista PHP → HTML al navegador
```
