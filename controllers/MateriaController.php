<?php
require_once '../models/Database.php';
class MateriaController {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function listar() {
        $sql = "SELECT m.*, CONCAT(g.grado,'° ',g.grupo,' ',g.turno) as grupo, u.nombre as profesor 
                FROM materias m 
                JOIN grupos g ON m.id_grupo = g.id_grupo 
                LEFT JOIN usuarios u ON m.id_profesor = u.id_usuario 
                ORDER BY g.grado, m.nombre";
        return $this->conn->query($sql)->fetchAll();
    }
    
    public function crear($clave, $nombre, $id_grupo, $id_profesor) {
        $sql = "INSERT INTO materias (clave, nombre, id_grupo, id_profesor) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([$clave, $nombre, $id_grupo, $id_profesor]);
        if($result) registrarBitacora($this->conn, "CREAR_MATERIA", "materias", $this->conn->lastInsertId());
        return $result;
    }
    
    public function eliminar($id) {
        $sql = "DELETE FROM materias WHERE id_materia = ?";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([$id]);
        if($result) registrarBitacora($this->conn, "ELIMINAR_MATERIA", "materias", $id);
        return $result;
    }
}
?>