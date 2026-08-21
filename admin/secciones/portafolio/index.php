<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

if (isset($_GET['txtID'])) {
    $txtID = (int) $_GET['txtID'];
    if ($txtID > 0) {
        $sentencia = $conexion->prepare('SELECT imagen FROM tbl_portafolio WHERE id = :id');
        $sentencia->bindParam(':id', $txtID, PDO::PARAM_INT);
        $sentencia->execute();
        $registro_imagen = $sentencia->fetch(PDO::FETCH_ASSOC);

        if ($registro_imagen && !empty($registro_imagen['imagen'])) {
            $path = __DIR__ . '/../../../assets/img/portfolio/' . basename($registro_imagen['imagen']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $del = $conexion->prepare('DELETE FROM tbl_portafolio WHERE id = :id');
        $del->bindParam(':id', $txtID, PDO::PARAM_INT);
        $del->execute();
    }
}

$sentencia = $conexion->prepare('SELECT * FROM `tbl_portafolio`');
$sentencia->execute();
$lista_portafolio = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <a class="btn btn-primary" href="crear.php" role="button">Agregar registro</a>
    </div>
    <div class="card-body">
        <div class="table-responsive-sm">
            <table class="table table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Título</th>
                        <th scope="col">Imagen</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Cliente &amp; Categoría</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_portafolio as $registros): ?>
                        <tr>
                            <td><?php echo e((string) $registros['ID']); ?></td>
                            <td>
                                <h6><?php echo e($registros['titulo']); ?></h6>
                                <?php echo e($registros['subtitulo']); ?>
                            </td>
                            <td>
                                <?php if (!empty($registros['imagen'])): ?>
                                    <img width="50" src="../../../assets/img/portfolio/<?php echo e($registros['imagen']); ?>" alt="<?php echo e($registros['titulo']); ?>">
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($registros['descripcion']); ?></td>
                            <td>
                                -<?php echo e($registros['cliente']); ?>
                                <br>-<?php echo e($registros['categoria']); ?>
                            </td>
                            <td>
                                <a class="btn btn-info" href="editar.php?txtID=<?php echo e((string) $registros['ID']); ?>" role="button">Editar</a>
                                <a class="btn btn-danger"
                                   href="index.php?txtID=<?php echo e((string) $registros['ID']); ?>"
                                   role="button"
                                   onclick="return confirm('¿Seguro que deseas eliminar este registro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../templates/footer.php'; ?>
