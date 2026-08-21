<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$imagen = $nombrecompleto = $puesto = $artstation = $facebook = $instagram = '';
$errores = [];

function cargar_registro(PDO $conexion, int $id): ?array {
    $s = $conexion->prepare('SELECT * FROM tbl_equipo WHERE id = :id');
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    return $s->fetch(PDO::FETCH_ASSOC) ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    if ($r = cargar_registro($conexion, $txtID)) {
        $imagen         = $r['imagen'];
        $nombrecompleto = $r['nombrecompleto'];
        $puesto         = $r['puesto'];
        $artstation     = $r['artstation'];
        $facebook       = $r['facebook'];
        $instagram      = $r['instagram'];
    }
}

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
    if ($txtID <= 0) {
        $errores[] = 'ID inválido.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'UPDATE `tbl_equipo` SET
                nombrecompleto = :nombrecompleto,
                puesto = :puesto,
                artstation = :artstation,
                facebook = :facebook,
                instagram = :instagram
             WHERE ID = :id'
        );
        $sentencia->execute([
            ':nombrecompleto' => $nombrecompleto,
            ':puesto'         => $puesto,
            ':artstation'     => $artstation,
            ':facebook'       => $facebook,
            ':instagram'      => $instagram,
            ':id'             => $txtID,
        ]);

        try {
            $stored = validate_image_upload($_FILES['imagen'] ?? []);
            if ($stored !== null) {
                $destino = __DIR__ . '/../../../assets/img/team/' . $stored;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                    $prev = cargar_registro($conexion, $txtID);
                    if ($prev && !empty($prev['imagen'])) {
                        $prevPath = __DIR__ . '/../../../assets/img/team/' . basename($prev['imagen']);
                        if (is_file($prevPath)) {
                            @unlink($prevPath);
                        }
                    }
                    $u = $conexion->prepare('UPDATE tbl_equipo SET imagen = :imagen WHERE id = :id');
                    $u->execute([':imagen' => $stored, ':id' => $txtID]);
                    $imagen = $stored;
                } else {
                    $errores[] = 'No se pudo guardar la nueva imagen.';
                }
            }
        } catch (RuntimeException $e) {
            $errores[] = $e->getMessage();
        }

        if (empty($errores)) {
            header('Location: index.php?mensaje=' . urlencode('Registro modificado con éxito.'));
            exit;
        }
    }
}

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">Editar datos de la persona</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <?php echo csrf_input(); ?>
            <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
                <?php if ($imagen !== ''): ?>
                    <div class="mb-2">
                        <img width="60" src="../../../assets/img/team/<?php echo e($imagen); ?>" alt="Imagen actual">
                    </div>
                <?php endif; ?>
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
                <input type="text" class="form-control" value="<?php echo e($nombrecompleto); ?>"
                       name="nombrecompleto" id="nombrecompleto" maxlength="255" required>
            </div>
            <div class="mb-3">
                <label for="puesto" class="form-label">Puesto:</label>
                <input type="text" class="form-control" value="<?php echo e($puesto); ?>"
                       name="puesto" id="puesto" maxlength="255">
            </div>
            <div class="mb-3">
                <label for="artstation" class="form-label">ArtStation / X (opcional):</label>
                <input type="url" class="form-control" value="<?php echo e($artstation); ?>"
                       name="artstation" id="artstation" maxlength="500" placeholder="https://...">
            </div>
            <div class="mb-3">
                <label for="facebook" class="form-label">Facebook (opcional):</label>
                <input type="url" class="form-control" value="<?php echo e($facebook); ?>"
                       name="facebook" id="facebook" maxlength="500" placeholder="https://...">
            </div>
            <div class="mb-3">
                <label for="instagram" class="form-label">Instagram (opcional):</label>
                <input type="url" class="form-control" value="<?php echo e($instagram); ?>"
                       name="instagram" id="instagram" maxlength="500" placeholder="https://...">
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
