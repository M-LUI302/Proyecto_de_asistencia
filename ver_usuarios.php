<?php
require_once 'config/db.php';
$conn = (new Database())->getConnection();

echo "<h2>Estructura de tu tabla usuarios:</h2>";
$cols = $conn->query("DESCRIBE usuarios")->fetchAll(PDO::FETCH_ASSOC);
echo "<table border=1 cellpadding=8><tr><th>Campo</th><th>Tipo</th></tr>";
foreach($cols as $c){ echo "<tr><td>{$c['Field']}</td><td>{$c['Type']}</td></tr>"; }
echo "</table>";

echo "<h2>Usuarios:</h2>";
$users = $conn->query("SELECT * FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>"; print_r($users); echo "</pre>";

echo "<hr><a href='ver_usuarios.php?fix=1' style='background:green;color:white;padding:12px 20px;text-decoration:none;border-radius:8px;font-weight:bold'>🔧 ARREGLAR TODO AHORA (CLIC AQUÍ)</a>";

if(isset($_GET['fix'])){
  // 1. Asegurar columna password existe
  $conn->exec("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS password VARCHAR(255) AFTER correo");
  $conn->exec("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS activo TINYINT(1) DEFAULT 1");
  
  // 2. Si existe contrasena, copiar a password
  $tieneContrasena = false;
  foreach($cols as $c){ if(strtolower($c['Field'])=='contrasena' || $c['Field']=='contraseña' || $c['Field']=='clave') $tieneContrasena = $c['Field']; }
  
  if($tieneContrasena){
    $conn->exec("UPDATE usuarios SET password = $tieneContrasena WHERE password IS NULL OR password=''");
    echo "<h3>Se copió $tieneContrasena -> password</h3>";
  }
  
  // 3. Resetear a 1234
  $conn->exec("UPDATE usuarios SET password='1234', activo=1");
  
  // 4. Si no hay usuarios, crearlos
  $count = $conn->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
  if($count==0){
    $conn->exec("INSERT INTO usuarios (nombre, correo, password, rol, activo) VALUES ('Admin', 'admin@epo2.edu.mx', '1234', 'Administrador', 1), ('Profesor', 'profesor@epo2.edu.mx', '1234', 'Profesor', 1)");
  }
  
  echo "<h1 style='color:green'>✅ ARREGLADO - Ahora entra con cualquier correo / 1234</h1><a href='views/login.php'>IR AL LOGIN</a>";
}
?>