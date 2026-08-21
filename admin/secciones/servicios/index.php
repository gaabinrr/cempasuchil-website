<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

if (isset($_GET['txtID'])) {
    $txtID = (int) $_GET['txtID'];
    if ($txtID > 0) {
        $del = $conexion->prepare('DELETE FROM tbl_servicios WHERE id = :id');
        $del->bindParam(':id', $txtID, PDO::PARAM_INT);
        $del->execute();
    }
}

$sentencia = $conexion->prepare('SELECT * FROM `tbl_servicios`');
$sentencia->execute();
$lista_servicios = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../templates/header.php';
?>
<div class="card">
    <div class="card-header">
        <a class="btn btn-primary" href="crear.php" role="button">Agregar registro</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Icono</th>
                        <th scope="col">Título</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_servicios as $registros): ?>
                        <tr>
                            <td><?php echo e((string) $registros['ID']); ?></td>
                            <td><?php echo e($registros['icono']); ?></td>
                            <td><?php echo e($registros['titulo']); ?></td>
                            <td><?php echo e($registros['descripcion']); ?></td>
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
