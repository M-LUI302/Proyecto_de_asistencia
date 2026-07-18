<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') { header("Location: ../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$grupos = $conn->query("SELECT id_grupo, grado, grupo, turno FROM grupos WHERE activo=1 ORDER BY grado, grupo")->fetchAll();

$filtro_grupo = $_GET['grupo'] ?? '';
$filtro_inicio = $_GET['inicio'] ?? date('Y-m-01');
$filtro_fin = $_GET['fin'] ?? date('Y-m-d');
$filtro_estado = $_GET['estado'] ?? '';

$where = "WHERE ass.fecha BETWEEN ? AND ?";
$params = [$filtro_inicio, $filtro_fin];
if($filtro_grupo){ $where .= " AND ass.id_grupo = ?"; $params[] = $filtro_grupo; }
if($filtro_estado){ $where .= " AND ass.estado = ?"; $params[] = $filtro_estado; }

$datos = $conn->prepare("SELECT g.grado, g.grupo, g.turno, a.matricula, CONCAT(a.apellido_paterno,' ',a.apellido_materno,' ',a.nombre) as alumno, ass.fecha, ass.estado, m.nombre as materia, u.nombre as profesor FROM asistencias ass JOIN alumnos a ON ass.id_alumno=a.id_alumno JOIN grupos g ON ass.id_grupo=g.id_grupo LEFT JOIN materias m ON ass.id_materia=m.id_materia JOIN usuarios u ON ass.id_profesor=u.id_usuario $where ORDER BY ass.fecha DESC");
$datos->execute($params);
$datos = $datos->fetchAll();

// Estadísticas para gráfica
$stats = $conn->prepare("SELECT estado, COUNT(*) as total FROM asistencias ass $where GROUP BY estado");
$stats->execute($params);
$stats = $stats->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Reportes</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark"><div class="container-fluid"><a href="dashboard.php" class="navbar-brand">← Admin</a><span class="text-white">Módulo de Reportes</span></div></nav>
<div class="container-fluid mt-3">
<div class="card mb-3"><div class="card-body"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-2"><label>Grupo</label><select name="grupo" class="form-select"><option value="">Todos</option><?php foreach($grupos as $g): ?><option value="<?= $g['id_grupo'] ?>" <?= $filtro_grupo==$g['id_grupo']?'selected':'' ?>><?= $g['grado'] ?>°<?= $g['grupo'] ?>-<?= $g['turno'] ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label>Desde</label><input type="date" name="inicio" value="<?= $filtro_inicio ?>" class="form-control"></div>
<div class="col-md-2"><label>Hasta</label><input type="date" name="fin" value="<?= $filtro_fin ?>" class="form-control"></div>
<div class="col-md-2"><label>Estado</label><select name="estado" class="form-select"><option value="">Todos</option><option <?= $filtro_estado=='Falta'?'selected':'' ?>>Falta</option><option <?= $filtro_estado=='Presente'?'selected':'' ?>>Presente</option><option <?= $filtro_estado=='Retardo'?'selected':'' ?>>Retardo</option><option <?= $filtro_estado=='Justificado'?'selected':'' ?>>Justificado</option></select></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Filtrar</button></div>
<div class="col-md-2"><div class="btn-group w-100"><a href="../../controllers/reporte_exportar.php?tipo=excel&grupo=<?= $filtro_grupo ?>&inicio=<?= $filtro_inicio ?>&fin=<?= $filtro_fin ?>&estado=<?= $filtro_estado ?>" class="btn btn-success">Excel</a><a href="#" onclick="window.print()" class="btn btn-danger">PDF</a></div></div>
</form></div></div>

<div class="row"><div class="col-md-3"><div class="card"><div class="card-body"><h6 class="text-center">Resumen</h6><canvas id="grafica" height="200"></canvas><hr>
<?php foreach($stats as $s): ?><div class="d-flex justify-content-between"><span><?= $s['estado'] ?></span><strong><?= $s['total'] ?></strong></div><?php endforeach; ?>
<div class="d-flex justify-content-between border-top mt-2 pt-2"><strong>TOTAL</strong><strong><?= count($datos) ?></strong></div>
</div></div></div>
<div class="col-md-9"><div class="card"><div class="card-body p-0" style="max-height:650px; overflow:auto"><table class="table table-sm table-hover mb-0"><thead class="table-dark sticky-top"><tr><th>Fecha</th><th>Grupo</th><th>Matrícula</th><th>Alumno</th><th>Materia</th><th>Estado</th><th>Profesor</th></tr></thead><tbody>
<?php foreach($datos as $d): ?><tr><td><?= $d['fecha'] ?></td><td><?= $d['grado'] ?>°<?= $d['grupo'] ?></td><td><?= $d['matricula'] ?></td><td><?= $d['alumno'] ?></td><td><?= $d['materia'] ?></td><td><span class="badge bg-<?= $d['estado']=='Presente'?'success':($d['estado']=='Falta'?'danger':'warning') ?>"><?= $d['estado'] ?></span></td><td><?= $d['profesor'] ?></td></tr><?php endforeach; ?>
<?php if(empty($datos)): ?><tr><td colspan="7" class="text-center p-4">No hay datos</td></tr><?php endif; ?>
</tbody></table></div></div></div></div>
</div>
<script>
const ctx = document.getElementById('grafica');
new Chart(ctx, { type: 'doughnut', data: { labels: [<?php foreach($stats as $s) echo "'".$s['estado']."',"; ?>], datasets: [{ data: [<?php foreach($stats as $s) echo $s['total'].","; ?>], backgroundColor: ['#198754','#dc3545','#ffc107','#0dcaf0'] }] }, options: { plugins: { legend: { position: 'bottom' } } } });
</script>
</body></html>