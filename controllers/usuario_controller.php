<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../views/login.php");
    exit();
}

require_once '../config/db.php';
$database = new Database();
$conn = $database->getConnection();

$accion = $_REQUEST['accion'] ?? '';

if ($accion == 'crear' && $_POST) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];
    $rol = $_POST['rol'];
    
    // Validar que no exista el correo RNF-01
    $check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $check->execute([$correo]);
    
    if ($check->rowCount() > 0) {
        header("Location: ../views/admin/gestion_usuarios.php?error=El correo ya está registrado");
        exit();
    }
    
    // Hashear contraseña RNF-01
    $contrasena_hash = password_hash($contrasena, PASSWORD_BCRYPT);
    
    $sql = "INSERT INTO usuarios (correo, contrasena_hash, nombre, rol, activo) VALUES (?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$correo, $contrasena_hash, $nombre, $rol])) {
        header("Location: ../views/admin/gestion_usuarios.php?msg=Usuario creado correctamente");
    } else {
        header("Location: ../views/admin/gestion_usuarios.php?error=Error al crear usuario");
    }
    exit();
}

if ($accion == 'toggle' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // No permitir desactivarse a sí mismo
    if ($id == $_SESSION['id_usuario']) {
        header("Location: ../views/admin/gestion_usuarios.php?error=No puedes desactivar tu propia cuenta");
        exit();
    }
    
    $sql = "UPDATE usuarios SET activo = NOT activo WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    
    header("Location: ../views/admin/gestion_usuarios.php?msg=Estado actualizado");
    exit();
}

header("Location: ../views/admin/gestion_usuarios.php");
?>