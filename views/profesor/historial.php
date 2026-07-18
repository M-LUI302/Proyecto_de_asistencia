<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Profesor') { header("Location: ../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();
$id_prof = $_SESSION['id_usuario'];

$id_grupo = $_GET['grupo'] ?? 0;
$fecha_inicio = $_GET['inicio'] ?? date('Y-m-01');
$fecha_fin = $_GET['fin'] ?? date('Y-m-d');

$grupos = $conn->prepare("SELECT * FROM grupos WHERE id_profesor=? OR id_tutor=?");
$grupos->execute([$id_prof, $id_prof]);
$grupos = $grupos->fetchAll();

$alumnos = [];
$asistencias = [];
if($id_grupo){
    $alumnos = $conn->prepare("SELECT * FROM alumnos WHERE id_grupo=? AND activo=1 ORDER BY apellido_paterno");
    $alumnos->execute([$id_grupo]); $alumnos=$alumnos->fetchAll();
    
    $stmt = $conn->prepare("SELECT a.matricula, CONCAT(a.apellido_paterno,' ',a.nombre) as alumno, ass.fecha, ass.estado, m.nombre as materia FROM asistencias ass JOIN alumnos a ON ass.id_alumno=a.id_alumno LEFT JOIN materias m ON ass.id_materia=m.id_materia WHERE ass.id_grupo=? AND ass.fecha BETWEEN ? AND ? ORDER BY ass.fecha DESC, a.apellido_paterno");
    $stmt->execute([$id_grupo, $fecha_inicio, $fecha_fin]);
    $asistencias = $stmt->fetchAll();
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Historial</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar bg-white shadow-sm"><div class="container-fluid"><a href="dashboard.php" class="btn btn-outline-primary btn-sm">← Dashboard</a><span class="fw-bold">Historial de Asistencias</span><span></span></div></nav>
<div class="container mt-3">
<div class="card mb-3"><div class="card-body"><form method="GET" class="row g-2"><div class="col-md-3"><select name="grupo" class="form-select"><option value="">Selecciona grupo</option><?php foreach($grupos as $g): ?><option value="<?= $g['id_grupo'] ?>" <?= $id_grupo==$g['id_grupo']?'selected':'' ?>><?= $g['grado'] ?>°<?= $g['grupo'] ?></option><?php endforeach; ?></select></div><div class="col-md-3"><input type="date" name="inicio" value="<?= $fecha_inicio ?>" class="form-control"></div><div class="col-md-3"><input type="date" name="fin" value="<?= $fecha_fin ?>" class="form-control"></div><div class="col-md-3"><button class="btn btn-dark w-100">Filtrar</button></div></form></div></div>

<?php if($id_grupo): ?>
<div class="card"><div class="card-body p-0"><table class="table table-sm table-striped mb-0"><thead class="table-dark"><tr><th>Fecha</th><th>Matrícula</th><th>Alumno</th><th>Materia</th><th>Estado</th></tr></thead><tbody>
<?php foreach($asistencias as $as): ?>
<tr><td><?= $as['fecha'] ?></td><td><?= $as['matricula'] ?></td><td><?= $as['alumno'] ?></td><td><?= $as['materia'] ?></td><td><span class="badge bg-<?= $as['estado']=='Presente'?'success':($as['estado']=='Falta'?'danger':'warning') ?>"><?= $as['estado'] ?></span></td></tr>
<?php endforeach; ?>
<?php if(empty($asistencias)): ?><tr><td colspan="5" class="text-center p-3">No hay registros en ese rango</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php endif; ?>
</div>
</body></html>