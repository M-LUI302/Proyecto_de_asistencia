<?php
session_start();

// Validar que sea admin RNF-02
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../login.php");
    exit();
}

require_once '../../config/db.php';

$database = new Database();
$conn = $database->getConnection();

// Contar usuarios para el dashboard
$stmt = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'Profesor'");
$total_profes = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'Administrador'");
$total_admins = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand">Administrador</span>
            <div>
                <span class="text-white me-3">Hola, <?= $_SESSION['nombre'] ?></span>
                <a href="../../controllers/logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Panel de Administración</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Profesores</h5>
                        <p class="card-text fs-2"><?= $total_profes ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Administradores</h5>
                        <p class="card-text fs-2"><?= $total_admins ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="gestion_usuarios.php" class="btn btn-primary">Gestionar Usuarios</a>
            <a href="gestion_grupos.php" class="btn btn-secondary">Gestionar Grupos</a>
            <a href="gestion_alumnos.php" class="btn btn-primary">Gestionar Alumnos</a>
        </div>
        <!-- REPORTES -->
<div class="card shadow-sm mt-4">
<div class="card-header bg-dark text-white">📊 Módulo de Reportes</div>
<div class="card-body row g-2">
  <div class="col-md-4">
    <a href="reportes.php" class="btn btn-outline-primary w-100 p-3">
      <strong>📋 Reporte General</strong><br>
      <small>Por grupo, fecha, estado + Gráfica</small>
    </a>
  </div>
  <div class="col-md-4">
    <a href="reporte_alumno.php" class="btn btn-outline-danger w-100 p-3">
      <strong>🧒 Boleta por Alumno</strong><br>
      <small>Faltas individuales para padres</small>
    </a>
  </div>
  <div class="col-md-4">
    <a href="reporte_mensual.php" class="btn btn-outline-success w-100 p-3">
      <strong>📅 Concentrado Mensual</strong><br>
      <small>Tabla de 1-31 por grupo</small>
    </a>
  </div>
</div>
</div>
    </div>
</body>
</html>