<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$titulo = $subtitulo = $imagen = $descripcion = $cliente = $categoria = $url = '';
$errores = [];

function cargar_registro(PDO $conexion, int $id): ?array {
    $s = $conexion->prepare('SELECT * FROM tbl_portafolio WHERE id = :id');
    $s->bindParam(':id', $id, PDO::PARAM_INT);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    if ($registro = cargar_registro($conexion, $txtID)) {
        $titulo      = $registro['titulo'];
        $subtitulo   = $registro['subtitulo'];
        $imagen      = $registro['imagen'];
        $descripcion = $registro['descripcion'];
        $cliente     = $registro['cliente'];
        $categoria   = $registro['categoria'];
        $url         = $registro['url'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $titulo      = clean_string($_POST['titulo']      ?? '', 255);
    $subtitulo   = clean_string($_POST['subtitulo']   ?? '', 255);
    $descripcion = clean_string($_POST['descripcion'] ?? '', 2000);
    $cliente     = clean_string($_POST['cliente']     ?? '', 255);
    $categoria   = clean_string($_POST['categoria']   ?? '', 255);
    $url         = clean_url($_POST['url']            ?? '');

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($txtID <= 0) {
        $errores[] = 'ID inválido.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'UPDATE tbl_portafolio SET
                titulo = :titulo,
                subtitulo = :subtitulo,
                descripcion = :descripcion,
                cliente = :cliente,
                categoria = :categoria,
                url = :url
             WHERE id = :id'
        );
        $sentencia->execute([
            ':titulo'      => $titulo,
            ':subtitulo'   => $subtitulo,
            ':descripcion' => $descripcion,
            ':cliente'     => $cliente,
            ':categoria'   => $categoria,
            ':url'         => $url,
            ':id'          => $txtID,
        ]);

        try {
            $stored = validate_image_upload($_FILES['imagen'] ?? []);
            if ($stored !== null) {
                $destino = __DIR__ . '/../../../assets/img/portfolio/' . $stored;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                    // Remove the previous image if it exists.
                    $prev = cargar_registro($conexion, $txtID);
                    if ($prev && !empty($prev['imagen'])) {
                        $prevPath = __DIR__ . '/../../../assets/img/portfolio/' . basename($prev['imagen']);
                        if (is_file($prevPath)) {
                            @unlink($prevPath);
                        }
                    }
                    $u = $conexion->prepare('UPDATE tbl_portafolio SET imagen = :imagen WHERE id = :id');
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
  <div class="card-header">Producto del portafolio</div>
  <div class="card-body">
      <?php foreach ($errores as $err): ?>
          <div class="alert alert-danger"><?php echo e($err); ?></div>
      <?php endforeach; ?>
      <form action="" enctype="multipart/form-data" method="post">
        <?php echo csrf_input(); ?>
        <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
        <div class="mb-3">
          <label for="titulo" class="form-label">Título:</label>
          <input type="text" class="form-control" value="<?php echo e($titulo); ?>" name="titulo" id="titulo"
                 maxlength="255" required>
        </div>
        <div class="mb-3">
          <label for="subtitulo" class="form-label">Subtítulo:</label>
          <input type="text" class="form-control" value="<?php echo e($subtitulo); ?>" name="subtitulo" id="subtitulo"
                 maxlength="255">
        </div>
        <div class="mb-3">
          <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
          <?php if ($imagen !== ''): ?>
            <div class="mb-2">
              <img width="60" src="../../../assets/img/portfolio/<?php echo e($imagen); ?>" alt="Imagen actual">
            </div>
          <?php endif; ?>
          <input type="file" class="form-control" name="imagen" id="imagen"
                 accept="image/jpeg,image/png,image/gif,image/webp">
        </div>
        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción:</label>
          <textarea class="form-control" name="descripcion" id="descripcion" rows="3"
                    maxlength="2000"><?php echo e($descripcion); ?></textarea>
        </div>
        <div class="mb-3">
          <label for="cliente" class="form-label">Cliente:</label>
          <input type="text" class="form-control" value="<?php echo e($cliente); ?>" name="cliente" id="cliente"
                 maxlength="255">
        </div>
        <div class="mb-3">
          <label for="categoria" class="form-label">Categoría:</label>
          <input type="text" class="form-control" value="<?php echo e($categoria); ?>" name="categoria" id="categoria"
                 maxlength="255">
        </div>
        <div class="mb-3">
          <label for="url" class="form-label">URL:</label>
          <input type="url" class="form-control" value="<?php echo e($url); ?>" name="url" id="url"
                 maxlength="500" placeholder="https://...">
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
      </form>
    </div>
    <div class="card-footer text-muted"></div>
</div>
<?php include __DIR__ . '/../../templates/footer.php'; ?>
