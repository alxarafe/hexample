# 🚪 public/ — Puntos de Entrada (Front Controllers)

Este directorio contiene los archivos accesibles públicamente desde el
servidor web. Es la "puerta de entrada" a la aplicación.

## Archivos

### `index.php` — Front Controller Web

Punto de entrada para la interfaz web (HTML). Carga el bootstrap,
crea el router web y despacha la petición.

**URL**: `http://localhost:8089/` o `http://localhost:8089/index.php?action=list`

### `api.php` — Front Controller API

Punto de entrada para la API REST (JSON). Carga el **mismo** bootstrap
(mismo repositorio, misma aplicación) pero usa el router API.

**URL**: `http://localhost:8089/api.php?action=list`

## Concepto clave

Ambos front controllers:
1. Cargan `bootstrap.php` (que crea el repositorio según `config.php`).
2. Crean un router (Web o API).
3. Ejecutan `dispatch()`.

La diferencia es solo el **formato de salida**: HTML vs. JSON.
El núcleo de la aplicación es el mismo.
