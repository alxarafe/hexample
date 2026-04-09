# 🔌 Api/ — Adaptador API REST (JSON)

API REST que expone la funcionalidad de la agenda en formato JSON,
pensada para clientes programáticos (curl, Postman, apps móviles, etc.).

## Estructura

```
Api/
├── ApiRouter.php                   Enruta peticiones API
└── Controller/
    └── ContactApiController.php    Controlador unificado CRUD
```

## Endpoints

| Acción | Método | URL | Body |
|--------|--------|-----|------|
| Listar | GET | `api.php?action=list` | — |
| Ver | GET | `api.php?action=show&id=1` | — |
| Crear | POST | `api.php?action=create` | JSON |
| Actualizar | POST | `api.php?action=update&id=1` | JSON |
| Eliminar | DELETE | `api.php?action=delete&id=1` | — |

## Ejemplo de uso

```bash
# Listar contactos
curl http://localhost:8000/api.php?action=list

# Crear contacto
curl -X POST http://localhost:8000/api.php?action=create \
  -H "Content-Type: application/json" \
  -d '{"name":"Ana","surname":"García","phones":[{"number":"612345678","type":"movil"}]}'
```

## Códigos de respuesta HTTP

- `200` — Operación exitosa
- `201` — Recurso creado
- `404` — Contacto no encontrado
- `422` — Error de validación (datos inválidos)
- `500` — Error interno del servidor
