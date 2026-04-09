# 🔵 Infrastructure/ — Capa de Infraestructura (Adaptadores)

La capa de infraestructura contiene los **adaptadores**: implementaciones
concretas que conectan el dominio con tecnologías reales.

## Estructura

```
Infrastructure/
├── Persistence/         Adaptadores de SALIDA (driven adapters)
│   ├── Sqlite/          → Persistencia en base de datos SQLite
│   └── Json/            → Persistencia en archivos JSON
└── Http/                Adaptadores de ENTRADA (driving adapters)
    ├── Web/             → Frontend HTML con formularios
    │   ├── Controller/  → Controladores web
    │   ├── View/        → Plantillas PHP/HTML
    │   └── Router.php   → Enrutador web
    └── Api/             → API REST JSON
        ├── Controller/  → Controlador API
        └── ApiRouter.php
```

## Tipos de adaptadores

### Adaptadores de salida (driven)

Son invocados **por la aplicación** para interactuar con el exterior.
Implementan los puertos (interfaces) definidos en el dominio.

- `SqliteContactRepository` → implementa `ContactRepository` con SQLite
- `JsonContactRepository` → implementa `ContactRepository` con JSON

### Adaptadores de entrada (driving)

Son invocados **por el usuario** y traducen las peticiones hacia la aplicación.

- `Web/` → recibe peticiones HTTP del navegador, genera HTML
- `Api/` → recibe peticiones HTTP de clientes API, genera JSON

## Clave didáctica

Ambos adaptadores de persistencia implementan la **misma interfaz**.
Ambos adaptadores de entrada usan los **mismos handlers**.

Esto demuestra la intercambiabilidad que ofrece la arquitectura hexagonal.
