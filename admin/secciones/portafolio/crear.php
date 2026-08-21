<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$errores = [];
$titulo = $subtitulo = $descripcion = $cliente = $categoria = $url = '';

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

    $nombreArchivo = '';
    try {
        $stored = validate_image_upload($_FILES['imagen'] ?? []);
        if ($stored !== null) {
            $destino = __DIR__ . '/../../../assets/img/portfolio/' . $stored;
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
            'INSERT INTO `tbl_portafolio`
                (`ID`, `titulo`, `subtitulo`, `imagen`, `descripcion`, `cliente`, `categoria`, `url`)
             VALUES (NULL, :titulo, :subtitulo, :imagen, :descripcion, :cliente, :categoria, :url);'
        );
        $sentencia->execute([
            ':titulo'      => $titulo,
            ':subtitulo'   => $subtitulo,
            ':imagen'      => $nombreArchivo,
            ':descripcion' => $descripcion,
            ':cliente'     => $cliente,
            ':categoria'   => $categoria,
            ':url'         => $url,
        ]);
        header('Location: index.php?mensaje=' . urlencode('Registro agregado con éxito.'));
        exit;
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
            <div class="mb-3">
              <label for="titulo" class="form-label">Título:</label>
              <input type="text" class="form-control" name="titulo" id="titulo"
                     maxlength="255" required value="<?php echo e($titulo); ?>">
            </div>
            <div class="mb-3">
              <label for="subtitulo" class="form-label">Subtítulo:</label>
              <input type="text" class="form-control" name="subtitulo" id="subtitulo"
                     maxlength="255" value="<?php echo e($subtitulo); ?>">
            </div>
            <div class="mb-3">
              <label for="imagen" class="form-label">Imagen (JPG, PNG, GIF, WEBP · máx. 5 MB):</label>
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
              <input type="text" class="form-control" name="cliente" id="cliente"
                     maxlength="255" value="<?php echo e($cliente); ?>">
            </div>
            <div class="mb-3">
              <label for="categoria" class="form-label">Categoría:</label>
              <input type="text" class="form-control" name="categoria" id="categoria"
                     maxlength="255" value="<?php echo e($categoria); ?>">
            </div>
            <div class="mb-3">
              <label for="url" class="form-label">URL:</label>
              <input type="url" class="form-control" name="url" id="url"
                     maxlength="500" value="<?php echo e($url); ?>"
                     placeholder="https://...">
            </div>
            <button type="submit" class="btn btn-success">Agregar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
    <div class="card-footer text-muted"></div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
