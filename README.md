# Nexus Academy

Plataforma web educativa y administrativa para presentar herramientas escolares y gestionar contenido, solicitudes de contacto, usuarios y suscripciones desde un panel interno.

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white" alt="PHP 8.2" />
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12" />
  <img src="https://img.shields.io/badge/PostgreSQL-base%20de%20datos-4169E1?logo=postgresql&logoColor=white" alt="PostgreSQL" />
  <img src="https://img.shields.io/badge/SQL%20Server-configurable-CC2927?logo=microsoftsqlserver&logoColor=white" alt="SQL Server configurable" />
  <img src="https://img.shields.io/badge/Composer-dependencias-885630?logo=composer&logoColor=white" alt="Composer" />
  <img src="https://img.shields.io/badge/Blade-vistas-FF2D20?logo=laravel&logoColor=white" alt="Blade" />
  <img src="https://img.shields.io/badge/HTML5-markup-E34F26?logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-estilos-1572B6?logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/JavaScript-interactividad-F7DF1E?logo=javascript&logoColor=black" alt="JavaScript" />
  <img src="https://img.shields.io/badge/Vite-assets-646CFF?logo=vite&logoColor=white" alt="Vite" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-estilos-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />
</p>

> **Stack:** este repositorio está desarrollado con PHP y Laravel. No usa .NET 9 ni Angular 22; por eso no se muestran badges de esas tecnologías. PostgreSQL es el motor usado en el entorno de desarrollo; Laravel también tiene conexiones configuradas para otros motores.

## Enfoque de la plataforma

Nexus Academy conecta la presentación pública de una propuesta educativa con herramientas internas para operarla:

- **Experiencia pública:** landing page, materias, funcionalidades administrativas, planes, artículos y formularios de contacto.
- **Seguimiento de solicitudes:** el equipo puede revisar contactos, actualizar su estado, agregar notas y continuar la conversación por correo o WhatsApp.
- **Contenido:** el equipo de marketing y administración puede crear, editar, publicar y organizar artículos educativos.
- **Gestión de usuarios:** cuentas con roles, estado, verificación de correo y flujo de solicitudes para obtener el rol de marketing.
- **Comunicación:** suscripciones con registro de consentimientos y herramientas administrativas para correos individuales o masivos.

## Módulos web

| Módulo | Funcionalidad |
| --- | --- |
| Sitio público | Inicio, información de Nexus Academy, materias educativas, características administrativas y planes. |
| Autenticación | Registro, inicio y cierre de sesión, recuperación de contraseña, verificación de correo y acceso con Google OAuth cuando se configuran sus credenciales. |
| Dashboard | Resumen de actividad y accesos a los módulos según el rol del usuario. |
| Artículos | Catálogo público, detalle por slug, descarga en PDF y administración del contenido. |
| Contactos | Formularios públicos y panel de seguimiento de solicitudes, estados, notas, exportación CSV, correo y WhatsApp. |
| Usuarios | Consulta de cuentas, actualización de roles y estados, y aprobación o rechazo de solicitudes de marketing. |
| Suscripciones | Registro de correo y consentimientos; administración y envío de mensajes para suscriptores. |
| Perfil | Visualización y edición de datos personales y contraseña para usuarios autenticados. |

### Acceso por tipo de ruta

- **Públicas:** landing, información, catálogo de artículos, contacto, registro, inicio de sesión y suscripción.
- **Autenticadas:** perfil y dashboard; algunas funciones requieren además correo verificado.
- **Marketing y administración:** gestión de artículos y contactos, usuarios y solicitudes de marketing.
- **Solo administración:** gestión de suscripciones y campañas de correo.

El acceso se controla con guards y middleware de autenticación, verificación de correo y roles (`usuario`, `marketing`, `administrador`). No se incluyen credenciales de acceso en el repositorio.

## Rutas principales

Las rutas de la aplicación se definen en [`routes/web.php`](routes/web.php). La mayoría de las páginas de Nexus Academy usan el prefijo `/nexus-academy`.

| Ruta | Uso |
| --- | --- |
| `/nexus-academy` | Landing page |
| `/nexus-academy/materias-educativas` | Información educativa |
| `/nexus-academy/caracteristicas-administrativas` | Funcionalidades administrativas |
| `/nexus-academy/login` y `/nexus-academy/register` | Acceso y registro |
| `/nexus-academy/forgot-password` | Solicitud de restablecimiento |
| `/nexus-academy/contacto` y `/nexus-academy/contacto-formulario` | Formularios públicos |
| `/nexus-academy/articulos` | Catálogo de artículos para usuarios autenticados |
| `/nexus-academy/dashboard` | Panel de usuario autenticado y verificado |
| `/nexus-academy/contactos-solicitudes` | Gestión de contactos para marketing y administración |
| `/nexus-academy/articulos-admin` | Administración de artículos |
| `/nexus-academy/usuarios` | Gestión de usuarios |
| `/nexus-academy/subscriptions` | Gestión administrativa de suscripciones |

Las rutas de creación y actualización usan los métodos HTTP apropiados (`GET`, `POST`, `PUT` y `DELETE`) y aplican middleware de acuerdo con su nivel de acceso. Para ver el listado completo localmente:

