# 🐳 docker/ — Configuración Docker

Configuración de Docker para ejecutar la aplicación en contenedores.

## Servicios

| Servicio | Contenedor | Imagen | Puerto |
|----------|-----------|--------|--------|
| PHP-FPM | `hexample_php` | `php:8.2-fpm` | 9000 (interno) |
| Nginx | `hexample_nginx` | `nginx:alpine` | 8089 → 80 |

> No se necesita contenedor de base de datos porque SQLite es un archivo
> local y JSON son archivos en disco.

## Uso

```bash
# Arrancar
cd docker
docker compose up -d

# Instalar dependencias PHP
docker compose exec hexample_php composer install

# Ejecutar tests
docker compose exec hexample_php php vendor/bin/phpunit

# Parar
docker compose down
```

## Estructura

```
docker/
├── docker-compose.yml    Orquestación de servicios
├── .env                  Variables de entorno (puertos, nombres)
└── etc/
    ├── php/
    │   ├── Dockerfile    PHP 8.2-FPM + PDO SQLite + Composer
    │   └── php.ini       Configuración PHP
    └── nginx/
        └── default.conf  Configuración del servidor web
```

## Personalización

Edita `.env` para cambiar los puertos u otros parámetros:

```env
HTTP_PORT=9090          # Cambiar el puerto web
PHP_CONTAINER=mi_php    # Cambiar nombre del contenedor
```
