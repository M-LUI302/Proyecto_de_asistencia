<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Profesor') { header("Location: ../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$id_grupo = $_GET['grupo'] ?? 0;
$fecha = $_GET['fecha'] ?? date('Y-m-d');

$grupo = $conn->prepare("SELECT * FROM grupos WHERE id_grupo=?"); $grupo->execute([$id_grupo]); $grupo=$grupo->fetch();
$alumnos = $conn->prepare("SELECT * FROM alumnos WHERE id_grupo=? AND activo=1 ORDER BY apellido_paterno"); $alumnos->execute([$id_grupo]); $alumnos=$alumnos->fetchAll();
$materias = $conn->prepare("SELECT * FROM materias WHERE id_grupo=?"); $materias->execute([$id_grupo]); $materias=$materias->fetchAll();

$asist_previas = [];
$stmt = $conn->prepare("SELECT id_alumno, estado FROM asistencias WHERE id_grupo=? AND fecha=?");
$stmt->execute([$id_grupo, $fecha]);
foreach($stmt->fetchAll() as $r){ $asist_previas[$r['id_alumno']] = $r['estado']; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Pasar Lista</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<nav class="navbar navbar-dark bg-primary"><div class="container-fluid"><a href="dashboard.php" class="navbar-brand">← Volver</a><span class="navbar-text text-white"><?= $grupo['grado'] ?>°<?= $grupo['grupo'] ?> - <?= $fecha ?></span></div></nav>
<div class="container mt-3">
<?php if(isset($_GET['msg'])): ?><div class="alert alert-success"><?= $_GET['msg'] ?></div><?php endif; ?>
<?php if(empty($materias)): ?><div class="alert alert-warning">Este grupo no tiene materias. Ve a la BD y crea materias para el id_grupo=<?= $id_grupo ?></div><?php endif; ?>
<form action="../../controllers/asistencia_controller.php" method="POST">
<input type="hidden" name="accion" value="guardar">
<input type="hidden" name="id_grupo" value="<?= $id_grupo ?>">
<div class="card mb-3"><div class="card-body row">
<div class="col-md-4"><label>Fecha</label><input type="date" name="fecha" value="<?= $fecha ?>" class="form-control"></div>
<div class="col-md-4"><label>Materia</label><select name="id_materia" class="form-select" required><option value="">Selecciona...</option><?php foreach($materias as $m): ?><option value="<?= $m['id_materia'] ?>"><?= $m['nombre'] ?> (<?= $m['clave'] ?>)</option><?php endforeach; ?></select></div>
<div class="col-md-4 d-flex align-items-end"><button class="btn btn-success w-100">💾 Guardar Asistencia</button></div>
</div></div>

<div class="card"><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>Matrícula</th><th>Alumno</th><th>Presente</th><th>Falta</th><th>Retardo</th><th>Justif.</th></tr></thead><tbody>
<?php $c=1; foreach($alumnos as $a): $estado = $asist_previas[$a['id_alumno']] ?? 'Presente'; ?>
<tr>
<td><?= $c++ ?></td><td><?= $a['matricula'] ?></td><td><?= $a['apellido_paterno'] ?> <?= $a['apellido_materno'] ?> <?= $a['nombre'] ?></td>
<td><input type="radio" name="estado[<?= $a['id_alumno'] ?>]" value="Presente" <?= $estado=='Presente'?'checked':'' ?> class="form-check-input"></td>
<td><input type="radio" name="estado[<?= $a['id_alumno'] ?>]" value="Falta" <?= $estado=='Falta'?'checked':'' ?> class="form-check-input"></td>
<td><input type="radio" name="estado[<?= $a['id_alumno'] ?>]" value="Retardo" <?= $estado=='Retardo'?'checked':'' ?> class="form-check-input"></td>
<td><input type="radio" name="estado[<?= $a['id_alumno'] ?>]" value="Justificado" <?= $estado=='Justificado'?'checked':'' ?> class="form-check-input"></td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
</form>
</div>
</body></html>