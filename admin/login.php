<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/bd.php';

$mensaje = '';

// Límite de intentos por sesión: tras 5 fallos se bloquea 15 minutos.
const LOGIN_MAX_INTENTOS = 5;
const LOGIN_BLOQUEO_SEGUNDOS = 900;

$bloqueadoHasta = $_SESSION['login_bloqueado_hasta'] ?? 0;
$bloqueado = $bloqueadoHasta > time();

if ($bloqueado) {
    $restan = (int) ceil(($bloqueadoHasta - time()) / 60);
    $mensaje = "Demasiados intentos fallidos. Intenta de nuevo en {$restan} minuto(s).";
}

if (!$bloqueado && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $usuario  = clean_string($_POST['usuario']  ?? '', 100);
    $password = (string) ($_POST['password'] ?? '');

    if ($usuario === '' || $password === '') {
        $mensaje = 'Debes ingresar usuario y contraseña.';
    } else {
        $sentencia = $conexion->prepare(
            'SELECT ID, usuario, password FROM `tbl_usuarios` WHERE usuario = :usuario LIMIT 1'
        );
        $sentencia->bindParam(':usuario', $usuario);
        $sentencia->execute();
        $registro = $sentencia->fetch(PDO::FETCH_ASSOC);

        $authenticated = false;
        if ($registro) {
            $stored = (string) $registro['password'];
            // Preferred path: bcrypt / argon2 hashes created with password_hash().
            if (password_verify($password, $stored)) {
                $authenticated = true;
                // Upgrade hash if the default algorithm has improved.
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = $conexion->prepare('UPDATE tbl_usuarios SET password = :p WHERE ID = :id');
                    $upd->execute([':p' => $newHash, ':id' => $registro['ID']]);
                }
            }
            // No existe respaldo en texto plano: todas las contraseñas se
            // guardan hasheadas (ver admin/crear-admin.php).
        }

        if ($authenticated) {
            // Prevent session fixation.
            unset($_SESSION['login_intentos'], $_SESSION['login_bloqueado_hasta']);
            session_regenerate_id(true);
            $_SESSION['usuario']   = $registro['usuario'];
            $_SESSION['usuario_id'] = $registro['ID'];
            $_SESSION['logueado']  = true;
            header('Location: index.php');
            exit;
        }

        $_SESSION['login_intentos'] = ($_SESSION['login_intentos'] ?? 0) + 1;
        if ($_SESSION['login_intentos'] >= LOGIN_MAX_INTENTOS) {
            $_SESSION['login_bloqueado_hasta'] = time() + LOGIN_BLOQUEO_SEGUNDOS;
            $_SESSION['login_intentos'] = 0;
        }

        // Mensaje genérico: no revela si el usuario existe.
        $mensaje = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Iniciar sesión · Administrador</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <main>
    <div class="container">
      <div class="row">
        <div class="col-4"></div>
        <div class="col-md-4 col-12 mt-5">
          <?php if ($mensaje !== ''): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <strong><?php echo e($mensaje); ?></strong>
          </div>
          <?php endif; ?>
          <div class="card">
            <div class="card-header">Login</div>
            <div class="card-body">
              <form action="" method="post" autocomplete="off">
                <?php echo csrf_input(); ?>
                <div class="mb-3">
                  <label for="usuario" class="form-label">Usuario</label>
                  <input type="text" class="form-control" name="usuario" id="usuario"
                    required maxlength="100" autocomplete="username">
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Contraseña</label>
                  <input type="password" class="form-control" name="password" id="password"
                    required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-primary">Entrar</button>
              </form>
            </div>
            <div class="card-footer text-muted"></div>
          </div>
        </div>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
