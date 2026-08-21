<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$usuario = $correo = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    $s = $conexion->prepare('SELECT usuario, correo FROM tbl_usuarios WHERE id = :id');
    $s->bindParam(':id', $txtID, PDO::PARAM_INT);
    $s->execute();
    if ($r = $s->fetch(PDO::FETCH_ASSOC)) {
        $usuario = $r['usuario'];
        $correo  = $r['correo'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $usuario  = clean_string($_POST['usuario'] ?? '', 100);
    $password = (string) ($_POST['password']   ?? '');
    $correo   = clean_string($_POST['correo']  ?? '', 255);

    if ($usuario === '') {
        $errores[] = 'El nombre de usuario es obligatorio.';
    }
    if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo no es válido.';
    }
    if ($password !== '' && strlen($password) < 8) {
        $errores[] = 'La nueva contraseña debe tener al menos 8 caracteres.';
    }
    if ($txtID <= 0) {
        $errores[] = 'ID inválido.';
    }

    if (empty($errores)) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sentencia = $conexion->prepare(
                'UPDATE tbl_usuarios SET usuario = :u, password = :p, correo = :c WHERE id = :id'
            );
            $sentencia->execute([':u' => $usuario, ':p' => $hash, ':c' => $correo, ':id' => $txtID]);
        } else {
            $sentencia = $conexion->prepare(
                'UPDATE tbl_usuarios SET usuario = :u, correo = :c WHERE id = :id'
            );
            $sentencia->execute([':u' => $usuario, ':c' => $correo, ':id' => $txtID]);
        }
        header('Location: index.php?mensaje=' . urlencode('Registro modificado con éxito.'));
        exit;
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Editar usuario</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" autocomplete="off">
            <?php echo csrf_input(); ?>
            <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
            <div class="mb-3">
              <label for="usuario" class="form-label">Nombre de Usuario:</label>
              <input value="<?php echo e($usuario); ?>" type="text" class="form-control"
                     name="usuario" id="usuario" maxlength="100" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Nueva contraseña (mín. 8 caracteres; dejar vacío para no cambiarla):</label>
              <input type="password" class="form-control" name="password" id="password"
                     minlength="8" autocomplete="new-password">
            </div>
            <div class="mb-3">
              <label for="correo" class="form-label">Correo:</label>
              <input value="<?php echo e($correo); ?>" type="email" class="form-control"
                     name="correo" id="correo" maxlength="255">
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
