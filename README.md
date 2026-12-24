# Nexus Academy

Plataforma web educativa para presentar funcionalidades escolares y administrar el contenido, los contactos y las suscripciones de Nexus Academy.

## Enfoque de la plataforma

Nexus Academy reúne en una experiencia web la presentación de una propuesta educativa y las herramientas para gestionarla. El sitio público explica las funcionalidades educativas y administrativas, presenta los planes y facilita el contacto. El panel interno ayuda al equipo a dar seguimiento a solicitudes, administrar usuarios y publicar contenido. Las suscripciones permiten mantener una vía de comunicación con las personas interesadas.

## Arquitectura de la base de datos

La aplicación usa una base de datos relacional gestionada mediante Laravel y Eloquent. Las migraciones versionan la estructura para que el esquema pueda crearse y actualizarse de forma reproducible. La conexión se configura con `DB_CONNECTION` en el entorno; el proyecto incluye configuración para SQLite, PostgreSQL, MySQL y MariaDB.

Las entidades principales corresponden a los flujos de la plataforma:

- **Usuarios:** cuentas internas con rol, estado y verificación de correo. Un usuario puede ser autor de varios artículos.
- **Artículos:** contenido educativo y de marketing, con autor, slug y estado de publicación.
- **Contactos:** solicitudes recibidas desde los formularios públicos, con datos de seguimiento como estado, fecha de contacto y notas.
- **Suscripciones:** correos registrados con sus consentimientos de comunicaciones y la fecha del último envío.

Además, Laravel utiliza tablas de soporte para sesiones, restablecimiento de contraseñas, caché y trabajos en cola, según la configuración del entorno.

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

### Acceso

<p align="center">
  <img src="docs/screenshots/login.jpg" width="70%" alt="Formulario de inicio de sesión" />
</p>

### Panel administrativo

El panel reúne estadísticas, accesos a los módulos y análisis visual. La vista de suscripciones muestra el estado inicial sin registros.

<p align="center">
  <img src="docs/screenshots/admin-dashboard.jpg" width="70%" alt="Dashboard administrativo" />
</p>

<p align="center">
  <img src="docs/screenshots/admin-subscriptions.jpg" width="70%" alt="Gestión de suscripciones" />
</p>

Las capturas administrativas omiten listados de usuarios y contactos para no publicar información personal.
