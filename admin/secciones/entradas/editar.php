<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$fecha = $titulo = $descripcion = $imagen = '';
$errores = [];

function cargar_registro(PDO $conexion, int $id): ?array {
    $s = $conexion->prepare('SELECT * FROM tbl_entradas WHERE id = :id');
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    return $s->fetch(PDO::FETCH_ASSOC) ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    if ($r = cargar_registro($conexion, $txtID)) {
        $fecha       = $r['fecha'];
        $titulo      = $r['titulo'];
        $descripcion = $r['descripcion'];
        $imagen      = $r['imagen'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $fecha       = clean_string($_POST['fecha']       ?? '', 20);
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
            'UPDATE `tbl_entradas` SET fecha = :fecha, titulo = :titulo, descripcion = :descripcion WHERE id = :id'
        );
        $sentencia->execute([
            ':fecha'       => $fecha,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion,
            ':id'          => $txtID,
        ]);

        try {
            $stored = validate_image_upload($_FILES['imagen'] ?? []);
            if ($stored !== null) {
                $destino = __DIR__ . '/../../../assets/img/about/' . $stored;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                    $prev = cargar_registro($conexion, $txtID);
                    if ($prev && !empty($prev['imagen'])) {
                        $prevPath = __DIR__ . '/../../../assets/img/about/' . basename($prev['imagen']);
                        if (is_file($prevPath)) {
                            @unlink($prevPath);
                        }
                    }
                    $u = $conexion->prepare('UPDATE tbl_entradas SET imagen = :imagen WHERE id = :id');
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
    <div class="card-header">Editar entrada</div>
    <div class="card-body">
        <?php foreach ($errores as $err): ?>
            <div class="alert alert-danger"><?php echo e($err); ?></div>
        <?php endforeach; ?>
        <form action="" method="post" enctype="multipart/form-data">
            <?php echo csrf_input(); ?>
            <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha:</label>
                <input type="date" class="form-control" value="<?php echo e($fecha); ?>" name="fecha" id="fecha">
            </div>
            <div class="mb-3">
                <label for="titulo" class="form-label">Título:</label>
                <input type="text" class="form-control" value="<?php echo e($titulo); ?>" name="titulo" id="titulo"
                       maxlength="255" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                          maxlength="2000"><?php echo e($descripcion); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
                <?php if ($imagen !== ''): ?>
                    <div class="mb-2">
                        <img width="60" src="../../../assets/img/about/<?php echo e($imagen); ?>" alt="Imagen actual">
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" name="imagen" id="imagen"
                       accept="image/jpeg,image/png,image/gif,image/webp">
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
