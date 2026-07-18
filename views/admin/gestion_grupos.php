<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') { header("Location: ../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$grupos = $conn->query("SELECT g.*, u.nombre as tutor_nombre, c.nombre as ciclo_nombre FROM grupos g LEFT JOIN usuarios u ON g.id_profesor = u.id_usuario LEFT JOIN ciclos_escolares c ON g.id_ciclo = c.id_ciclo ORDER BY g.grado, g.grupo")->fetchAll();
$profesores = $conn->query("SELECT id_usuario, nombre FROM usuarios WHERE rol='Profesor' AND activo=1")->fetchAll();
$ciclos = $conn->query("SELECT * FROM ciclos_escolares WHERE activo=1")->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Gestión Grupos</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a class="navbar-brand" href="dashboard.php">Institución Admin</a><a href="../../controllers/logout.php" class="btn btn-outline-light btn-sm">Cerrar</a></div></nav>
<div class="container mt-4">
<div class="d-flex justify-content-between mb-4"><h2>Gestión de Grupos</h2><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrear">+ Nuevo Grupo</button></div>
<?php if(isset($_GET['msg'])): ?><div class="alert alert-success"><?= $_GET['msg'] ?></div><?php endif; ?>

<div class="card"><div class="card-body">
<table class="table table-hover"><thead><tr><th>Grupo</th><th>Grado</th><th>Turno</th><th>Tutor</th><th>Ciclo</th><th>Capacidad</th><th>Estado</th></tr></thead>
<tbody><?php foreach($grupos as $g): ?><tr>
<td><strong><?= $g['grado'] ?>°<?= $g['grupo'] ?></strong></td>
<td><?= $g['grado'] ?></td><td><?= $g['turno'] ?></td>
<td><?= $g['tutor_nombre'] ?? '<span class=text-muted>Sin asignar</span>' ?></td>
<td><?= $g['ciclo_nombre'] ?? $g['ciclo_escolar'] ?></td>
<td><?= $g['capacidad'] ?></td>
<td><?= $g['activo']?'<span class=badge bg-success>Activo</span>':'<span class=badge bg-secondary>Inactivo</span>' ?></td>
</tr><?php endforeach; ?></tbody></table>
</div></div></div>

<div class="modal fade" id="modalCrear"><div class="modal-dialog"><div class="modal-content">
<form action="../../controllers/grupo_controller.php" method="POST"><input type="hidden" name="accion" value="crear">
<div class="modal-header"><h5 class="modal-title">Nuevo Grupo</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<div class="mb-2"><label>Ciclo Escolar</label><select name="id_ciclo" class="form-select" required><?php foreach($ciclos as $c): ?><option value="<?= $c['id_ciclo'] ?>"><?= $c['nombre'] ?? $c['ciclo'] ?? $c['id_ciclo'] ?></option><?php endforeach; ?></select></div>
<div class="row"><div class="col-6 mb-2"><label>Grado</label><select name="grado" class="form-select" required><option value="1">1</option><option value="2">2</option><option value="3">3</option></select></div>
<div class="col-6 mb-2"><label>Grupo</label><input type="text" name="grupo" class="form-control" required maxlength="2" placeholder="A,B,C"></div></div>
<div class="mb-2"><label>Turno</label><select name="turno" class="form-select" required><option value="Matutino">Matutino</option><option value="Vespertino">Vespertino</option></select></div>
<div class="mb-2"><label>Tutor / Profesor</label><select name="id_profesor" class="form-select"><option value="">-- Sin asignar --</option><?php foreach($profesores as $p): ?><option value="<?= $p['id_usuario'] ?>"><?= $p['nombre'] ?></option><?php endforeach; ?></select></div>
<div class="row"><div class="col-6"><label>Capacidad</label><input type="number" name="capacidad" class="form-control" value="50"></div><div class="col-6"><label>Ciclo texto</label><input type="text" name="ciclo_escolar" class="form-control" value="2025-2026"></div></div>
</div>
<div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancelar</button><button class="btn btn-primary" type="submit">Crear Grupo</button></div>
</form></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>