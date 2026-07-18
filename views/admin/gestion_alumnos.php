<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') { header("Location: ../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$filtro_grupo = $_GET['grupo'] ?? '';
$where = $filtro_grupo ? "WHERE a.id_grupo = $filtro_grupo" : "";

$alumnos = $conn->query("
    SELECT a.*, g.grado, g.grupo, g.turno 
    FROM alumnos a 
    LEFT JOIN grupos g ON a.id_grupo = g.id_grupo 
    $where
    ORDER BY g.grado, g.grupo, a.apellido_paterno, a.nombre
")->fetchAll();

$grupos = $conn->query("SELECT id_grupo, grado, grupo, turno FROM grupos WHERE activo=1 ORDER BY grado, grupo")->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Gestión Alumnos</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a class="navbar-brand" href="dashboard.php">Institución Admin</a><a href="../../controllers/logout.php" class="btn btn-outline-light btn-sm">Cerrar</a></div></nav>
<div class="container mt-4">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestión de Alumnos</h2>
    <div>
        <form method="GET" class="d-inline"><select name="grupo" class="form-select d-inline w-auto" onchange="this.form.submit()"><option value="">Todos los grupos</option><?php foreach($grupos as $gr): ?><option value="<?= $gr['id_grupo'] ?>" <?= $filtro_grupo==$gr['id_grupo']?'selected':'' ?>><?= $gr['grado'] ?>°<?= $gr['grupo'] ?> - <?= $gr['turno'] ?></option><?php endforeach; ?></select></form>
        <button class="btn btn-success ms-2" data-bs-toggle="modal" data-bs-target="#modalCrear">+ Nuevo Alumno</button>
    </div>
</div>

<?php if(isset($_GET['msg'])): ?><div class="alert alert-success"><?= $_GET['msg'] ?></div><?php endif; ?>

<div class="card"><div class="card-body">
<table class="table table-hover table-sm"><thead><tr><th>Matrícula</th><th>Nombre Completo</th><th>Grupo</th><th>Estado</th><th>Acción</th></tr></thead>
<tbody><?php foreach($alumnos as $a): ?><tr>
<td><?= $a['matricula'] ?></td>
<td><?= $a['nombre'] ?> <?= $a['apellido_paterno'] ?? '' ?> <?= $a['apellido_materno'] ?? '' ?></td>
<td><?= $a['grado'] ? $a['grado'].'°'.$a['grupo'] : 'Sin grupo' ?> <small class="text-muted"><?= $a['turno'] ?? '' ?></small></td>
<td><?= ($a['activo']??1)?'<span class=badge bg-success>Activo</span>':'<span class=badge bg-secondary>Inactivo</span>' ?></td>
<td><a href="../../controllers/alumno_controller.php?accion=toggle&id=<?= $a['id_alumno'] ?>" class="btn btn-sm btn-warning">Baja/Alta</a></td>
</tr><?php endforeach; ?>
<?php if(empty($alumnos)): ?><tr><td colspan="5" class="text-center text-muted">No hay alumnos en este grupo. Crea el primero.</td></tr><?php endif; ?>
</tbody></table>
</div></div></div>

<div class="modal fade" id="modalCrear"><div class="modal-dialog"><div class="modal-content">
<form action="../../controllers/alumno_controller.php" method="POST"><input type="hidden" name="accion" value="crear">
<div class="modal-header"><h5 class="modal-title">Nuevo Alumno</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<div class="mb-2"><label>Matrícula</label><input type="text" name="matricula" class="form-control" required placeholder="EPO2-001"></div>
<div class="mb-2"><label>Nombre(s)</label><input type="text" name="nombre" class="form-control" required></div>
<div class="row"><div class="col-6 mb-2"><label>Apellido Paterno</label><input type="text" name="apellido_paterno" class="form-control" required></div><div class="col-6 mb-2"><label>Apellido Materno</label><input type="text" name="apellido_materno" class="form-control"></div></div>
<div class="row"><div class="col-6 mb-2"><label>Sexo</label><select name="sexo" class="form-select"><option value="M">Masculino</option><option value="F">Femenino</option></select></div><div class="col-6 mb-2"><label>Fecha Nacimiento</label><input type="date" name="fecha_nacimiento" class="form-control"></div></div>
<div class="mb-2"><label>Asignar a Grupo</label><select name="id_grupo" class="form-select" required><option value="">Selecciona...</option><?php foreach($grupos as $gr): ?><option value="<?= $gr['id_grupo'] ?>"><?= $gr['grado'] ?>°<?= $gr['grupo'] ?> - <?= $gr['turno'] ?> (ID:<?= $gr['id_grupo'] ?>)</option><?php endforeach; ?></select></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Guardar Alumno</button></div>
</form></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>