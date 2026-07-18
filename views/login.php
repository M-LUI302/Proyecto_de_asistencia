<?php
session_start();
if (isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] == 'Administrador') { header("Location: admin/dashboard.php"); exit(); }
    if ($_SESSION['rol'] == 'Profesor') { header("Location: profesor/dashboard.php"); exit(); }
    if ($_SESSION['rol'] == 'Alumno') { header("Location: alumno/dashboard.php"); exit(); }
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema de Asistencia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f0f2f5; min-height: 100vh; display: flex; align-items: center; }
.login-container { max-width: 1000px; margin: auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,.15); }
.left-panel { background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%); color: white; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; }
.right-panel { padding: 50px 40px; }
.btn-primary { background: #0d47a1; border: none; padding: 12px; }
.btn-primary:hover { background: #0a3a84; }
.form-control { padding: 12px 15px; border-radius: 10px; }
.logo { width: 90px; height: 90px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 45px; color: #0d47a1; margin-bottom: 20px; }
</style>
</head>
<body>
<div class="container">
<div class="row login-container">
    <!-- IZQUIERDA -->
    <div class="col-md-6 left-panel">
        <div class="logo"><i class="bi bi-mortarboard-fill"></i></div>
        <h2 class="fw-bold">Institución</h2>
        <h5 class="mb-4">El Oro</h5>
        <p class="opacity-75">Sistema de información para el control de Asistencia Escolar</p>
        <hr class="my-4 opacity-25">
        <div class="d-flex mb-3"><i class="bi bi-check-circle-fill me-3 fs-5"></i><div><strong>Control en tiempo real</strong><br><small class="opacity-75">Profesores pasan lista desde su celular</small></div></div>
        <div class="d-flex mb-3"><i class="bi bi-check-circle-fill me-3 fs-5"></i><div><strong>Reportes</strong><br><small class="opacity-75">Boletas y concentrados mensuales listos</small></div></div>
        <div class="d-flex"><i class="bi bi-check-circle-fill me-3 fs-5"></i><div><strong>Alertas de faltas</strong><br><small class="opacity-75">Identifica alumnos en riesgo</small></div></div>
        <div class="mt-5"><small class="opacity-50">Ciclo 2024-2025 | v2.0</small></div>
    </div>

    <!-- DERECHA -->
    <div class="col-md-6 right-panel">
        <div class="text-end mb-2"><small class="text-muted">Sistema de Asistencia</small></div>
        <h3 class="fw-bold mb-1">Bienvenido</h3>
        <p class="text-muted mb-4">Ingresa con tu cuenta institucional</p>

        <?php if($error): ?>
        <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="../controllers/login_controller.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Correo / Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                    <input type="text" name="correo" class="form-control" required placeholder="Matrícula o correo">
<small class="text-muted">Alumnos: solo matrícula (Ej: A20240012) | Profesores y/o administrador: con correo</small>
                </div>
            </div> <!-- ESTE CIERRE ERA EL QUE TE FALTABA -->

            <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check"><input class="form-check-input" type="checkbox"><label class="form-check-label small">Recordarme</label></div>
                <a href="#" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold">
                <i class="bi bi-box-arrow-in-right me-2"></i> INGRESAR AL SISTEMA
            </button>
        </form>

        <div class="mt-4 p-3 bg-light rounded-3">
            <small class="fw-bold">Para uso exclusivo solo a: </small><br>
            <small>👑 Administrador<br>👨‍🏫 Profesores <br>👨‍🏫 Alumnos</small>
        </div>

        <div class="text-center mt-4"><small class="text-muted">© 2026 Desarrollado para control escolar</small></div>
    </div>
</div>
</div>
</body>
</html>