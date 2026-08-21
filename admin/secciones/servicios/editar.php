<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$icono = $titulo = $descripcion = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    $s = $conexion->prepare('SELECT * FROM tbl_servicios WHERE id = :id');
    $s->bindParam(':id', $txtID, PDO::PARAM_INT);
    $s->execute();
    if ($r = $s->fetch(PDO::FETCH_ASSOC)) {
        $icono       = $r['icono'];
        $titulo      = $r['titulo'];
        $descripcion = $r['descripcion'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $icono       = clean_string($_POST['icono']       ?? '', 100);
    $titulo      = clean_string($_POST['titulo']      ?? '', 255);
    $descripcion = clean_string($_POST['descripcion'] ?? '', 2000);

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($txtID <= 0) {
        $errores[] = 'ID inválido.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'UPDATE tbl_servicios SET icono = :icono, titulo = :titulo, descripcion = :descripcion WHERE id = :id'
        );
        $sentencia->execute([
            ':icono'       => $icono,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion,
            ':id'          => $txtID,
        ]);
        header('Location: index.php?mensaje=' . urlencode('Registro modificado con éxito.'));
        exit;
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Editando información de servicios</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post">
            <?php echo csrf_input(); ?>
            <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
            <div class="mb-3">
              <label for="icono" class="form-label">Icono (clase Font Awesome):</label>
              <input value="<?php echo e($icono); ?>" type="text" class="form-control"
                     name="icono" id="icono" maxlength="100">
            </div>
            <div class="mb-3">
              <label for="titulo" class="form-label">Título:</label>
              <input value="<?php echo e($titulo); ?>" type="text" class="form-control"
                     name="titulo" id="titulo" maxlength="255" required>
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción:</label>
              <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                        maxlength="2000"><?php echo e($descripcion); ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
    <div class="card-footer text-muted"></div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
