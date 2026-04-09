# 1. ¿Qué es la Arquitectura Hexagonal?

## Origen

La **Arquitectura Hexagonal** (también llamada **Ports & Adapters**) fue propuesta
por **Alistair Cockburn** en 2005. Su objetivo es crear aplicaciones que puedan
funcionar igual de bien con o sin interfaz de usuario, con o sin base de datos,
con o sin servicios externos.

## El problema que resuelve

En la mayoría de aplicaciones, la lógica de negocio está mezclada con:

- La base de datos (consultas SQL dentro de controladores)
- El framework web (Request/Response por todas partes)
- Servicios externos (APIs, emails, etc.)

Esto crea un **acoplamiento** que hace difícil:

- ✕ Cambiar de base de datos
- ✕ Probar la lógica sin levantar un servidor
- ✕ Reutilizar la lógica en diferentes contextos (web, CLI, API)

## La solución: Puertos y Adaptadores

La arquitectura hexagonal propone dividir la aplicación en **tres zonas**:

```
                    ┌─────────────────────────────┐
                    │                             │
  ┌─────────┐      │    ┌─────────────────┐      │      ┌──────────┐
  │  Web    │─────▶│    │                 │      │◀─────│ SQLite   │
  │ (HTML)  │      │    │    DOMINIO      │      │      └──────────┘
  └─────────┘      │    │  (reglas de     │      │
                    │    │   negocio)      │      │      ┌──────────┐
  ┌─────────┐      │    │                 │      │◀─────│  JSON    │
  │  API    │─────▶│    └────────▲────────┘      │      └──────────┘
  │ (JSON)  │      │             │               │
  └─────────┘      │    ┌────────┴────────┐      │
                    │    │   APLICACIÓN    │      │
                    │    │  (casos de uso) │      │
                    │    └─────────────────┘      │
                    │                             │
                    │      INFRAESTRUCTURA        │
                    └─────────────────────────────┘
```

### 🟡 Dominio (centro)

- Contiene las **reglas de negocio** puras
- NO depende de NADA externo
- Define **Puertos** (interfaces) para comunicarse con el exterior
- Ejemplo: `ContactRepository` es un puerto

### 🟢 Aplicación (intermedia)

- Orquesta los casos de uso
- Usa el dominio y los puertos
- NO sabe de tecnología concreta

### 🔵 Infraestructura (exterior)

- Implementa los puertos con tecnología concreta
- Proporciona los **Adaptadores**: SQLite, JSON, HTML, API...
- Es la única capa que "sabe" de tecnología

## ¿Por qué "hexagonal"?

El nombre viene de la representación gráfica: el dominio se dibuja como un
hexágono con múltiples "caras" (puertos) donde se conectan adaptadores.
No tiene nada que ver con el número 6 — un pentágono serviría igual.

## Regla de oro

**Las dependencias SIEMPRE apuntan hacia adentro.**

- La infraestructura depende de la aplicación
- La aplicación depende del dominio
- El dominio NO depende de nada

Esta regla garantiza que puedes cambiar cualquier parte externa sin
afectar al núcleo de tu aplicación.
