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
- **Home KIBI** - `GET /kibi`
  - URL: `http://127.0.0.1:8000/kibi`
  - Descripción: Página principal del sistema KIBI

- **Nosotros** - `GET /kibi/nosotros`
  - URL: `http://127.0.0.1:8000/kibi/nosotros`
  - Descripción: Página sobre nosotros de KIBI

#### Autenticación
- **Login** - `GET /kibi/login`
  - URL: `http://127.0.0.1:8000/kibi/login`
  - Descripción: Formulario de inicio de sesión

- **Login (POST)** - `POST /kibi/login`
  - URL: `http://127.0.0.1:8000/kibi/login`
  - Descripción: Procesar inicio de sesión

- **Registro** - `GET /kibi/register`
  - URL: `http://127.0.0.1:8000/kibi/register`
  - Descripción: Formulario de registro

- **Registro (POST)** - `POST /kibi/register`
  - URL: `http://127.0.0.1:8000/kibi/register`
  - Descripción: Procesar registro

- **Olvidé mi Contraseña** - `GET /kibi/forgot-password`
  - URL: `http://127.0.0.1:8000/kibi/forgot-password`
  - Descripción: Solicitar recuperación de contraseña

- **Olvidé mi Contraseña (POST)** - `POST /kibi/forgot-password`
  - URL: `http://127.0.0.1:8000/kibi/forgot-password`
  - Descripción: Enviar enlace de recuperación

- **Restablecer Contraseña** - `GET /kibi/reset-password/{token}`
  - URL: `http://127.0.0.1:8000/kibi/reset-password/{token}`
  - Descripción: Formulario para restablecer contraseña

- **Restablecer Contraseña (POST)** - `POST /kibi/reset-password`
  - URL: `http://127.0.0.1:8000/kibi/reset-password`
  - Descripción: Procesar restablecimiento de contraseña

#### OAuth Google
- **Login con Google** - `GET /kibi/auth/google`
  - URL: `http://127.0.0.1:8000/kibi/auth/google`
  - Descripción: Redirige a Google OAuth

- **Callback Google** - `GET /kibi/auth/google/callback`
  - URL: `http://127.0.0.1:8000/kibi/auth/google/callback`
  - Descripción: Callback de Google OAuth

#### Contacto
- **Formulario de Contacto** - `GET /kibi/contacto`
  - URL: `http://127.0.0.1:8000/kibi/contacto`
  - Descripción: Formulario de contacto

- **Contacto (POST)** - `POST /kibi/contacto`
  - URL: `http://127.0.0.1:8000/kibi/contacto`
  - Descripción: Procesar formulario de contacto

- **Contacto Exitoso** - `GET /kibi/contacto/exito`
  - URL: `http://127.0.0.1:8000/kibi/contacto/exito`
  - Descripción: Página de éxito después de enviar contacto

- **Formulario de Contacto (Alternativo)** - `GET /kibi/contacto-formulario`
  - URL: `http://127.0.0.1:8000/kibi/contacto-formulario`
  - Descripción: Vista alternativa del formulario de contacto

---

## 🔐 Rutas Autenticadas (Requieren Login)

### Verificación de Email
- **Verificar Email** - `GET /kibi/email/verify/{id}/{hash}`
  - URL: `http://127.0.0.1:8000/kibi/email/verify/{id}/{hash}`
  - Requiere: Autenticación
  - Descripción: Verificar email del usuario

- **Email Verificación Requerida** - `GET /kibi/email/verification-required`
  - URL: `http://127.0.0.1:8000/kibi/email/verification-required`
  - Requiere: Autenticación
  - Descripción: Página que indica que se requiere verificación de email

- **Reenviar Email de Verificación** - `POST /kibi/email/resend`
  - URL: `http://127.0.0.1:8000/kibi/email/resend`
  - Requiere: Autenticación
  - Descripción: Reenviar email de verificación

### Logout
- **Cerrar Sesión** - `POST /kibi/logout`
  - URL: `http://127.0.0.1:8000/kibi/logout`
  - Requiere: Autenticación
  - Descripción: Cerrar sesión del usuario

---

## ✅ Rutas con Email Verificado (Requieren Verificación)

### Perfil de Usuario
- **Ver Perfil** - `GET /kibi/profile`
  - URL: `http://127.0.0.1:8000/kibi/profile`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver perfil del usuario

- **Editar Perfil** - `GET /kibi/profile/edit`
  - URL: `http://127.0.0.1:8000/kibi/profile/edit`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Editar perfil del usuario

### Dashboard
- **Dashboard** - `GET /kibi/dashboard`
  - URL: `http://127.0.0.1:8000/kibi/dashboard`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Panel principal del usuario

### Artículos
- **Catálogo de Artículos** - `GET /kibi/articulos`
  - URL: `http://127.0.0.1:8000/kibi/articulos`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver catálogo de artículos

- **Ver Artículo** - `GET /kibi/articulos/{slug}`
  - URL: `http://127.0.0.1:8000/kibi/articulos/{slug}`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Ver detalle de un artículo
  - Ejemplo: `http://127.0.0.1:8000/kibi/articulos/mi-articulo`

### Solicitudes
- **Solicitar Rol Marketing** - `POST /kibi/solicitar-marketing`
  - URL: `http://127.0.0.1:8000/kibi/solicitar-marketing`
  - Requiere: Autenticación + Email Verificado
  - Descripción: Solicitar acceso al rol de marketing

---

## 👥 Rutas para Marketing y Administradores

### Administración de Artículos
- **Administración de Artículos** - `GET /kibi/articulos-admin`
  - URL: `http://127.0.0.1:8000/kibi/articulos-admin`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Panel de administración de artículos

- **Crear Artículo (POST)** - `POST /kibi/articulos`
  - URL: `http://127.0.0.1:8000/kibi/articulos`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Crear nuevo artículo

