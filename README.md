# Cempasúchil — sitio vitrina

Sitio web y panel de administración de **Cempasúchil**, una experiencia
interactiva inspirada en la leyenda mexicana de la flor de cempasúchil y en las
tradiciones del Día de Muertos.

El proyecto se desarrolló en octubre de 2023 como trabajo estudiantil
independiente, **de la mano de la Escuela de Artes Plásticas y Audiovisuales
(ARPA) de la BUAP**, que facilitó el acompañamiento académico y la sede de
exhibición. Este repositorio no es una publicación oficial de la institución ni
cuenta con su aval: es el archivo técnico del sitio, publicado como portafolio
por la persona que lo programó.

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![MySQL](https://img.shields.io/badge/MariaDB-10.4%2B-c0765a)
![Licencia](https://img.shields.io/badge/C%C3%B3digo-MIT-green)

---

## Aviso sobre datos y contenido

Este repositorio se publica de forma deliberadamente conservadora:

- **No contiene datos personales.** Los registros del equipo describen
  únicamente áreas de trabajo (audio, ilustración, guion, programación…). No se
  incluyen nombres, correos, fotografías ni perfiles de redes sociales de las
  personas que participaron.
- **No contiene credenciales.** El volcado SQL se entrega con la tabla de
  usuarios vacía; la primera cuenta se crea desde la línea de comandos.
- **No incluye los recursos creativos completos.** El arte, la música y los
  textos narrativos del juego pertenecen a sus autoras y autores. En el repo
  solo quedan los materiales necesarios para que el sitio se vea funcional.

Si formaste parte del proyecto y quieres que se retire o se ajuste algún
material, abre un issue y se atiende.

---

## Qué incluye

**Sitio público (`index.php`)**

- Portada con trailer y código QR hacia el juego
- Compatibilidad por plataforma
- Sección de historia y contexto de la leyenda
- Fichas de personajes
- Áreas del equipo
- Registro del evento de exhibición

**Panel de administración (`admin/`)**

CRUD sobre las seis secciones de contenido — configuraciones, servicios,
portafolio, entradas, equipo y usuarios — con autenticación por sesión.

---

## Tecnologías

| Capa | Herramientas |
|------|--------------|
| Frontend | HTML5, CSS3, JavaScript (sin frameworks), Bootstrap 5.3, Font Awesome 6 |
| Backend | PHP 8.2, PDO con sentencias preparadas |
| Base de datos | MariaDB 10.4 / MySQL 5.7+ |
| Extras | DataTables, SweetAlert2, jQuery (solo en el panel) |

La plantilla base del frontend es
[Start Bootstrap Agency](https://startbootstrap.com/theme/agency) (MIT).

---

## Instalación local

Requisitos: PHP 8.0 o superior, MariaDB/MySQL y Apache (XAMPP, WAMP, LAMP o
equivalente).

**1. Clonar el repositorio**

```bash
git clone https://github.com/<tu-usuario>/cempasuchil-website.git
cd cempasuchil-website
```

**2. Crear la base de datos**

```bash
mysql -u <usuario> -p -e "CREATE DATABASE website CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u <usuario> -p website < website.sql
```

**3. Configurar la conexión**

```bash
cp admin/bd.php.example admin/bd.php
cp .env.example .env
```

`admin/bd.php` lee las credenciales de variables de entorno (`DB_HOST`,
`DB_NAME`, `DB_USER`, `DB_PASS`). El archivo real está en `.gitignore` y nunca
debe subirse. Usa un usuario de base de datos con permisos mínimos, no `root`.

**4. Crear el primer administrador**

```bash
php admin/crear-admin.php <usuario> <correo>
```

El script pide la contraseña de forma interactiva (mínimo 12 caracteres) y la
guarda hasheada con bcrypt. El repositorio no publica ninguna credencial.

**Nota sobre los videos**

El trailer y el video de cierre (`assets/img/video/`) no se incluyen en el
repositorio por su tamaño; están excluidos en `.gitignore`. El sitio funciona
sin ellos: el reproductor simplemente aparece vacío.

**5. Abrir el sitio**

- Público: `http://localhost/cempasuchil-website/`
- Panel: `http://localhost/cempasuchil-website/admin/login.php`

---

## Estructura

```
cempasuchil-website/
├── index.php                  # Sitio público
├── website.sql                # Esquema + contenido de ejemplo (sin datos personales)
├── admin/
│   ├── bd.php.example         # Plantilla de conexión (bd.php está gitignoreado)
│   ├── crear-admin.php        # Alta del primer usuario (solo CLI)
│   ├── security.php           # CSRF, escapes, validación de subidas, sesión
│   ├── login.php · cerrar.php # Autenticación
│   ├── templates/             # Header y footer del panel
│   └── secciones/             # CRUD por sección
├── assets/img/                # Imágenes del sitio
├── css/ · js/                 # Estilos y scripts
├── .htaccess                  # Cabeceras, HTTPS y bloqueo de archivos sensibles
├── SECURITY.md                # Estado de seguridad
└── CHANGELOG.md               # Historial de versiones
```

---

## Esquema de la base de datos

| Tabla | Contenido |
|-------|-----------|
| `tbl_configuraciones` | Textos configurables del sitio |
| `tbl_servicios` | Plataformas compatibles |
| `tbl_portafolio` | Secciones de historia y contexto |
| `tbl_entradas` | Fichas de personajes |
| `tbl_equipo` | Áreas de trabajo del proyecto |
| `tbl_usuarios` | Cuentas del panel (se entrega vacía) |

Las seis tablas son independientes; no hay claves foráneas entre ellas.

---

## Seguridad

El código original de 2023 fue revisado y endurecido antes de publicarse:
contraseñas con bcrypt, tokens CSRF en todos los formularios, escape de salidas,
sentencias preparadas, validación real de subidas por MIME, sesiones con
cookies endurecidas, límite de intentos de acceso y credenciales fuera del
repositorio.

Ver [`SECURITY.md`](./SECURITY.md) para el detalle y para lo que aún falta antes
de considerar un despliegue en producción.

---

## Licencia

El **código** se publica bajo licencia MIT (ver [`LICENSE`](./LICENSE)).

El **contenido creativo** del proyecto — arte, diseño de personajes, música,
guion y textos narrativos — pertenece a sus respectivas autoras y autores y
**no** está cubierto por la licencia MIT. No lo reutilices ni lo redistribuyas
sin su permiso.

---

## Contacto

Para dudas sobre el código o solicitudes de retiro de material, abre un
[issue](../../issues) en este repositorio.
