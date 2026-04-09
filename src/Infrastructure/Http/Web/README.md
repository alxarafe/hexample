# 🖥️ Web/ — Adaptador Web (HTML)

Frontend web que genera páginas HTML con formularios para gestionar
la agenda desde un navegador.

## Estructura

```
Web/
├── Router.php              Enruta peticiones por query string
├── Controller/
│   ├── ListContactsController.php    GET ?action=list
│   ├── CreateContactController.php   GET/POST ?action=create
│   ├── ShowContactController.php     GET ?action=show&id=N
│   ├── UpdateContactController.php   GET/POST ?action=edit&id=N
│   └── DeleteContactController.php   GET ?action=delete&id=N
└── View/
    ├── layout_header.php     Cabecera HTML (incluye CSS)
    ├── layout_footer.php     Pie de página HTML
    ├── contact_list.php      Vista de lista de contactos
    ├── contact_form.php      Formulario de crear/editar
    ├── contact_show.php      Detalle de un contacto
    └── error.php             Página de error
```

## Responsabilidad de cada controlador

Cada controlador:
1. Parsea datos de la petición HTTP (GET/POST).
2. Los traduce en un Command o Query de la capa de aplicación.
3. Ejecuta el handler correspondiente.
4. Incluye la vista PHP para generar la respuesta HTML.

**No contienen lógica de negocio.** Son puros traductores HTTP→Aplicación.
