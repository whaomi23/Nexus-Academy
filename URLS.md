# 📋 Guía de URLs - KIBI

## 🌐 URL Base
```
http://127.0.0.1:8000
```

---

## 🔓 Rutas Públicas (Sin Autenticación)

### Página Principal
- **Home** - `GET /`
  - URL: `http://127.0.0.1:8000/`
  - Descripción: Página principal de KIBI

### Sobre Nosotros
- **Sobre Nosotros** - `GET /sobre-nosotros`
  - URL: `http://127.0.0.1:8000/sobre-nosotros`

### Soluciones
- **KIBI** - `GET /soluciones/kibi`
  - URL: `http://127.0.0.1:8000/soluciones/kibi`
  
- **Track Safe** - `GET /soluciones/track-safe`
  - URL: `http://127.0.0.1:8000/soluciones/track-safe`

---

## 🎓 Rutas de KIBI (Sistema Educativo)

### Rutas Públicas de KIBI

#### Página Principal
- **Home KIBI** - `GET /nexus-academy`
  - URL: `http://127.0.0.1:8000/nexus-academy`
  - Descripción: Página principal del sistema KIBI

- **Nosotros** - `GET /nexus-academy/nosotros`
  - URL: `http://127.0.0.1:8000/nexus-academy/nosotros`
  - Descripción: Página sobre nosotros de KIBI

#### Autenticación
- **Login** - `GET /nexus-academy/login`
  - URL: `http://127.0.0.1:8000/nexus-academy/login`
  - Descripción: Formulario de inicio de sesión

- **Login (POST)** - `POST /nexus-academy/login`
  - URL: `http://127.0.0.1:8000/nexus-academy/login`
  - Descripción: Procesar inicio de sesión

- **Registro** - `GET /nexus-academy/register`
  - URL: `http://127.0.0.1:8000/nexus-academy/register`
  - Descripción: Formulario de registro

- **Registro (POST)** - `POST /nexus-academy/register`
  - URL: `http://127.0.0.1:8000/nexus-academy/register`
  - Descripción: Procesar registro

- **Olvidé mi Contraseña** - `GET /nexus-academy/forgot-password`
  - URL: `http://127.0.0.1:8000/nexus-academy/forgot-password`
  - Descripción: Solicitar recuperación de contraseña

- **Olvidé mi Contraseña (POST)** - `POST /nexus-academy/forgot-password`
  - URL: `http://127.0.0.1:8000/nexus-academy/forgot-password`
  - Descripción: Enviar enlace de recuperación

- **Restablecer Contraseña** - `GET /nexus-academy/reset-password/{token}`
  - URL: `http://127.0.0.1:8000/nexus-academy/reset-password/{token}`
  - Descripción: Formulario para restablecer contraseña

- **Restablecer Contraseña (POST)** - `POST /nexus-academy/reset-password`
  - URL: `http://127.0.0.1:8000/nexus-academy/reset-password`
  - Descripción: Procesar restablecimiento de contraseña

#### OAuth Google
- **Login con Google** - `GET /nexus-academy/auth/google`
  - URL: `http://127.0.0.1:8000/nexus-academy/auth/google`
  - Descripción: Redirige a Google OAuth

- **Callback Google** - `GET /nexus-academy/auth/google/callback`
  - URL: `http://127.0.0.1:8000/nexus-academy/auth/google/callback`
  - Descripción: Callback de Google OAuth

#### Contacto
- **Formulario de Contacto** - `GET /nexus-academy/contacto`
  - URL: `http://127.0.0.1:8000/nexus-academy/contacto`
  - Descripción: Formulario de contacto

- **Contacto (POST)** - `POST /nexus-academy/contacto`
  - URL: `http://127.0.0.1:8000/nexus-academy/contacto`
  - Descripción: Procesar formulario de contacto

- **Contacto Exitoso** - `GET /nexus-academy/contacto/exito`
  - URL: `http://127.0.0.1:8000/nexus-academy/contacto/exito`
  - Descripción: Página de éxito después de enviar contacto

- **Formulario de Contacto (Alternativo)** - `GET /nexus-academy/contacto-formulario`
  - URL: `http://127.0.0.1:8000/nexus-academy/contacto-formulario`
  - Descripción: Vista alternativa del formulario de contacto

---

## 🔐 Rutas Autenticadas (Requieren Login)

### Verificación de Email
- **Verificar Email** - `GET /nexus-academy/email/verify/{id}/{hash}`
  - URL: `http://127.0.0.1:8000/nexus-academy/email/verify/{id}/{hash}`
  - Requiere: Autenticación
  - Descripción: Verificar email del usuario

