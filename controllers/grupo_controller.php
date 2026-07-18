<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../views/login.php"); exit();
}
require_once '../config/db.php';
$conn = (new Database())->getConnection();
$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if($accion == 'crear'){
    $id_ciclo = $_POST['id_ciclo'];
    $grado = $_POST['grado'];
    $grupo = trim(strtoupper($_POST['grupo'])); // A, B, C
    $turno = $_POST['turno'];
    $id_profesor = $_POST['id_profesor'] ?: NULL;
    $id_tutor = $id_profesor; // guardamos el mismo en las dos columnas
    $capacidad = $_POST['capacidad'] ?? 50;
    $ciclo_escolar = $_POST['ciclo_escolar'] ?? '2025-2026';

    $sql = "INSERT INTO grupos (id_ciclo, grado, id_tutor, grupo, turno, id_profesor, capacidad, ciclo_escolar, activo) VALUES (?,?,?,?,?,?,?,?,1)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id_ciclo, $grado, $id_tutor, $grupo, $turno, $id_profesor, $capacidad, $ciclo_escolar]);

    header("Location: ../views/admin/gestion_grupos.php?msg=Grupo $grado°$grupo creado correctamente");
    exit();
}

if($accion == 'toggle'){
    $id = $_GET['id'];
    $conn->prepare("UPDATE grupos SET activo = NOT activo WHERE id_grupo = ?")->execute([$id]);
    header("Location: ../views/admin/gestion_grupos.php?msg=Estado cambiado");
    exit();
}
?>