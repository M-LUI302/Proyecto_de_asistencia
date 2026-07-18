<?php
require_once '../../config/session.php';
require_once '../../controllers/MateriaController.php';
$ctrl = new MateriaController();

if ($_POST) {
    if (isset($_POST['crear'])) {
        $ctrl->crear($_POST['clave'], $_POST['nombre'], $_POST['id_grupo'], $_POST['id_profesor']);
    }
    if (isset($_POST['eliminar'])) {
        $ctrl->eliminar($_POST['id_materia']);
    }
    header("Location: materias.php"); exit();
}

$materias = $ctrl->listar();
$db = new Database(); $conn = $db->getConnection();
$grupos = $conn->query("SELECT g.id_grupo, CONCAT(g.grado,'° ',g.grupo,' - ',g.turno) as nombre FROM grupos g JOIN ciclos_escolares c ON g.id_ciclo=c.id_ciclo WHERE c.activo=1")->fetchAll();
$profesores = $conn->query("SELECT id_usuario, nombre FROM usuarios WHERE rol='Profesor' AND activo=1")->fetchAll();
?>
<?php include '../partials/header.php'; ?>
<div class="d-flex">
<?php include '../partials/sidebar.php'; ?>
<div class="content-wrapper p-4 w-100">
    <h2>Gestión de Materias</h2>
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalCrear">+ Nueva Materia</button>
    
    <table class="table table-striped" id="tablaMaterias">
        <thead><tr><th>Clave</th><th>Materia</th><th>Grupo</th><th>Profesor</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach($materias as $m): ?>
            <tr>
                <td><?= $m['clave'] ?></td>
                <td><?= $m['nombre'] ?></td>
                <td><?= $m['grupo'] ?></td>
                <td><?= $m['profesor'] ?? 'Sin asignar' ?></td>
                <td>
                    <form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar materia? Se borrarán todas las asistencias')">
                        <input type="hidden" name="id_materia" value="<?= $m['id_materia'] ?>">
                        <button name="eliminar" class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<div class="modal fade" id="modalCrear">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5>Nueva Materia</h5></div>
                <div class="modal-body">
                    <input type="text" name="clave" class="form-control mb-2" placeholder="MAT-2A" required>
                    <input type="text" name="nombre" class="form-control mb-2" placeholder="Matemáticas II" required>
                    <select name="id_grupo" class="form-control mb-2" required>
                        <option value="">Seleccionar Grupo</option>
                        <?php foreach($grupos as $g): ?>
                        <option value="<?= $g['id_grupo'] ?>"><?= $g['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="id_profesor" class="form-control mb-2">
                        <option value="">Sin profesor asignado</option>
                        <?php foreach($profesores as $p): ?>
                        <option value="<?= $p['id_usuario'] ?>"><?= $p['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer"><button type="submit" name="crear" class="btn btn-primary">Guardar</button></div>
            </form>
        </div>
    </div>
</div>
<?php include '../partials/footer.php'; ?>
<script>$(document).ready(() => { $('#tablaMaterias').DataTable({language: {url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-MX.json'}}); });</script>