- **Editar Artículo** - `GET /kibi/articulos/{articulo}/edit`
  - URL: `http://127.0.0.1:8000/kibi/articulos/{articulo}/edit`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario de edición de artículo
  - Ejemplo: `http://127.0.0.1:8000/kibi/articulos/1/edit`

- **Actualizar Artículo** - `PUT /kibi/articulos/{articulo}`
  - URL: `http://127.0.0.1:8000/kibi/articulos/{articulo}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar artículo existente

- **Eliminar Artículo** - `DELETE /kibi/articulos/{articulo}`
  - URL: `http://127.0.0.1:8000/kibi/articulos/{articulo}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar artículo

- **Subir Imagen** - `POST /kibi/articulos/upload-image`
  - URL: `http://127.0.0.1:8000/kibi/articulos/upload-image`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Subir imagen para artículo

- **Eliminar Imagen** - `POST /kibi/articulos/delete-image`
  - URL: `http://127.0.0.1:8000/kibi/articulos/delete-image`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar imagen de artículo

### Gestión de Contactos
- **Lista de Contactos** - `GET /kibi/contactos-solicitudes`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todos los contactos y solicitudes

- **Ver Contacto** - `GET /kibi/contactos-solicitudes/{contacto}`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver detalle de un contacto
  - Ejemplo: `http://127.0.0.1:8000/kibi/contactos-solicitudes/1`

- **Actualizar Status** - `POST /kibi/contactos-solicitudes/{contacto}/status`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/status`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar el status de un contacto

- **Marcar como Contactado** - `POST /kibi/contactos-solicitudes/{contacto}/contacted`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/contacted`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Marcar contacto como contactado

- **Eliminar Contacto** - `DELETE /kibi/contactos-solicitudes/{contacto}`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Eliminar contacto

- **Exportar Contactos (CSV)** - `GET /kibi/contactos-solicitudes/export/csv`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/export/csv`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Exportar contactos a CSV

### Envío de Emails
- **Enviar Email** - `GET /kibi/contactos-solicitudes/{contacto}/email`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/email`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario para enviar email a contacto
  - Ejemplo: `http://127.0.0.1:8000/kibi/contactos-solicitudes/1/email`

- **Enviar Email (POST)** - `POST /kibi/contactos-solicitudes/{contacto}/email`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/email`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Procesar envío de email

### Envío de WhatsApp
- **Enviar WhatsApp** - `GET /kibi/contactos-solicitudes/{contacto}/whatsapp`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/whatsapp`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Formulario para enviar WhatsApp a contacto
  - Ejemplo: `http://127.0.0.1:8000/kibi/contactos-solicitudes/1/whatsapp`

- **Enviar WhatsApp (POST)** - `POST /kibi/contactos-solicitudes/{contacto}/whatsapp`
  - URL: `http://127.0.0.1:8000/kibi/contactos-solicitudes/{contacto}/whatsapp`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Procesar envío de WhatsApp

### Gestión de Usuarios
- **Lista de Usuarios** - `GET /kibi/usuarios`
  - URL: `http://127.0.0.1:8000/kibi/usuarios`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todos los usuarios

- **Ver Usuario** - `GET /kibi/usuarios/{usuario}`
  - URL: `http://127.0.0.1:8000/kibi/usuarios/{usuario}`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver detalle de un usuario
  - Ejemplo: `http://127.0.0.1:8000/kibi/usuarios/1`

- **Solicitud Marketing de Usuario** - `GET /kibi/usuarios/{usuario}/solicitud-marketing`
  - URL: `http://127.0.0.1:8000/kibi/usuarios/{usuario}/solicitud-marketing`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver solicitud de marketing de un usuario

- **Actualizar Rol** - `POST /kibi/usuarios/{usuario}/actualizar-rol`
  - URL: `http://127.0.0.1:8000/kibi/usuarios/{usuario}/actualizar-rol`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Actualizar rol de usuario

- **Cambiar Estado** - `POST /kibi/usuarios/{usuario}/toggle-estado`
  - URL: `http://127.0.0.1:8000/kibi/usuarios/{usuario}/toggle-estado`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Activar/desactivar usuario

### Solicitudes de Marketing
- **Solicitudes de Marketing** - `GET /kibi/solicitudes-marketing`
  - URL: `http://127.0.0.1:8000/kibi/solicitudes-marketing`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Ver todas las solicitudes de rol marketing

- **Aprobar Solicitud** - `POST /kibi/solicitudes-marketing/{usuario}/aprobar`
  - URL: `http://127.0.0.1:8000/kibi/solicitudes-marketing/{usuario}/aprobar`
  - Requiere: Autenticación + Email Verificado + Rol Marketing/Admin
  - Descripción: Aprobar solicitud de marketing

- **Rechazar Solicitud** - `POST /kibi/solicitudes-marketing/{usuario}/rechazar`
  - URL: `http://127.0.0.1:8000/kibi/solicitudes-marketing/{usuario}/rechazar`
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
1. **Registro**: `http://127.0.0.1:8000/kibi/register`
2. **Login**: `http://127.0.0.1:8000/kibi/login`
3. **Dashboard**: `http://127.0.0.1:8000/kibi/dashboard`

### Para Marketing/Admin:
1. **Gestión de Contactos**: `http://127.0.0.1:8000/kibi/contactos-solicitudes`
2. **Administración de Artículos**: `http://127.0.0.1:8000/kibi/articulos-admin`
3. **Gestión de Usuarios**: `http://127.0.0.1:8000/kibi/usuarios`
4. **Solicitudes de Marketing**: `http://127.0.0.1:8000/kibi/solicitudes-marketing`

---

**Última actualización**: 2025-11-04

