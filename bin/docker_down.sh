#!/bin/bash

# Detiene y elimina los contenedores de Docker
docker compose -f docker/docker-compose.yml down "$@"
