<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Administrador') {
    header("Location: ../login.php");
    exit();
}
// Función para bitácora RNF-11
function registrarBitacora($conn, $accion, $tabla = null, $id_registro = null, $datos_nuevos = null) {
    $sql = "INSERT INTO bitacora (id_usuario, accion, tabla_afectada, id_registro, datos_nuevos, ip) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$_SESSION['id_usuario'], $accion, $tabla, $id_registro, json_encode($datos_nuevos), $_SERVER['REMOTE_ADDR']]);
}
?>