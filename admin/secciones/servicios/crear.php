<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$icono = $titulo = $descripcion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $icono       = clean_string($_POST['icono']       ?? '', 100);
    $titulo      = clean_string($_POST['titulo']      ?? '', 255);
    $descripcion = clean_string($_POST['descripcion'] ?? '', 2000);

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'INSERT INTO `tbl_servicios` (`ID`, `icono`, `titulo`, `descripcion`)
             VALUES (NULL, :icono, :titulo, :descripcion);'
        );
        $sentencia->execute([
            ':icono'       => $icono,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion,
        ]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
    }
}
include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Crear servicio</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post">
            <?php echo csrf_input(); ?>
            <div class="mb-3">
              <label for="icono" class="form-label">Icono (clase Font Awesome, ej. fa-desktop):</label>
              <input type="text" class="form-control" name="icono" id="icono"
                     maxlength="100" value="<?php echo e($icono); ?>">
            </div>
            <div class="mb-3">
              <label for="titulo" class="form-label">Título:</label>
              <input type="text" class="form-control" name="titulo" id="titulo"
                     maxlength="255" required value="<?php echo e($titulo); ?>">
            </div>
            <div class="mb-3">
              <label for="descripcion" class="form-label">Descripción:</label>
              <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                        maxlength="2000"><?php echo e($descripcion); ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
    <div class="card-footer text-muted"></div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
