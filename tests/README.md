# 🧪 tests/ — Tests Automatizados

Tests escritos con **PHPUnit 10** organizados en dos suites:

## Estructura

```
tests/
├── Unit/                          Tests unitarios (sin I/O)
│   └── Domain/Contact/
│       ├── ContactTest.php        Tests del agregado Contact
│       ├── PhoneTest.php          Tests del Value Object Phone
│       ├── EmailTest.php          Tests del Value Object Email
│       └── AddressTest.php        Tests del Value Object Address
└── Integration/                   Tests de integración (con I/O)
    └── Persistence/
        ├── SqliteContactRepositoryTest.php   Tests del adaptador SQLite
        └── JsonContactRepositoryTest.php     Tests del adaptador JSON
```

## Ejecución

```bash
# Todos los tests
php vendor/bin/phpunit

# Solo tests unitarios (dominio, muy rápidos)
php vendor/bin/phpunit --testsuite=Unit

# Solo tests de integración
php vendor/bin/phpunit --testsuite=Integration
```

## Tests unitarios vs. de integración

| Tipo | ¿Usa I/O? | Velocidad | Qué prueba |
|------|-----------|-----------|------------|
| **Unitario** | No | Milisegundos | Reglas de dominio, validaciones |
| **Integración** | Sí (disco, BD) | Más lento | Repositorios completos |

## Nota sobre SQLite

Los tests de `SqliteContactRepositoryTest` requieren la extensión
`php-sqlite3`. Si no está instalada localmente, se pueden ejecutar
dentro del contenedor Docker:

```bash
docker compose exec hexample_php php vendor/bin/phpunit --testsuite=Integration
```
