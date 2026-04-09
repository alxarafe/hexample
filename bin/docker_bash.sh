#!/bin/bash

# Entra en la consola interactiva del contenedor PHP
docker compose -f docker/docker-compose.yml exec hexample_php bash "$@"
