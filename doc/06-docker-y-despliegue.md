# 6. Docker y Despliegue

## Servicios

El proyecto usa dos contenedores Docker:

| Servicio | Imagen | Puerto | Función |
|---|---|---|---|
| `hexample_php` | `php:8.2-fpm` | 9000 (interno) | Ejecuta PHP |
| `hexample_nginx` | `nginx:alpine` | 8089 | Servidor web |

> **Nota**: No necesitamos contenedor de base de datos porque SQLite es
> un archivo local y JSON son archivos en disco.

## Puesta en marcha

```bash
cd docker
docker compose up -d
docker compose exec hexample_php composer install
```

## Acceso

- **Web**: http://localhost:8089
- **API**: http://localhost:8089/api.php?action=list

## Estructura Docker

```
docker/
├── docker-compose.yml     Orquestación de servicios
├── .env                   Variables de entorno
└── etc/
    ├── php/
    │   ├── Dockerfile     PHP 8.2-FPM + PDO SQLite + Composer
    │   └── php.ini        Configuración PHP
    └── nginx/
        └── default.conf   Virtual host Nginx
```

## Personalización

### Cambiar el puerto

En `docker/.env`:

```
HTTP_PORT=9090
```

### Ejecutar tests dentro de Docker

```bash
docker compose exec hexample_php php vendor/bin/phpunit
```

### Acceder al contenedor PHP

```bash
docker compose exec hexample_php bash
```

## Sin Docker

Si no quieres usar Docker, puedes arrancar con el servidor integrado de PHP:

```bash
composer install
php -S localhost:8000 -t public/
```

Requisitos:
- PHP >= 8.2
- Extensión `pdo_sqlite` (para almacenamiento SQLite)
