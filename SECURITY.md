# Política de seguridad

Este repositorio es el archivo técnico de un proyecto estudiantil de 2023,
publicado como portafolio. **No está pensado para producción tal cual.**

## Manejo de datos personales

El repositorio se publica sin datos personales:

- La tabla `tbl_equipo` describe áreas de trabajo, no personas. No hay nombres,
  correos, fotografías ni enlaces a perfiles de redes sociales.
- Los archivos de imagen no llevan nombres propios y se les retiraron los
  metadatos EXIF.
- La tabla `tbl_usuarios` se entrega vacía. No se publica ninguna credencial,
  ni siquiera de ejemplo.
- No se acreditan cargos ni personas de la institución donde se exhibió el
  proyecto.

Si detectas información personal que se haya escapado, o formaste parte del
proyecto y quieres que se retire algún material, abre un issue y se atiende.

## Endurecimiento aplicado

| Área | Medida |
|------|--------|
| Credenciales | `admin/bd.php` gitignoreado; lectura vía variables de entorno; plantilla `bd.php.example` |
| Contraseñas | `password_hash(PASSWORD_DEFAULT)` (bcrypt) y `password_verify`; rehash automático; sin respaldo en texto plano |
| Alta inicial | `admin/crear-admin.php`, solo CLI, mínimo 12 caracteres, sin credenciales en el repo |
| Inyección SQL | Sentencias preparadas con parámetros nombrados y `PDO::PARAM_INT` en los IDs |
| XSS | Helpers `e()` y `jsEscape()` en toda salida dinámica |
| CSRF | Token de sesión en cada formulario POST, validado con `hash_equals` |
| Sesiones | Cookies `HttpOnly`, `SameSite=Strict`, `Secure` bajo HTTPS; `session_regenerate_id` tras el login |
| Subidas | Validación de MIME real con `finfo`, allowlist de extensiones, tamaño máximo, nombre normalizado |
| Ejecución en uploads | `.htaccess` bloquea scripts en los directorios de imágenes |
| Fuerza bruta | Bloqueo de 15 minutos tras 5 intentos fallidos; mensaje de error genérico |
| Cabeceras | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS bajo HTTPS |
| Archivos sensibles | `.htaccess` deniega `.env`, `.git`, `bd.php`, `crear-admin.php`, `*.sql` y `*.md` |
| HTTPS | Redirección forzada en `.htaccess` fuera de entornos locales |

## Pendiente antes de un despliegue real

1. **Sin registro de auditoría.** Las altas, ediciones y borrados del panel no
   se registran.
2. **Límite de intentos por sesión.** El bloqueo vive en la sesión PHP; un
   atacante con cookies nuevas lo evade. Para producción hace falta un contador
   por IP o por usuario, persistido.
3. **Sin Content-Security-Policy.** El sitio carga Bootstrap y Font Awesome
   desde CDN; definir una CSP requiere fijar esos orígenes.
4. **Sin política de rotación de contraseñas ni segundo factor.**
5. **CSS sin minificar** (~250 KB). Es un asunto de rendimiento, no de
   seguridad.
6. **Dependencias vía CDN.** Conviene fijar versiones e integridad (ya se usa
   `integrity` en Bootstrap) o alojarlas localmente.

## Reportar un problema

Abre un issue en este repositorio. Al ser un proyecto archivado, no hay
compromiso de tiempos de respuesta, pero los reportes sobre datos personales se
atienden con prioridad.
