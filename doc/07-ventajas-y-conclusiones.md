# 7. Ventajas y Conclusiones

## Ventajas demostradas en Hexample

### 1. Intercambiabilidad de tecnología

**Demostración**: Cambiando UNA línea en `config.php`, la aplicación
pasa de SQLite a JSON. El dominio y la aplicación no se enteran.

```php
// config.php
'storage' => 'json',  // ← Cambia esto y todo sigue funcionando
```

Esto es posible porque el dominio define el **puerto** (interfaz) y la
infraestructura proporciona los **adaptadores** (implementaciones).

### 2. Múltiples interfaces de usuario

**Demostración**: La misma lógica de negocio sirve:
- Un frontend HTML (`index.php`)
- Una API REST JSON (`api.php`)

Ambos usan los **mismos handlers** de la capa de aplicación.
Mañana podríamos añadir una interfaz CLI sin tocar nada existente.

### 3. Testabilidad

**Demostración**: Los tests unitarios del dominio (20 tests) se ejecutan
sin base de datos, sin servidor web, sin Docker.

El dominio es PHP puro → se prueba en milisegundos.

### 4. Claridad y mantenibilidad

La estructura de carpetas refleja la arquitectura:
- ¿Quieres entender las reglas de negocio? → `src/Domain/`
- ¿Quieres saber qué puede hacer la aplicación? → `src/Application/`
- ¿Quieres cambiar una tecnología? → `src/Infrastructure/`

### 5. Protección del dominio

Las validaciones de negocio viven en el dominio:
- Un `Email` siempre tiene formato válido.
- Un `Contact` siempre tiene nombre.
- Un `Phone` siempre tiene número.

Ningún adaptador puede saltarse estas reglas.

## ¿Cuándo usar arquitectura hexagonal?

### ✅ Recomendable cuando:

- La lógica de negocio es compleja.
- Necesitas soportar múltiples interfaces (web, API, CLI).
- Quieres poder cambiar de tecnología sin reescribir todo.
- Necesitas tests unitarios rápidos y fiables.
- El proyecto va a crecer y ser mantenido a largo plazo.

### ⚠️ Puede ser excesivo cuando:

- Es un script de un solo uso.
- La aplicación es un CRUD trivial sin lógica de negocio.
- Solo habrá UNA interfaz y UNA base de datos, siempre.

## Conceptos clave para recordar

| Concepto | Qué es | Ejemplo en Hexample |
|---|---|---|
| **Puerto** | Interfaz que define una necesidad | `ContactRepository` |
| **Adaptador** | Implementación concreta de un puerto | `SqliteContactRepository` |
| **Entidad** | Objeto con identidad | `Contact` |
| **Value Object** | Objeto definido por su valor | `Phone`, `Email`, `Address` |
| **Agregado** | Grupo de objetos con raíz | `Contact` + sus hijos |
| **Caso de uso** | Operación que la aplicación ofrece | `CreateContactHandler` |
| **Command** | DTO que describe una intención | `CreateContactCommand` |
| **Query** | DTO que solicita información | `ListContactsQuery` |
| **Evento de dominio** | Hecho que ya ocurrió | `ContactCreated` |
| **EventDispatcher** | Puerto para despachar eventos | `InMemoryEventDispatcher` |
| **Suscriptor** | Reacción a un evento | `LogContactActivity` |

## Para seguir aprendiendo

- **Alistair Cockburn**: [Hexagonal Architecture](https://alistair.cockburn.us/hexagonal-architecture/)
- **Vaughn Vernon**: *Implementing Domain-Driven Design*
- **Carlos Buenosvinos et al.**: *Domain-Driven Design in PHP*
