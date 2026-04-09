#!/bin/bash

# Ejecuta los tests de PHPUnit dentro del contenedor
docker compose -f docker/docker-compose.yml exec hexample_php php vendor/bin/phpunit "$@"