- **Email Verificación Requerida** - `GET /nexus-academy/email/verification-required`
  - URL: `http://127.0.0.1:8000/nexus-academy/email/verification-required`
  - Requiere: Autenticación
  - Descripción: Página que indica que se requiere verificación de email

- **Reenviar Email de Verificación** - `POST /nexus-academy/email/resend`
  - URL: `http://127.0.0.1:8000/nexus-academy/email/resend`
  - Requiere: Autenticación
  - Descripción: Reenviar email de verificación

### Logout
- **Cerrar Sesión** - `POST /nexus-academy/logout`
  - URL: `http://127.0.0.1:8000/nexus-academy/logout`
  - Requiere: Autenticación
  - Descripción: Cerrar sesión del usuario

---

## ✅ Rutas con Email Verificado (Requieren Verificación)

### Perfil de Usuario
- **Ver Perfil** - `GET /nexus-academy/profile`
  - URL: `http://127.0.0.1:8000/nexus-academy/profile`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver perfil del usuario

- **Editar Perfil** - `GET /nexus-academy/profile/edit`
  - URL: `http://127.0.0.1:8000/nexus-academy/profile/edit`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Editar perfil del usuario

### Dashboard
- **Dashboard** - `GET /nexus-academy/dashboard`
  - URL: `http://127.0.0.1:8000/nexus-academy/dashboard`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Panel principal del usuario

### Artículos
- **Catálogo de Artículos** - `GET /nexus-academy/articulos`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver catálogo de artículos

- **Ver Artículo** - `GET /nexus-academy/articulos/{slug}`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/{slug}`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver detalle de un artículo
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/articulos/mi-articulo`

### Solicitudes
- **Solicitar Rol Marketing** - `POST /nexus-academy/solicitar-marketing`
  - URL: `http://127.0.0.1:8000/nexus-academy/solicitar-marketing`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Solicitar acceso al rol de marketing

---

## 👥 Rutas para Marketing y Administradores

### Administración de Artículos
- **Administración de Artículos** - `GET /nexus-academy/articulos-admin`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos-admin`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Panel de administración de artículos

- **Crear Artículo (POST)** - `POST /nexus-academy/articulos`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Crear nuevo artículo

- **Editar Artículo** - `GET /nexus-academy/articulos/{articulo}/edit`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/{articulo}/edit`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario de edición de artículo
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/articulos/1/edit`

- **Actualizar Artículo** - `PUT /nexus-academy/articulos/{articulo}`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/{articulo}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar artículo existente

- **Eliminar Artículo** - `DELETE /nexus-academy/articulos/{articulo}`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/{articulo}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar artículo

- **Subir Imagen** - `POST /nexus-academy/articulos/upload-image`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/upload-image`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Subir imagen para artículo

- **Eliminar Imagen** - `POST /nexus-academy/articulos/delete-image`
  - URL: `http://127.0.0.1:8000/nexus-academy/articulos/delete-image`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar imagen de artículo

### Gestión de Contactos
- **Lista de Contactos** - `GET /nexus-academy/contactos-solicitudes`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todos los contactos y solicitudes

- **Ver Contacto** - `GET /nexus-academy/contactos-solicitudes/{contacto}`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver detalle de un contacto
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/1`

- **Actualizar Status** - `POST /nexus-academy/contactos-solicitudes/{contacto}/status`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/status`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar el status de un contacto

- **Marcar como Contactado** - `POST /nexus-academy/contactos-solicitudes/{contacto}/contacted`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/contacted`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Marcar contacto como contactado

- **Eliminar Contacto** - `DELETE /nexus-academy/contactos-solicitudes/{contacto}`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar contacto

- **Exportar Contactos (CSV)** - `GET /nexus-academy/contactos-solicitudes/export/csv`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/export/csv`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Exportar contactos a CSV

### Envío de Emails
- **Enviar Email** - `GET /nexus-academy/contactos-solicitudes/{contacto}/email`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/email`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario para enviar email a contacto
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/1/email`

- **Enviar Email (POST)** - `POST /nexus-academy/contactos-solicitudes/{contacto}/email`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/email`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Procesar envío de email

### Envío de WhatsApp
- **Enviar WhatsApp** - `GET /nexus-academy/contactos-solicitudes/{contacto}/whatsapp`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/whatsapp`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario para enviar WhatsApp a contacto
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/1/whatsapp`

- **Enviar WhatsApp (POST)** - `POST /nexus-academy/contactos-solicitudes/{contacto}/whatsapp`
  - URL: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes/{contacto}/whatsapp`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Procesar envío de WhatsApp

