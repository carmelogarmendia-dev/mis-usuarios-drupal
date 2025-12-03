# Módulo Drupal: Listado de Usuarios con AJAX

## Descripción
Módulo que muestra listado paginado de usuarios con sistema de búsqueda en tiempo real.

## Características
- Listado paginado (5 usuarios/página)
- Búsqueda por nombre, apellidos y email
- Funcionalidad completa con AJAX
- API simulada que genera datos al vuelo
- Sin uso de Views - todo programado manualmente

## Instalación
1. Copiar carpeta `mis_usuarios` a `web/modules/custom/`
2. Habilitar módulo
3. Acceder a `/usuarios` (Creado link en menú de administración)

## Estructura del módulo
- `src/Controller/UsuariosController.php` - Controlador principal
- `src/Service/ApiUsuarioService.php` - Servicio que simula API
- `src/Form/BuscarUsuariosForm.php` - Formulario de búsqueda
- `js/usuarios-ajax.js` - Lógica AJAX del frontend

## Tecnologías utilizadas
- Drupal 9/10
- PHP 7.4+
- JavaScript (jQuery)
- AJAX nativo de Drupal

## Autor
Carmelo Garmendia 

## Licencia
MIT