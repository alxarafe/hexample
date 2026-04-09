# 📂 data/ — Datos de la Aplicación

Este directorio almacena los archivos generados por la aplicación en tiempo
de ejecución.

## Archivos generados

| Archivo | Infraestructura | Descripción |
|---------|----------------|-------------|
| `agenda.sqlite` | SQLite | Base de datos SQLite |
| `contacts.json` | JSON | Archivo JSON con todos los contactos |

## Notas

- Estos archivos se crean automáticamente la primera vez que la
  aplicación se ejecuta.
- Están incluidos en `.gitignore` para no subir datos al repositorio.
- El archivo `.gitkeep` asegura que el directorio exista en el repositorio.
- Para reiniciar la aplicación, simplemente elimina estos archivos.
