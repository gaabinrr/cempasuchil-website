<?php
/**
 * Admin template header.
 * Loads shared security helpers (which also boot a hardened session)
 * and enforces authentication for every admin page.
 */
require_once __DIR__ . '/../security.php';

// Get the admin base URL (works correctly from any nesting level)
$url_base = admin_url_base();

if (!isset($_SESSION['usuario'])) {
    header('Location: ' . $url_base . 'login.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <title>Administrador del sitio web</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!-- Bootstrap CSS v5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <header>
    <nav class="navbar navbar-expand navbar-light bg-light">
        <div class="nav navbar-nav">
            <a class="nav-item nav-link active" href="<?php echo e($url_base); ?>" aria-current="page">Administrador</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/servicios/">Servicios</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/portafolio/">Portafolio</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/entradas/">Entradas</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/equipo/">Equipo</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/configuraciones/">Configuraciones</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>secciones/usuarios/">Usuarios</a>
            <a class="nav-item nav-link" href="<?php echo e($url_base); ?>cerrar.php">Cerrar sesión</a>
        </div>
    </nav>
  </header>
  <main class="container">
    <br>
    <?php if (isset($_GET['mensaje'])): ?>
    <script>
      Swal.fire({ icon: "success", title: <?php echo jsEscape($_GET['mensaje']); ?> });
    </script>
    <?php endif; ?>
