<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

$txtID = isset($_GET['txtID']) ? (int) $_GET['txtID'] : (int) ($_POST['txtID'] ?? 0);
$nombreconfiguracion = $valor = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $txtID > 0) {
    $s = $conexion->prepare('SELECT * FROM tbl_configuraciones WHERE id = :id');
    $s->bindParam(':id', $txtID, PDO::PARAM_INT);
    $s->execute();
    if ($r = $s->fetch(PDO::FETCH_ASSOC)) {
        $nombreconfiguracion = $r['nombreconfiguracion'];
        $valor               = $r['valor'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $nombreconfiguracion = clean_string($_POST['nombreconfiguracion'] ?? '', 255);
    $valor               = clean_string($_POST['valor']               ?? '', 2000);

    if ($nombreconfiguracion === '') {
        $errores[] = 'El nombre de la configuración es obligatorio.';
    }
    if ($txtID <= 0) {
        $errores[] = 'ID inválido.';
    }

    if (empty($errores)) {
        $sentencia = $conexion->prepare(
            'UPDATE tbl_configuraciones SET nombreconfiguracion = :n, valor = :v WHERE id = :id'
        );
        $sentencia->execute([':n' => $nombreconfiguracion, ':v' => $valor, ':id' => $txtID]);
        header('Location: index.php?mensaje=' . urlencode('Registro modificado con éxito.'));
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
            <input type="hidden" name="txtID" value="<?php echo e((string) $txtID); ?>">
            <div class="mb-3">
              <label for="nombreconfiguracion" class="form-label">Nombre:</label>
              <input value="<?php echo e($nombreconfiguracion); ?>" type="text" class="form-control"
                     name="nombreconfiguracion" id="nombreconfiguracion" maxlength="255" required>
            </div>
            <div class="mb-3">
              <label for="valor" class="form-label">Valor:</label>
              <input value="<?php echo e($valor); ?>" type="text" class="form-control"
                     name="valor" id="valor" maxlength="2000">
            </div>
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a class="btn btn-primary" href="index.php" role="button">Cancelar</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
