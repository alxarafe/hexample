# 📦 src/ — Código fuente de la aplicación

Este directorio contiene todo el código fuente organizado en las tres capas
de la arquitectura hexagonal:

```
src/
├── Domain/           🟡 Capa de DOMINIO
├── Application/      🟢 Capa de APLICACIÓN
└── Infrastructure/   🔵 Capa de INFRAESTRUCTURA
```

## Regla fundamental de dependencias

Las dependencias **siempre apuntan hacia adentro**:

- `Infrastructure/` → puede usar `Application/` y `Domain/`
- `Application/` → puede usar `Domain/`
- `Domain/` → **NO depende de nada** (solo PHP puro)

## Autoload

Se usa el estándar **PSR-4** configurado en `composer.json`:

```
App\  →  src/
```

Por ejemplo, la clase `App\Domain\Contact\Contact` se encuentra en
`src/Domain/Contact/Contact.php`.