```bash
php artisan route:list --path=nexus-academy
```

## Arquitectura MVC

La aplicación sigue el patrón **Modelo-Vista-Controlador (MVC)** de Laravel:

```text
Navegador
   |
   v
routes/web.php -> middleware -> app/Http/Controllers
                                     |
                       +-------------+-------------+
                       v                           v
                 app/Models                  resources/views
                       |                    /NexusAcademy (Blade)
                       v
                Base de datos
```

- **Rutas:** `routes/web.php` enlaza URLs con controladores o vistas y agrupa el acceso por autenticación, verificación y rol.
- **Controladores:** `app/Http/Controllers` procesa solicitudes, valida datos y coordina las operaciones.
- **Modelos:** `app/Models` representa entidades y consultas mediante Eloquent.
- **Vistas:** `resources/views/NexusAcademy` contiene plantillas Blade para las páginas públicas, autenticación, dashboard, administración y correo.
- **Interfaz:** HTML, CSS y JavaScript; Vite y Tailwind CSS gestionan los assets del frontend.
- **Middleware:** `app/Http/Middleware` aplica autenticación, verificación de correo y autorización por rol.

## Arquitectura de la base de datos

La base de datos es relacional. Laravel Eloquent gestiona las consultas y las migraciones de `database/migrations` versionan el esquema. La conexión se selecciona con `DB_CONNECTION` en `.env`; el proyecto incluye configuración de Laravel para PostgreSQL, SQLite, MySQL, MariaDB y SQL Server. El siguiente diagrama usa nombres funcionales de Nexus Academy para facilitar su lectura.

```mermaid
erDiagram
    NEXUS_USERS ||--o{ NEXUS_ARTICLES : author
    NEXUS_USERS {
        bigint id PK
        string email UK
        string rol
        string status
    }
    NEXUS_ARTICLES {
        bigint id PK
        string slug UK
        string status
    }
    NEXUS_CONTACTS {
        bigint id PK
        string email
        string status
        timestamp contacted_at
    }
    NEXUS_SUBSCRIPTIONS {
        bigint id PK
        string email UK
        boolean terms_accepted
        boolean promotional_messages_accepted
    }
```

- **Usuarios:** cuentas, datos de perfil, verificación, roles y estado.
- **Artículos:** contenido, slug, estado editorial y relación con su autor.
- **Contactos Nexus Academy:** solicitudes públicas y datos para su seguimiento.
- **Suscripciones Nexus Academy:** correo único, consentimientos y fecha del último envío.
- **Tablas de soporte Laravel:** sesiones, tokens de restablecimiento, caché y trabajos en cola, según la configuración.

Las etiquetas del diagrama describen los módulos funcionales; las tablas y columnas concretas están definidas en las migraciones.

La configuración de base de datos y las credenciales se mantienen en el archivo local `.env`, que no debe subirse al repositorio.

## Requisitos

- PHP **8.2 o superior, menor que 9.0** (restricción de Composer `^8.2`) y extensiones requeridas por Laravel.
- Composer.
- Node.js y npm para compilar los assets.
- Un motor de base de datos compatible. PostgreSQL es el recomendado para el entorno actual.

## Instalación local

```powershell
git clone https://github.com/whaomi23/Nexus-Academy.git
Set-Location Nexus-Academy
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Edita `.env` para configurar la conexión a la base de datos y los servicios que vayas a utilizar. Crea la base de datos antes de correr las migraciones:

```powershell
php artisan migrate
npm install
npm run build
```

Para iniciar la aplicación:

```powershell
php artisan serve
```

Abre `http://127.0.0.1:8000/nexus-academy`. Durante el desarrollo, ejecuta `npm run dev` en otra terminal para compilar los assets con recarga automática.

También se puede usar el script de desarrollo de Composer (`composer run dev`), que inicia el servidor, Vite, la cola y los logs de Laravel.

## Pruebas

```powershell
php artisan test
```

## Capturas de pantalla

### Landing page

<p align="center">
  <img src="docs/screenshots/landing-hero.jpg" width="48%" alt="Portada de Nexus Academy" />
  <img src="docs/screenshots/landing-overview.jpg" width="48%" alt="Presentación de la plataforma" />
</p>

<p align="center">
  <img src="docs/screenshots/landing-educational.jpg" width="48%" alt="Funcionalidades educativas" />
  <img src="docs/screenshots/landing-administrative.jpg" width="48%" alt="Funcionalidades administrativas" />
</p>

<p align="center">
  <img src="docs/screenshots/landing-plans.jpg" width="48%" alt="Planes de Nexus Academy" />
  <img src="docs/screenshots/landing-footer.jpg" width="48%" alt="Contacto y pie de página" />
</p>

### Acceso y panel administrativo

<p align="center">
  <img src="docs/screenshots/login.jpg" width="70%" alt="Formulario de inicio de sesión" />
</p>

<p align="center">
  <img src="docs/screenshots/admin-dashboard.jpg" width="70%" alt="Dashboard administrativo" />
</p>

<p align="center">
  <img src="docs/screenshots/admin-subscriptions.jpg" width="70%" alt="Gestión de suscripciones" />
</p>

Las capturas administrativas omiten listados de usuarios y contactos para no publicar información personal.
