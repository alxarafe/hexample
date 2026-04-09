#!/bin/bash

# Reinicia los contenedores de Docker
docker compose -f docker/docker-compose.yml restart "$@"
