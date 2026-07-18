<?php
session_start();
require_once '../config/db.php';
$conn = (new Database())->getConnection();

$input = trim($_POST['correo'] ?? '');
$pass = trim($_POST['password'] ?? '');

// Si NO trae @, es un alumno que solo puso la matrícula
if(strpos($input, '@') === false){
    $mat = strtoupper($input); // la matrícula
    // Buscamos qué correo real tiene ese alumno
    $q = $conn->prepare("SELECT correo FROM usuarios WHERE id_alumno IN (SELECT id_alumno FROM alumnos WHERE matricula=?) LIMIT 1");
    $q->execute([$mat]);
    $f = $q->fetch(PDO::FETCH_ASSOC);
    if($f){
        $correo = $f['correo']; // ya encontramos el correo completo
    } else {
        // fallback por si tu correo no sigue la regla de id_alumno
        $correo = $mat . "@alumno.com.mx";
    }
} else {
    $correo = $input;
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ? LIMIT 1");
$stmt->execute([$correo]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if($u){
    $dbPass = $u['password'] ?? $u['contrasena'] ?? '';
    if($pass == $dbPass || password_verify($pass, $dbPass)){
        $rol = trim($u['rol'] ?? '');
        if(empty($rol) && !empty($u['id_alumno'])){ $rol = 'Alumno'; }
        if(empty($rol)){ $rol = 'Alumno'; }
        $_SESSION['id_usuario'] = $u['id_usuario'];
        $_SESSION['nombre'] = $u['nombre'];
        $_SESSION['rol'] = $rol;
        $_SESSION['correo'] = $u['correo'];
        $_SESSION['id_alumno'] = $u['id_alumno'] ?? null;
        if($rol == 'Administrador') header("Location: ../views/admin/dashboard.php");
        elseif($rol == 'Profesor') header("Location: ../views/profesor/dashboard.php");
        else header("Location: ../views/alumno/dashboard.php");
        exit();
    }
}
header("Location: ../views/login.php?error=Usuario o contraseña incorrectos");
exit();
?>