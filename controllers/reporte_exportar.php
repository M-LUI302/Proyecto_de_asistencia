<?php
session_start();
require_once '../config/db.php';
$conn = (new Database())->getConnection();

$grupo = $_GET['grupo'] ?? '';
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fin = $_GET['fin'] ?? date('Y-m-d');
$estado = $_GET['estado'] ?? '';

$where = "WHERE ass.fecha BETWEEN ? AND ?";
$params = [$inicio, $fin];
if($grupo){ $where .= " AND ass.id_grupo = ?"; $params[] = $grupo; }
if($estado){ $where .= " AND ass.estado = ?"; $params[] = $estado; }

$stmt = $conn->prepare("SELECT g.grado, g.grupo, a.matricula, CONCAT(a.apellido_paterno,' ',a.nombre) as alumno, ass.fecha, ass.estado, m.nombre as materia FROM asistencias ass JOIN alumnos a ON ass.id_alumno=a.id_alumno JOIN grupos g ON ass.id_grupo=g.id_grupo LEFT JOIN materias m ON ass.id_materia=m.id_materia $where ORDER BY ass.fecha DESC");
$stmt->execute($params);
$datos = $stmt->fetchAll();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_{$inicio}_al_{$fin}.xls");
echo "<table border=1><tr><th>Fecha</th><th>Grupo</th><th>Matricula</th><th>Alumno</th><th>Materia</th><th>Estado</th></tr>";
foreach($datos as $d){
    echo "<tr><td>{$d['fecha']}</td><td>{$d['grado']}°{$d['grupo']}</td><td>{$d['matricula']}</td><td>{$d['alumno']}</td><td>{$d['materia']}</td><td>{$d['estado']}</td></tr>";
}
echo "</table>";
?>