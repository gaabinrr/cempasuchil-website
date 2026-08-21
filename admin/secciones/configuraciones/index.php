<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

if (isset($_GET['txtID'])) {
    $txtID = (int) $_GET['txtID'];
    if ($txtID > 0) {
        $del = $conexion->prepare('DELETE FROM tbl_configuraciones WHERE id = :id');
        $del->bindParam(':id', $txtID, PDO::PARAM_INT);
        $del->execute();
    }
}

$sentencia = $conexion->prepare('SELECT * FROM `tbl_configuraciones`');
$sentencia->execute();
$lista_configuraciones = $sentencia->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../templates/header.php';
?>

<div class="card">
    <div class="card-header">
        <a class="btn btn-primary" href="crear.php" role="button">Agregar registro</a>
    </div>
    <div class="card-body">
        <div class="table-responsive-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre de la configuración</th>
                        <th scope="col">Valor</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_configuraciones as $registros): ?>
                        <tr>
                            <td><?php echo e((string) $registros['ID']); ?></td>
                            <td><?php echo e($registros['nombreconfiguracion']); ?></td>
                            <td><?php echo e($registros['valor']); ?></td>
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
