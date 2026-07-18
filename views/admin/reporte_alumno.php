<?php
session_start();
if ($_SESSION['rol']!== 'Administrador') { header("Location:../login.php"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$id_alumno = $_GET['alumno']?? 0;
$inicio = $_GET['inicio']?? date('Y-m-01');
$fin = $_GET['fin']?? date('Y-m-d');

$alumnos = $conn->query("SELECT a.id_alumno, a.matricula, CONCAT(a.apellido_paterno,' ',a.nombre) as nombre, CONCAT(g.grado,'°',g.grupo) as grupo FROM alumnos a JOIN grupos g ON a.id_grupo=g.id_grupo WHERE a.activo=1 ORDER BY a.apellido_paterno")->fetchAll();

$detalle = [];
$totales = ['Presente'=>0,'Falta'=>0,'Retardo'=>0,'Justificado'=>0];
if($id_alumno){
    $stmt = $conn->prepare("SELECT fecha, estado, m.nombre as materia FROM asistencias ass LEFT JOIN materias m ON ass.id_materia=m.id_materia WHERE id_alumno=? AND fecha BETWEEN? AND? ORDER BY fecha DESC");
    $stmt->execute([$id_alumno,$inicio,$fin]); $detalle=$stmt->fetchAll();
    foreach($detalle as $d){ $totales[$d['estado']]++; }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Boleta Alumno</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar bg-dark navbar-dark"><div class="container-fluid"><a href="reportes.php" class="navbar-brand">← Reportes</a><span class="text-white">Boleta Individual</span></div></nav>
<div class="container mt-3">
<div class="card mb-3"><div class="card-body"><form class="row g-2"><div class="col-md-4"><select name="alumno" class="form-select" required><option value="">Selecciona alumno</option><?php foreach($alumnos as $a):?><option value="<?= $a['id_alumno']?>" <?= $id_alumno==$a['id_alumno']?'selected':''?>><?= $a['matricula']?> - <?= $a['nombre']?> (<?= $a['grupo']?>)</option><?php endforeach;?></select></div><div class="col-md-3"><input type="date" name="inicio" value="<?= $inicio?>" class="form-control"></div><div class="col-md-3"><input type="date" name="fin" value="<?= $fin?>" class="form-control"></div><div class="col-md-2"><button class="btn btn-primary w-100">Ver</button></div></form></div></div>

<?php if($id_alumno && $detalle):?>
<div class="row"><div class="col-md-8"><div class="card"><div class="card-header">Historial del <?= $inicio?> al <?= $fin?></div><div class="card-body p-0"><table class="table table-sm mb-0"><thead><tr><th>Fecha</th><th>Materia</th><th>Estado</th></tr></thead><tbody><?php foreach($detalle as $d):?><tr><td><?= $d['fecha']?></td><td><?= $d['materia']?></td><td><span class="badge bg-<?= $d['estado']=='Falta'?'danger':'success'?>"><?= $d['estado']?></span></td></tr><?php endforeach;?></tbody></table></div></div></div>
<div class="col-md-4"><div class="card text-center"><div class="card-body"><h5>Resumen</h5><h2 class="text-danger"><?= $totales['Falta']?> Faltas</h2><hr><p>Presente: <?= $totales['Presente']?></p><p>Retardo: <?= $totales['Retardo']?></p><p>Justificado: <?= $totales['Justificado']?></p><p><strong>Total registros: <?= count($detalle)?></strong></p><button onclick="window.print()" class="btn btn-dark w-100 mt-2">Imprimir Boleta</button></div></div></div></div>
<?php endif;?>
</div>
</body></html>