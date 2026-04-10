# 📒 Hexample — Arquitectura Hexagonal en PHP

![PHP Version](https://img.shields.io/badge/php-%3E%3D8.5-777bb4?logo=php)
![Tests](https://github.com/rsanjose/hexample/actions/workflows/tests.yml/badge.svg)
![License](https://img.shields.io/badge/license-MIT-green)

> **Aplicación didáctica** para aprender y enseñar arquitectura hexagonal
> utilizando una sencilla **Agenda Personal** como caso de uso.

## 🎯 ¿Qué aprenderás con este proyecto?

1. **Qué es la arquitectura hexagonal** y por qué es útil.
2. **Separación en capas**: Dominio → Aplicación → Infraestructura.
3. **Puertos y adaptadores**: cómo desacoplar la lógica de negocio de la tecnología.
4. **Intercambiabilidad**: cambiar de SQLite a JSON sin tocar el dominio.
5. **Dos interfaces para el mismo núcleo**: Web HTML y API REST.
6. **Value Objects, Entidades y Agregados** en la práctica.
7. **Tests unitarios y de integración** con PHPUnit.

## 📁 Estructura del Proyecto

```
hexample/
├── src/
│   ├── Domain/           🟡 DOMINIO — Reglas de negocio (0 dependencias)
│   │   └── Contact/
│   │       ├── Contact.php          Entidad raíz (Agregado)
│   │       ├── Phone.php            Value Object
│   │       ├── Email.php            Value Object
│   │       ├── Address.php          Value Object
│   │       ├── PhoneType.php        Enum
│   │       ├── ContactRepository.php    ← PUERTO (interfaz)
│   │       └── ContactNotFoundException.php
│   │
│   ├── Application/      🟢 APLICACIÓN — Casos de uso
│   │   ├── CreateContact/
│   │   ├── ListContacts/
│   │   ├── GetContact/
│   │   ├── UpdateContact/
│   │   └── DeleteContact/
│   │
│   └── Infrastructure/   🔵 INFRAESTRUCTURA — Adaptadores
│       ├── Persistence/
│       │   ├── Sqlite/
│       │   │   └── SqliteContactRepository.php    ← ADAPTADOR
│       │   └── Json/
│       │       └── JsonContactRepository.php      ← ADAPTADOR
│       └── Http/
│           ├── Web/      (Frontend HTML)
│           └── Api/      (API REST JSON)
│
├── public/
│   ├── index.php         Front controller WEB
│   └── api.php           Front controller API
│
├── tests/                Tests PHPUnit
├── database/             Schema SQL
├── data/                 Datos de SQLite y JSON (generados)
├── docker/               Configuración Docker
└── doc/                 Documentación didáctica
```

## 🚀 Puesta en marcha

### Opción 1: Con Docker (recomendado)

```bash
./bin/docker_up.sh
./bin/docker_bash.sh
composer install
```

Acceder a:
- **Web**: http://localhost:8089
- **API**: http://localhost:8089/api.php?action=list

### Opción 2: Servidor de desarrollo PHP

```bash
composer install
php -S localhost:8000 -t public/
```

Acceder a:
- **Web**: http://localhost:8000
- **API**: http://localhost:8000/api.php?action=list

> **Nota**: Necesitas la extensión `php-sqlite3` para usar el almacenamiento SQLite.

## 🔄 Cambiar la infraestructura de persistencia

Edita `config.php` y cambia el valor de `storage`:

```php
// SQLite (base de datos relacional ligera)
'storage' => 'sqlite',

// JSON (archivos en disco)
'storage' => 'json',
```

**¡Sin tocar ni una sola línea más!** Esta es la demostración principal
de la arquitectura hexagonal: el dominio y la aplicación no cambian.

## 🔌 API REST

| Acción | Método | URL | Body |
|--------|--------|-----|------|
| Listar | GET | `api.php?action=list` | — |
| Ver | GET | `api.php?action=show&id=1` | — |
| Crear | POST | `api.php?action=create` | JSON |
| Actualizar | POST | `api.php?action=update&id=1` | JSON |
| Eliminar | DELETE | `api.php?action=delete&id=1` | — |

### Ejemplo de creación vía API

```bash
curl -X POST http://localhost:8000/api.php?action=create \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Carlos",
    "surname": "Rodríguez",
    "phones": [{"number": "612345678", "type": "movil", "label": "Personal"}],
    "emails": [{"email": "carlos@test.com", "label": "Trabajo"}],
    "addresses": [{"street": "Calle Mayor 1", "city": "Madrid", "zip": "28001"}]
  }'
```

## 🧪 Tests

```bash
# Todos los tests (vía script bin)
./bin/tests.sh

# Todos los tests (manual)
php vendor/bin/phpunit

# Solo tests unitarios (dominio)
php vendor/bin/phpunit --testsuite=Unit

# Solo tests de integración (repositorios)
php vendor/bin/phpunit --testsuite=Integration
```

## 📚 Documentación

Consulta la [documentación didáctica completa](doc/) en español:

1. [¿Qué es la Arquitectura Hexagonal?](doc/01-que-es-arquitectura-hexagonal.md)
2. [Estructura del Proyecto](doc/02-estructura-del-proyecto.md)
3. [Capa de Dominio](doc/03-capa-de-dominio.md)
4. [Capa de Aplicación](doc/04-capa-de-aplicacion.md)
5. [Capa de Infraestructura](doc/05-capa-de-infraestructura.md)
6. [Docker y Despliegue](doc/06-docker-y-despliegue.md)
7. [Ventajas y Conclusiones](doc/07-ventajas-y-conclusiones.md)
8. [Eventos de Dominio](doc/08-eventos-de-dominio.md)

## 📋 Licencia

MIT — Uso libre para formación y aprendizaje.