### Gestión de Usuarios
- **Lista de Usuarios** - `GET /nexus-academy/usuarios`
  - URL: `http://127.0.0.1:8000/nexus-academy/usuarios`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todos los usuarios

- **Ver Usuario** - `GET /nexus-academy/usuarios/{usuario}`
  - URL: `http://127.0.0.1:8000/nexus-academy/usuarios/{usuario}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver detalle de un usuario
  - Ejemplo: `http://127.0.0.1:8000/nexus-academy/usuarios/1`

- **Solicitud Marketing de Usuario** - `GET /nexus-academy/usuarios/{usuario}/solicitud-marketing`
  - URL: `http://127.0.0.1:8000/nexus-academy/usuarios/{usuario}/solicitud-marketing`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver solicitud de marketing de un usuario

- **Actualizar Rol** - `POST /nexus-academy/usuarios/{usuario}/actualizar-rol`
  - URL: `http://127.0.0.1:8000/nexus-academy/usuarios/{usuario}/actualizar-rol`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar rol de usuario

- **Cambiar Estado** - `POST /nexus-academy/usuarios/{usuario}/toggle-estado`
  - URL: `http://127.0.0.1:8000/nexus-academy/usuarios/{usuario}/toggle-estado`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Activar/desactivar usuario

### Solicitudes de Marketing
- **Solicitudes de Marketing** - `GET /nexus-academy/solicitudes-marketing`
  - URL: `http://127.0.0.1:8000/nexus-academy/solicitudes-marketing`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todas las solicitudes de rol marketing

- **Aprobar Solicitud** - `POST /nexus-academy/solicitudes-marketing/{usuario}/aprobar`
  - URL: `http://127.0.0.1:8000/nexus-academy/solicitudes-marketing/{usuario}/aprobar`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Aprobar solicitud de marketing

- **Rechazar Solicitud** - `POST /nexus-academy/solicitudes-marketing/{usuario}/rechazar`
  - URL: `http://127.0.0.1:8000/nexus-academy/solicitudes-marketing/{usuario}/rechazar`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Rechazar solicitud de marketing

---

## 🔧 Rutas de Prueba (Solo para Desarrollo)

- **Error 404** - `GET /error/404`
  - URL: `http://127.0.0.1:8000/error/404`
  - Descripción: Página de error 404

- **Error 500** - `GET /error/500`
  - URL: `http://127.0.0.1:8000/error/500`
  - Descripción: Página de error 500

- **Error 403** - `GET /error/403`
  - URL: `http://127.0.0.1:8000/error/403`
  - Descripción: Página de error 403 (Forbidden)

- **Error 419** - `GET /error/419`
  - URL: `http://127.0.0.1:8000/error/419`
  - Descripción: Página de error 419 (CSRF Token Mismatch)

---

## 📝 Notas Importantes

### Requisitos de Autenticación:
- **Público**: No requiere autenticación
- **Auth**: Requiere estar autenticado
- **Verified**: Requiere email verificado
- **Marketing/Admin**: Requiere rol de marketing o administrador
- **Admin**: Requiere rol de administrador

### Roles Disponibles:
- `usuario`: Usuario normal
- `marketing`: Usuario de marketing
- `administrador`: Administrador del sistema

### Parámetros en URLs:
- `{contacto}`: ID del contacto
- `{usuario}`: ID del usuario
- `{articulo}`: ID del artículo
- `{slug}`: Slug del artículo
- `{token}`: Token de restablecimiento de contraseña
- `{id}` y `{hash}`: Para verificación de email

---

## 🚀 URLs Más Utilizadas

### Para Usuarios Nuevos:
1. **Registro**: `http://127.0.0.1:8000/nexus-academy/register`
2. **Login**: `http://127.0.0.1:8000/nexus-academy/login`
3. **Dashboard**: `http://127.0.0.1:8000/nexus-academy/dashboard`

### Para Marketing/Admin:
1. **Gestión de Contactos**: `http://127.0.0.1:8000/nexus-academy/contactos-solicitudes`
2. **Administración de Artículos**: `http://127.0.0.1:8000/nexus-academy/articulos-admin`
3. **Gestión de Usuarios**: `http://127.0.0.1:8000/nexus-academy/usuarios`
4. **Solicitudes de Marketing**: `http://127.0.0.1:8000/nexus-academy/solicitudes-marketing`

---

**Última actualización**: 2025-11-04

