#!/bin/bash

# Arranca los contenedores de Docker en segundo plano
docker compose -f docker/docker-compose.yml up -d "$@"
