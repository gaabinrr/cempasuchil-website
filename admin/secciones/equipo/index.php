<?php
require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/../../bd.php';

if (isset($_GET['txtID'])) {
    $txtID = (int) $_GET['txtID'];
    if ($txtID > 0) {
        $sentencia = $conexion->prepare('SELECT imagen FROM tbl_equipo WHERE id = :id');
        $sentencia->bindParam(':id', $txtID, PDO::PARAM_INT);
        $sentencia->execute();
        $registro_imagen = $sentencia->fetch(PDO::FETCH_ASSOC);

        if ($registro_imagen && !empty($registro_imagen['imagen'])) {
            $path = __DIR__ . '/../../../assets/img/team/' . basename($registro_imagen['imagen']);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $del = $conexion->prepare('DELETE FROM tbl_equipo WHERE id = :id');
        $del->bindParam(':id', $txtID, PDO::PARAM_INT);
        $del->execute();
    }
}

$sentencia = $conexion->prepare('SELECT * FROM `tbl_equipo`');
$sentencia->execute();
$lista_equipo = $sentencia->fetchAll(PDO::FETCH_ASSOC);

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
                        <th scope="col">Imagen</th>
                        <th scope="col">Área o rol</th>
                        <th scope="col">Puesto</th>
                        <th scope="col">Redes Sociales</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_equipo as $registros): ?>
                        <tr>
                            <td><?php echo e((string) $registros['ID']); ?></td>
                            <td>
                                <?php if (!empty($registros['imagen'])): ?>
                                    <img width="50" src="../../../assets/img/team/<?php echo e($registros['imagen']); ?>"
                                         alt="<?php echo e($registros['nombrecompleto']); ?>">
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($registros['nombrecompleto']); ?></td>
                            <td><?php echo e($registros['puesto']); ?></td>
                            <td>
                                -<?php echo e($registros['artstation']); ?><br>
                                -<?php echo e($registros['facebook']); ?><br>
                                -<?php echo e($registros['instagram']); ?>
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
