<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$fecha = $titulo = $descripcion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $fecha       = clean_string($_POST['fecha']       ?? '', 20);
    $titulo      = clean_string($_POST['titulo']      ?? '', 255);
    $descripcion = clean_string($_POST['descripcion'] ?? '', 2000);

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }

    $nombreArchivo = '';
    try {
        $stored = validate_image_upload($_FILES['imagen'] ?? []);
        if ($stored !== null) {
            $destino = __DIR__ . '/../../../assets/img/about/' . $stored;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                $errores[] = 'No se pudo guardar la imagen en el servidor.';
            } else {
                $nombreArchivo = $stored;
            }
        }
    } catch (RuntimeException $e) {
        $errores[] = $e->getMessage();
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'INSERT INTO `tbl_entradas` (`ID`, `fecha`, `titulo`, `descripcion`, `imagen`)
             VALUES (NULL, :fecha, :titulo, :descripcion, :imagen);'
        );
        $sentencia->execute([
            ':fecha'       => $fecha,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion,
            ':imagen'      => $nombreArchivo,
        ]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
    }
}
include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Entradas</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <?php echo csrf_input(); ?>
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha:</label>
                <input type="date" class="form-control" name="fecha" id="fecha" value="<?php echo e($fecha); ?>">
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
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
                <input type="file" class="form-control" name="imagen" id="imagen"
                       accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
