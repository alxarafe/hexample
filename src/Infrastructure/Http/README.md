# 🌐 Http/ — Adaptadores HTTP (Entrada)

Este directorio contiene los dos adaptadores de entrada HTTP del proyecto.
Ambos usan los **mismos handlers** de la capa de aplicación, demostrando
el desacoplamiento de la arquitectura hexagonal.

## Adaptadores

### `Web/` — Frontend HTML

Genera páginas HTML con formularios para interactuar con la agenda
desde un navegador web.

- **Punto de entrada**: `public/index.php`
- **Router**: `Web/Router.php` — enruta por query string (`?action=list`)
- **Controladores**: traducen datos de formularios HTML en Commands/Queries
- **Vistas**: plantillas PHP que generan el HTML final

### `Api/` — API REST JSON

Expone la misma funcionalidad como API REST para clientes programáticos
(curl, Postman, aplicaciones móviles, etc.).

- **Punto de entrada**: `public/api.php`
- **Router**: `Api/ApiRouter.php`
- **Controlador**: `Api/Controller/ContactApiController.php`
- **Formato**: JSON de entrada y salida

## Flujo comparado

```
WEB:  Navegador → index.php → Router → WebController → Handler → Repositorio
API:  curl      → api.php   → ApiRouter → ApiController → Handler → Repositorio
                                                    ↑
                                            MISMO handler
```
