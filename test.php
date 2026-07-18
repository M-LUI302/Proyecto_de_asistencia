<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "1. PHP funciona<br>";

require_once 'config/db.php';
$db = new Database();
$conn = $db->getConnection();

if($conn){
    echo "2. Conexion a BD OK<br>";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM usuarios");
    $total = $stmt->fetchColumn();
    echo "3. Usuarios en BD: " . $total . "<br>";
    echo "TODO BIEN. El problema es tu index.php o login.php";
} else {
    echo "ERROR: No conecta a BD";
}
?>