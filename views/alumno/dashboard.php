<?php
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 'Alumno'){ header("Location: ../login.php?error=Acceso denegado"); exit(); }
require_once '../../config/db.php';
$conn = (new Database())->getConnection();

$id_alumno = $_SESSION['id_alumno'];

// Traemos solo al alumno, sin asumir nombres de columnas de grupos
$alumno = $conn->prepare("SELECT * FROM alumnos WHERE id_alumno=?");
$alumno->execute([$id_alumno]);
$a = $alumno->fetch(PDO::FETCH_ASSOC);

if(!$a){ die("No se encontró alumno con id $id_alumno"); }

// Intentamos sacar el nombre del grupo si existe, si no, no pasa nada
$grupo_nombre = "Sin grupo";
$grado = "";
try{
    $gq = $conn->prepare("SELECT * FROM grupos WHERE id_grupo=?");
    $gq->execute([$a['id_grupo']]);
    $g = $gq->fetch(PDO::FETCH_ASSOC);
    if($g){
        $grupo_nombre = $g['nombre'] ?? $g['nombre_grupo'] ?? $g['grupo'] ?? $g['descripcion'] ?? "Grupo ".$g['id_grupo'];
        $grado = $g['grado'] ?? "";
    }
}catch(Exception $e){}

$stats = $conn->prepare("SELECT 
 COUNT(*) as total,
 SUM(CASE WHEN estado='Presente' THEN 1 ELSE 0 END) as presentes,
 SUM(CASE WHEN estado='Falta' THEN 1 ELSE 0 END) as faltas,
 SUM(CASE WHEN estado='Retardo' THEN 1 ELSE 0 END) as retardos
 FROM asistencias WHERE id_alumno=?");
$stats->execute([$id_alumno]);
$s = $stats->fetch(PDO::FETCH_ASSOC);

$historial = $conn->prepare("SELECT * FROM asistencias WHERE id_alumno=? ORDER BY fecha DESC LIMIT 30");
$historial->execute([$id_alumno]);
$historial = $historial->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Asistencia - Alumno</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary"><div class="container"><span class="navbar-brand"><i class="bi bi-person-circle me-2"></i> <?= $_SESSION['nombre'] ?> - <?= $a['matricula'] ?? '' ?></span><a href="../../controllers/logout.php" class="btn btn-outline-light btn-sm">Salir</a></div></nav>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body text-center">
    <h4><?= ($a['nombre'] ?? '').' '.($a['apellido_paterno'] ?? $a['apellido_p'] ?? '') ?></h4>
    <p class="text-muted"><?= $grupo_nombre ?> <?= $grado ?></p>
    <span class="badge bg-success"><?= $a['matricula'] ?? '' ?></span></div></div>
      <div class="row mt-3">
        <div class="col-6"><div class="card text-center border-0 bg-success text-white"><div class="card-body"><h3><?= $s['presentes'] ?? 0 ?></h3><small>Presente</small></div></div></div>
        <div class="col-6"><div class="card text-center border-0 bg-danger text-white"><div class="card-body"><h3><?= $s['faltas'] ?? 0 ?></h3><small>Faltas</small></div></div></div>
        <div class="col-6 mt-2"><div class="card text-center border-0 bg-warning"><div class="card-body"><h3><?= $s['retardos'] ?? 0 ?></h3><small>Retardos</small></div></div></div>
        <div class="col-6 mt-2"><div class="card text-center border-0 bg-primary text-white"><div class="card-body"><h3><?= $s['total'] ?? 0 ?></h3><small>Total días</small></div></div></div>
      </div>
      <?php $porc = ($s['total']??0)>0 ? round($s['presentes']/$s['total']*100) : 100; ?>
      <div class="card mt-3"><div class="card-body"><small>Mi % de Asistencia</small><div class="progress mt-1"><div class="progress-bar <?= $porc<80?'bg-danger':($porc<90?'bg-warning':'bg-success') ?>" style="width: <?= $porc ?>%"><?= $porc ?>%</div></div><?php if($porc<80) echo "<small class='text-danger'>⚠️ Estás en riesgo por faltas</small>"; ?></div></div>
    </div>
    <div class="col-md-8"><div class="card shadow-sm"><div class="card-header bg-white fw-bold"><i class="bi bi-clock-history me-2"></i>Mi historial de asistencia (últimos 30 días)</div><div class="table-responsive"><table class="table table-sm mb-0"><tr><th>Fecha</th><th>Estado</th></tr>
    <?php foreach($historial as $h): ?>
    <tr><td><?= $h['fecha'] ?></td><td><span class="badge bg-<?= $h['estado']=='Presente'?'success':($h['estado']=='Falta'?'danger':'warning') ?>"><?= $h['estado'] ?></span></td></tr>
    <?php endforeach; ?>
    <?php if(($s['total']??0)==0) echo "<tr><td colspan=3 class='text-center text-muted p-4'>Aún no tienes asistencias registradas</td></tr>"; ?>
    </table></div></div></div>
  </div>
</div>
</body></html>