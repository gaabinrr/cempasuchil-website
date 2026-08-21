<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$usuario = $correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $usuario  = clean_string($_POST['usuario']  ?? '', 100);
    $password = (string) ($_POST['password']   ?? '');
    $correo   = clean_string($_POST['correo']   ?? '', 255);

    if ($usuario === '') {
        $errores[] = 'El nombre de usuario es obligatorio.';
    }
    if (strlen($password) < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo no es válido.';
    }

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sentencia = $conexion->prepare(
            'INSERT INTO `tbl_usuarios` (`ID`, `usuario`, `password`, `correo`) VALUES (NULL, :u, :p, :c);'
        );
        $sentencia->execute([':u' => $usuario, ':p' => $hash, ':c' => $correo]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Usuarios</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" autocomplete="off">
            <?php echo csrf_input(); ?>
            <div class="mb-3">
              <label for="usuario" class="form-label">Nombre de Usuario:</label>
              <input type="text" class="form-control" name="usuario" id="usuario"
                     maxlength="100" required value="<?php echo e($usuario); ?>">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Contraseña (mín. 8 caracteres):</label>
              <input type="password" class="form-control" name="password" id="password"
                     minlength="8" required autocomplete="new-password">
            </div>
            <div class="mb-3">
              <label for="correo" class="form-label">Correo:</label>
              <input type="email" class="form-control" name="correo" id="correo"
                     maxlength="255" value="<?php echo e($correo); ?>">
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
