<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$nombrecompleto = $puesto = $artstation = $facebook = $instagram = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $nombrecompleto = clean_string($_POST['nombrecompleto'] ?? '', 255);
    $puesto         = clean_string($_POST['puesto']         ?? '', 255);
    $artstation     = clean_url($_POST['artstation']        ?? '');
    $facebook       = clean_url($_POST['facebook']          ?? '');
    $instagram      = clean_url($_POST['instagram']         ?? '');

    if ($nombrecompleto === '') {
        $errores[] = 'El nombre completo es obligatorio.';
    }

    $nombreArchivo = '';
    try {
        $stored = validate_image_upload($_FILES['imagen'] ?? []);
        if ($stored !== null) {
            $destino = __DIR__ . '/../../../assets/img/team/' . $stored;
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
            'INSERT INTO `tbl_equipo`
                (`ID`, `imagen`, `nombrecompleto`, `puesto`, `artstation`, `facebook`, `instagram`)
             VALUES (NULL, :imagen, :nombrecompleto, :puesto, :artstation, :facebook, :instagram);'
        );
        $sentencia->execute([
            ':imagen'         => $nombreArchivo,
            ':nombrecompleto' => $nombrecompleto,
            ':puesto'         => $puesto,
            ':artstation'     => $artstation,
            ':facebook'       => $facebook,
            ':instagram'      => $instagram,
        ]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
    }
}
include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Datos de la persona</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <?php echo csrf_input(); ?>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
                <input type="file" class="form-control" name="imagen" id="imagen"
                       accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <div class="mb-3">
                <div class="alert alert-warning py-2 small" role="alert">
                  Registra el <strong>área o rol</strong> (por ejemplo &laquo;Ilustración&raquo;), no el nombre
                  de la persona. Este contenido es público: evita datos personales y enlaces a
                  perfiles privados sin autorización expresa.
                </div>
                <label for="nombrecompleto" class="form-label">Área o rol:</label>
                <input type="text" class="form-control" name="nombrecompleto" id="nombrecompleto"
                       maxlength="255" required value="<?php echo e($nombrecompleto); ?>">
            </div>
            <div class="mb-3">
                <label for="puesto" class="form-label">Puesto:</label>
                <input type="text" class="form-control" name="puesto" id="puesto"
                       maxlength="255" value="<?php echo e($puesto); ?>">
            </div>
            <div class="mb-3">
                <label for="artstation" class="form-label">ArtStation / X (opcional):</label>
                <input type="url" class="form-control" name="artstation" id="artstation"
                       maxlength="500" placeholder="https://..." value="<?php echo e($artstation); ?>">
            </div>
            <div class="mb-3">
                <label for="facebook" class="form-label">Facebook (opcional):</label>
                <input type="url" class="form-control" name="facebook" id="facebook"
                       maxlength="500" placeholder="https://..." value="<?php echo e($facebook); ?>">
            </div>
            <div class="mb-3">
                <label for="instagram" class="form-label">Instagram (opcional):</label>
                <input type="url" class="form-control" name="instagram" id="instagram"
                       maxlength="500" placeholder="https://..." value="<?php echo e($instagram); ?>">
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
