<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$nombreconfiguracion = $valor = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $nombreconfiguracion = clean_string($_POST['nombreconfiguracion'] ?? '', 255);
    $valor               = clean_string($_POST['valor']               ?? '', 2000);

    if ($nombreconfiguracion === '') {
        $errores[] = 'El nombre de la configuración es obligatorio.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'INSERT INTO `tbl_configuraciones` (`ID`, `nombreconfiguracion`, `valor`) VALUES (NULL, :n, :v);'
        );
        $sentencia->execute([':n' => $nombreconfiguracion, ':v' => $valor]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
    }
}
include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Configuración</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post">
            <?php echo csrf_input(); ?>
            <div class="mb-3">
              <label for="nombreconfiguracion" class="form-label">Nombre:</label>
              <input type="text" class="form-control" name="nombreconfiguracion" id="nombreconfiguracion"
                     maxlength="255" required value="<?php echo e($nombreconfiguracion); ?>">
            </div>
            <div class="mb-3">
              <label for="valor" class="form-label">Valor:</label>
              <input type="text" class="form-control" name="valor" id="valor"
                     maxlength="2000" value="<?php echo e($valor); ?>">
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
