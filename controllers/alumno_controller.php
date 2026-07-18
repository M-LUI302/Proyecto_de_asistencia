<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../views/login.php"); exit();
}
require_once '../config/db.php';
$conn = (new Database())->getConnection();
$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if($accion == 'crear'){
    $matricula = trim($_POST['matricula']);
    $nombre = trim($_POST['nombre']);
    $ap_paterno = trim($_POST['apellido_paterno']);
    $ap_materno = trim($_POST['apellido_materno']);
    $id_grupo = $_POST['id_grupo'];
    $sexo = $_POST['sexo'] ?? NULL;
    $fecha_nac = $_POST['fecha_nacimiento'] ?: NULL;

    // Intenta con estructura completa
    try {
        $sql = "INSERT INTO alumnos (matricula, nombre, apellido_paterno, apellido_materno, id_grupo, sexo, fecha_nacimiento, activo) VALUES (?,?,?,?,?,?,?,1)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$matricula, $nombre, $ap_paterno, $ap_materno, $id_grupo, $sexo, $fecha_nac]);
    } catch(Exception $e){
        // Fallback si tu tabla es más simple (solo nombre y grupo)
        try {
            $sql = "INSERT INTO alumnos (matricula, nombre, id_grupo, activo) VALUES (?,?,?,1)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$matricula, $nombre.' '.$ap_paterno.' '.$ap_materno, $id_grupo]);
        } catch(Exception $e2){
            die("Error en BD: ".$e2->getMessage());
        }
    }
    header("Location: ../views/admin/gestion_alumnos.php?msg=Alumno $nombre creado");
    exit();
}

if($accion == 'toggle'){
    $id = $_GET['id'];
    $conn->prepare("UPDATE alumnos SET activo = NOT activo WHERE id_alumno = ?")->execute([$id]);
    header("Location: ../views/admin/gestion_alumnos.php?msg=Estado cambiado");
    exit();
}
?>