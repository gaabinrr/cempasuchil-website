# Changelog

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/)
y versionado según [SemVer](https://semver.org/lang/es/).

## [3.0.0] — 2026-08-21

Republicación del repositorio con criterios de privacidad y atribución
revisados. El historial de git anterior se descartó por completo: esta versión
parte de un commit inicial limpio.

### Privacidad

- **Equipo anonimizado.** `tbl_equipo` pasa de nombres completos y perfiles de
  Instagram/X a áreas de trabajo (audio, ilustración, guion, programación…).
  Se eliminaron todos los enlaces a redes sociales personales.
- **Imágenes del equipo retiradas.** Los avatares e ilustraciones personales
  salieron del repositorio y se sustituyeron por un marcador genérico
  (`team-placeholder.svg`). Los nombres de archivo ya no contienen nombres
  propios.
- **Metadatos EXIF eliminados** de todas las imágenes que permanecen.
- **Créditos institucionales retirados.** Se eliminaron los nombres y cargos de
  las siete personas de la universidad que aparecían en el pie del sitio y en
  la documentación.
- **Escudos institucionales retirados.** La tira de logotipos (escudo de la
  BUAP, ARPA y FCCU) que se usaba como logo del pie, imagen de Open Graph,
  icono de iOS y póster de los videos se sustituyó por el logotipo del propio
  proyecto.
- **Atribución reformulada.** El proyecto se presenta como trabajo estudiantil
  independiente desarrollado de la mano de la Escuela de Artes Plásticas y
  Audiovisuales (ARPA) de la BUAP, con una nota explícita de que el sitio no es
  una publicación oficial de la institución.

### Seguridad

- **Sin credenciales en el repositorio.** `tbl_usuarios` se entrega vacía; se
  retiró el usuario `admin` de ejemplo y su contraseña documentada.
- **Nuevo `admin/crear-admin.php`**, script CLI para crear la primera cuenta
  con contraseña hasheada (mínimo 12 caracteres), sin exponerla en el shell.
- **Eliminado el respaldo de contraseñas en texto plano** del login.
- **Límite de intentos de acceso**: bloqueo de 15 minutos tras 5 fallos, y
  mensaje de error genérico que no revela si el usuario existe.
- **`.htaccess`**: se eliminó el bloque que permitía descargar `website.sql`
  desde el navegador, se añadió redirección forzada a HTTPS y HSTS, y se
  bloqueó también `crear-admin.php`.

### Documentación

- README reescrito: aviso de datos, instalación real, estructura y licencia.
- `SECURITY.md` reescrito como estado de seguridad y lista de pendientes.
- Se eliminaron `DIAGNOSTIC_REPORT.md`, `DOCUMENTATION_INDEX.md`,
  `QUICK_START.md` y `ROUTING_FIX.md`: describían el código inseguro original
  paso a paso y presentaban las vulnerabilidades como algo "intencional".

### Eliminado

- Imágenes sin usar heredadas de la plantilla (fotos de archivo, logotipos de
  marcas ajenas al proyecto).
- Fotografía de la sede con identidad institucional visible, sustituida por una
  imagen neutra del centro histórico de Puebla.

## [2.0.0] — 2026-04-19

Refactorización del proyecto original para publicarlo en GitHub.

- Contraseñas hasheadas con bcrypt; `password_verify` en el login.
- Protección CSRF en todos los formularios del panel.
- Escape sistemático de salidas HTML y JS (`e()`, `jsEscape()`).
- Sesiones endurecidas y `session_regenerate_id(true)` tras el login.
- Consultas parametrizadas en todo el panel.
- Validación de subidas por MIME real, allowlist de extensiones y tamaño máximo.
- Credenciales de base de datos fuera del repositorio.
- Cabeceras de seguridad y bloqueo de archivos sensibles vía `.htaccess`.
- Bootstrap actualizado a 5.3.3; correcciones de HTML inválido y estilos en
  línea en `index.php`.

## [1.0.0] — 2023-10-27

Versión original del sitio vitrina y el panel CRUD, sobre la plantilla Start
Bootstrap Agency.
