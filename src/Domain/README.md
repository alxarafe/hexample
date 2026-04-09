# 🟡 Domain/ — Capa de Dominio

El dominio es el **corazón** de la aplicación. Contiene las reglas de negocio
puras y **no depende de ninguna tecnología externa** (ni base de datos, ni
framework, ni HTTP).

## Contenido

```
Domain/
└── Contact/
    ├── Contact.php                 Entidad raíz (Aggregate Root)
    ├── Phone.php                   Value Object — Teléfono
    ├── PhoneType.php               Enum — Tipos de teléfono
    ├── Email.php                   Value Object — Correo electrónico
    ├── Address.php                 Value Object — Dirección postal
    ├── ContactRepository.php       Puerto (interfaz) de persistencia
    └── ContactNotFoundException.php  Excepción de dominio
```

## Conceptos clave

| Concepto | Descripción | Ejemplo |
|----------|-------------|---------|
| **Entidad** | Objeto con identidad (ID) | `Contact` |
| **Value Object** | Objeto definido por su valor, inmutable | `Phone`, `Email`, `Address` |
| **Agregado** | Grupo de objetos con una raíz que protege su consistencia | `Contact` + hijos |
| **Puerto** | Interfaz que define una necesidad del dominio | `ContactRepository` |

## Regla de oro

**Ningún `use` ni `import` en esta capa debe apuntar a `Application\` ni a `Infrastructure\`.**

Si ves un `use App\Infrastructure\...` aquí, algo está mal.
