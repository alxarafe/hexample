# 5. Capa de Infraestructura

La capa de infraestructura contiene los **adaptadores**: implementaciones
concretas que conectan los puertos del dominio con tecnologías reales.

## Adaptadores de Persistencia (salida)

### SQLite (`SqliteContactRepository`)

Implementa `ContactRepository` usando PDO con SQLite:

```php
class SqliteContactRepository implements ContactRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(Contact $contact): int
    {
        // SQL para guardar el contacto y sus hijos
    }
}
```

**Características**:
- Base de datos relacional completa en un solo archivo.
- Soporta transacciones, claves foráneas y CASCADE.
- Ideal para aplicaciones pequeñas/medianas.

### JSON (`JsonContactRepository`)

Implementa la **misma interfaz** pero almacena en archivos JSON:

```php
class JsonContactRepository implements ContactRepository
{
    public function __construct(private string $filePath) {}

    public function save(Contact $contact): int
    {
        // Serializar a JSON y escribir en disco
    }
}
```

**Características**:
- No necesita extensiones PHP adicionales.
- Archivo legible por humanos (útil para depuración).
- Demuestra que la misma aplicación funciona con persistencia totalmente diferente.

### La prueba del desacoplamiento

Para cambiar de SQLite a JSON, **solo** hay que modificar `config.php`:

```php
'storage' => 'json',  // Antes: 'sqlite'
```

Ni UNA línea del dominio ni de la aplicación cambia. Esa es la magia.

## Adaptadores HTTP (entrada)

### Web (HTML)

El adaptador web genera páginas HTML con formularios:

```
Navegador → index.php → Router → Controller → Handler → Repository
                                     ↓
                               Vista (PHP/HTML)
```

### API REST (JSON)

El adaptador API devuelve respuestas JSON:

```
curl → api.php → ApiRouter → ApiController → Handler → Repository
                                    ↓
                              JSON Response
```

**Observa**: ambos adaptadores usan los **mismos handlers**.
La diferencia es solo el formato de entrada/salida.

## ¿Qué es un adaptador de entrada vs. salida?

| Tipo | Dirección | Ejemplo | ¿Quién lo invoca? |
|------|-----------|---------|-------------------|
| **Entrada** (driving) | Usuario → Aplicación | Web, API, CLI | El usuario |
| **Salida** (driven) | Aplicación → Exterior | SQLite, JSON, Email | La aplicación |

## Responsabilidades del adaptador

Un buen adaptador:

1. **Traduce** entre el mundo exterior y el dominio.
2. **NO contiene** lógica de negocio.
3. **ES reemplazable** sin afectar al núcleo.

Ejemplo en el controlador web:

```php
// El controlador TRADUCE datos del formulario HTML
// en un Command que el handler entiende.
$command = new CreateContactCommand(
    name:   $_POST['name'],      // ← mundo exterior (HTTP)
    phones: $this->parsePhones(), // ← traducción
);

// El handler no sabe nada de HTTP ni formularios.
$handler->handle($command);
```
