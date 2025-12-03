# Módulo de Usuarios para Drupal

Este módulo muestra un listado paginado de usuarios con sistema de búsqueda en tiempo real. La particularidad es que simula completamente una API externa: los datos de usuarios se generan dinámicamente en cada petición, sin necesidad de base de datos ni archivos externos.

## Características principales

- **Listado paginado**: Muestra 5 usuarios por página con navegación AJAX
- **Búsqueda en tiempo real**: Filtra por nombre, apellidos o email sin recargar la página
- **API simulada**: Los datos se generan al vuelo mediante código PHP, demostrando cómo se integraría con una API real
- **Sin uso de Views**: Todo el código está programado manualmente

## Estructura técnica

El módulo está organizado en tres capas claras:
1. **Controlador** (`UsuariosController`): Maneja las rutas y la lógica principal
2. **Servicio** (`ApiUsuarioService`): Genera los datos de usuarios ficticios
3. **Formulario + JavaScript**: Interfaz de búsqueda con llamadas AJAX

La API en `/mis_usuarios_api` responde a peticiones POST con los filtros aplicados y devuelve JSON paginado. Es un ejemplo práctico de cómo consumir y simular APIs externas en Drupal manteniendo separación de responsabilidades.

---

