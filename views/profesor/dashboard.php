<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Profesor') { 
    header("Location: ../login.php"); exit(); 
}
require_once '../../config/db.php';
$conn = (new Database())->getConnection();
$id_prof = $_SESSION['id_usuario'];
$hoy = date('Y-m-d');

// Grupos donde es tutor o profesor
$stmt = $conn->prepare("
    SELECT g.*, 
    (SELECT COUNT(*) FROM alumnos a WHERE a.id_grupo = g.id_grupo AND a.activo=1) as total_alumnos,
    (SELECT COUNT(*) FROM materias m WHERE m.id_grupo = g.id_grupo) as total_materias,
    (SELECT COUNT(*) FROM asistencias ass WHERE ass.id_grupo = g.id_grupo AND ass.fecha = ?) as lista_hoy
    FROM grupos g 
    WHERE (g.id_profesor = ? OR g.id_tutor = ?) AND g.activo=1
    ORDER BY g.grado, g.grupo
");
$stmt->execute([$hoy, $id_prof, $id_prof]);
$grupos = $stmt->fetchAll();

// Estadísticas rápidas del profesor
$total_alumnos_prof = $conn->prepare("SELECT COUNT(*) FROM alumnos a JOIN grupos g ON a.id_grupo=g.id_grupo WHERE (g.id_profesor=? OR g.id_tutor=?) AND a.activo=1");
$total_alumnos_prof->execute([$id_prof, $id_prof]);
$total_alumnos_prof = $total_alumnos_prof->fetchColumn();

$total_faltas_hoy = $conn->prepare("SELECT COUNT(*) FROM asistencias WHERE id_profesor=? AND fecha=? AND estado='Falta'");
$total_faltas_hoy->execute([$id_prof, $hoy]);
$total_faltas_hoy = $total_faltas_hoy->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Profesor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
.card-grupo:hover{ transform: translateY(-3px); transition: .2s; box-shadow: 0 5px 15px rgba(0,0,0,.15)!important; }
</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary shadow">
  <div class="container-fluid">
    <span class="navbar-brand"><i class="bi bi-person-workspace"></i> Panel Profesor - <?= $_SESSION['nombre'] ?></span>
    <div>
      <span class="text-white me-3"><?= date('d/m/Y') ?></span>
      <a href="../../controllers/logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <!-- TARJETAS SUPERIORES -->
    <div class="row mb-4">
        <div class="col-md-4"><div class="card bg-primary text-white"><div class="card-body"><h5><i class="bi bi-people"></i> Mis Alumnos</h5><h2><?= $total_alumnos_prof ?></h2></div></div></div>
        <div class="col-md-4"><div class="card bg-success text-white"><div class="card-body"><h5><i class="bi bi-collection"></i> Mis Grupos</h5><h2><?= count($grupos) ?></h2></div></div></div>
        <div class="col-md-4"><div class="card bg-danger text-white"><div class="card-body"><h5><i class="bi bi-exclamation-circle"></i> Faltas Hoy</h5><h2><?= $total_faltas_hoy ?></h2></div></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Mis Grupos Asignados</h3>
        <a href="historial.php" class="btn btn-outline-dark btn-sm"><i class="bi bi-clock-history"></i> Ver todo mi historial</a>
    </div>

    <div class="row">
    <?php foreach($grupos as $g): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow-sm card-grupo h-100">
                <div class="card-header bg-white d-flex justify-content-between">
                    <strong style="font-size:1.3rem"><?= $g['grado'] ?>°<?= $g['grupo'] ?> - <?= $g['turno'] ?></strong>
                    <?php if($g['lista_hoy']>0): ?><span class="badge bg-success">Lista de hoy tomada</span>
                    <?php else: ?><span class="badge bg-warning text-dark">Falta lista hoy</span><?php endif; ?>
                </div>
                <div class="card-body">
                    <p class="mb-1"><i class="bi bi-people"></i> <strong><?= $g['total_alumnos'] ?></strong> alumnos</p>
                    <p class="mb-1"><i class="bi bi-book"></i> <?= $g['total_materias'] ?> materias asignadas</p>
                    <p class="mb-2 text-muted"><small><i class="bi bi-calendar"></i> <?= $g['ciclo_escolar'] ?> | Capacidad: <?= $g['capacidad'] ?></small></p>
                    
                    <div class="d-grid gap-2 mt-3">
                        <a href="pasar_lista.php?grupo=<?= $g['id_grupo'] ?>" class="btn btn-primary"><i class="bi bi-check2-square"></i> Pasar Lista Hoy</a>
                        <div class="row g-2">
                            <div class="col-6"><a href="pasar_lista.php?grupo=<?= $g['id_grupo'] ?>&fecha=<?= date('Y-m-d', strtotime('-1 day')) ?>" class="btn btn-outline-secondary w-100 btn-sm">Ayer</a></div>
                            <div class="col-6"><a href="historial.php?grupo=<?= $g['id_grupo'] ?>" class="btn btn-outline-dark w-100 btn-sm">Historial</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if(empty($grupos)): ?>
        <div class="col-12">
            <div class="alert alert-warning text-center p-5">
                <h4><i class="bi bi-exclamation-triangle"></i> No tienes grupos asignados</h4>
                <p>Pídele al administrador que te asigne como <b>tutor</b> o <b>profesor</b> en la tabla <b>grupos</b>.</p>
                <code>UPDATE grupos SET id_profesor = <?= $id_prof ?>, id_tutor = <?= $id_prof ?> WHERE id_grupo = 1</code>
            </div>
        </div>
    <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>