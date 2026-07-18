<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../views/login.php"); exit(); }
require_once '../config/db.php';
$conn = (new Database())->getConnection();

$accion = $_POST['accion'] ?? '';

if($accion == 'guardar'){
    $id_grupo = $_POST['id_grupo'];
    $id_materia = $_POST['id_materia'] ?: NULL;
    $fecha = $_POST['fecha'];
    $id_profesor = $_SESSION['id_usuario'];
    $asistencias = $_POST['estado']; // array [id_alumno => estado]

    foreach($asistencias as $id_alumno => $estado){
        // INSERT o UPDATE si ya existe
        $sql = "INSERT INTO asistencias (id_alumno, id_grupo, id_materia, id_profesor, fecha, estado) 
                VALUES (?,?,?,?,?,?)
                ON DUPLICATE KEY UPDATE estado = VALUES(estado), id_profesor = VALUES(id_profesor)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_alumno, $id_grupo, $id_materia, $id_profesor, $fecha, $estado]);
    }

    header("Location: ../views/profesor/pasar_lista.php?grupo=$id_grupo&fecha=$fecha&msg=Lista guardada correctamente");
    exit();
}
?>