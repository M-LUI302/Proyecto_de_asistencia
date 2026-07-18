<?php
session_start();
require_once '../../config/db.php';
$conn = (new Database())->getConnection();
$grupos = $conn->query("SELECT * FROM grupos WHERE activo=1")->fetchAll();
$id_grupo = $_GET['grupo']?? ($grupos[0]['id_grupo']?? 0);
$mes = $_GET['mes']?? date('m');
$anio = $_GET['anio']?? date('Y');

$alumnos = $conn->prepare("SELECT * FROM alumnos WHERE id_grupo=? AND activo=1 ORDER BY apellido_paterno");
$alumnos->execute([$id_grupo]); $alumnos=$alumnos->fetchAll();

$dias_mes = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Concentrado Mensual</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><style>@media print{.no-print{display:none} table{font-size:10px} }</style></head>
<body>
<nav class="navbar bg-dark navbar-dark no-print"><div class="container-fluid"><a href="reportes.php" class="navbar-brand">← Reportes</a><span class="text-white">Concentrado Mensual</span></div></nav>
<div class="container-fluid mt-2">
<div class="card no-print mb-2"><div class="card-body"><form class="row g-2"><div class="col-md-3"><select name="grupo" class="form-select"><?php foreach($grupos as $g):?><option value="<?= $g['id_grupo']?>" <?= $id_grupo==$g['id_grupo']?'selected':''?>><?= $g['grado']?>°<?= $g['grupo']?></option><?php endforeach;?></select></div><div class="col-md-2"><select name="mes" class="form-select"><?php for($m=1;$m<=12;$m++):?><option value="<?= $m?>" <?= $mes==$m?'selected':''?>><?= $m?></option><?php endfor;?></select></div><div class="col-md-2"><input type="number" name="anio" value="<?= $anio?>" class="form-control"></div><div class="col-md-3"><button class="btn btn-primary w-100">Generar</button></div><div class="col-md-2"><button type="button" onclick="window.print()" class="btn btn-success w-100">Imprimir / PDF</button></div></form></div></div>

<div class="card"><div class="card-body p-1" style="overflow:auto"><h5 class="text-center">Concentrado de Asistencia - <?= $mes?>/<?= $anio?> - Grupo: <?= $id_grupo?></h5><table class="table table-bordered table-sm text-center"><thead class="table-dark"><tr><th>Alumno</th><?php for($d=1;$d<=$dias_mes;$d++):?><th style="width:25px"><?= $d?></th><?php endfor;?><th>F</th><th>R</th></tr></thead><tbody>
<?php foreach($alumnos as $a):
$asist = $conn->prepare("SELECT DAY(fecha) as dia, estado FROM asistencias WHERE id_alumno=? AND MONTH(fecha)=? AND YEAR(fecha)=?");
$asist->execute([$a['id_alumno'],$mes,$anio]);
$map=[]; foreach($asist->fetchAll() as $r){ $map[$r['dia']]=$r['estado']; }
$f=0;$r=0;
?>
<tr><td class="text-start" style="white-space:nowrap"><?= $a['apellido_paterno']?> <?= $a['nombre']?></td>
<?php for($d=1;$d<=$dias_mes;$d++): $e=$map[$d]??''; if($e=='Falta')$f++; if($e=='Retardo')$r++;?>
<td class="<?= $e=='Falta'?'bg-danger text-white':($e=='Retardo'?'bg-warning':'')?>"><?= $e? substr($e,0,1) : ''?></td>
<?php endfor;?>
<td class="fw-bold"><?= $f?></td><td><?= $r?></td></tr>
<?php endforeach;?>
</tbody></table></div></div>
</div>
</body></html>