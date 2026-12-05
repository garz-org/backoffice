# PinEat · Backoffice

Panel de administración de **PinEat** (red social gastronómica). Lo usan los administradores para gestionar todo el contenido y los usuarios de la plataforma.

Hecho con **Laravel 8** y vistas **Blade**.

## Funcionalidades

- Login de administradores, con middleware propio de autenticación (`Autenticacion`) y validación de formularios (`ValidarCampos`)
- ABM (alta, baja y modificación) completo de:
  - Personas (perfiles de usuario)
  - Publicaciones
  - Comentarios
  - Interacciones (likes)
  - Grupos
  - Roles
  - Miembros de grupos
- Menú de navegación y formularios con estilos propios

## Rutas principales

Cada módulo tiene las mismas acciones:

| Ruta | Acción |
|---|---|
| `GET /{modulo}/listar` | Listado |
| `GET /{modulo}/insertar` · `POST /{modulo}/insertar` | Formulario y alta |
| `GET /{modulo}/modificar/{id}` · `POST /{modulo}/modificar` | Formulario y edición |
| `GET /{modulo}/eliminar/{id}` | Baja |

Módulos: `personas`, `publicaciones`, `comentarios`, `interacciones`, `grupos`, `roles`, `personaGrupos`.

## Tecnologías

- PHP 8 / Laravel 8
- Blade, HTML y CSS
- MySQL (comparte la base `pineatDB` con las APIs)

## Instalación

```bash
composer install
cp .env.example .env        # completar los datos de la base de datos
php artisan key:generate
php artisan serve --port=8004
```

Después entrá a `http://localhost:8004/login`.

## Proyecto PinEat

Parte de un sistema de microservicios: [frontend](https://github.com/garz-org/diseno-web) · [api-usuarios](https://github.com/garz-org/api-usuarios) · [api-posts](https://github.com/garz-org/api-posts) · [api-grupos](https://github.com/garz-org/api-grupos) · [pineatDB](https://github.com/garz-org/pineatDB) · [docker](https://github.com/garz-org/docker) · [ansible](https://github.com/garz-org/ansible)

## Autores

Proyecto del grupo **GARZ**, 3.º BH de la Escuela Superior de Informática (ESI, UTU), Uruguay, 2024.

| Integrante | Rol | Trabajo principal |
|---|---|---|
| **Anna Mourelle** | Coordinadora (líder) | Infraestructura (Ansible, Docker), APIs, backoffice, frontend y base de datos |
| **Zoé Cardoso** | Sub-coordinadora | Frontend, organización del [tablero del proyecto](https://github.com/orgs/garz-org/projects/1/views/1) y plan de empresa (Formación Empresarial) |
| **Gonzalo Gaite** | Miembro | Base de datos y documentación de Análisis y Diseño de Aplicaciones |
