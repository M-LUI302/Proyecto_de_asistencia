<?php
/**
 * SICA v1.0 - Sistema de Control de Asistencia
 * Modelo: Asistencia
 * Descripción: Gestiona el registro, actualización y cálculo de asistencias
 */

class Asistencia {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Registra la asistencia de un grupo completo con control de duplicados
     */
    public function registrarAsistencia($fecha, $id_materia, $asistencias) {
        try {
            $this->pdo->beginTransaction();
            
            $sql = "INSERT INTO asistencias (matricula, id_materia, fecha, estado) 
                    VALUES (:matricula, :id_materia, :fecha, :estado)
                    ON DUPLICATE KEY UPDATE estado = VALUES(estado)";
            
            $stmt = $this->pdo->prepare($sql);

            foreach ($asistencias as $matricula => $estado) {
                // Validación de estados permitidos
                if (!in_array($estado, ['Presente', 'Falta', 'Retardo'])) continue;
                
                $stmt->execute([
                    ':matricula' => $matricula,
                    ':id_materia' => $id_materia,
                    ':fecha' => $fecha,
                    ':estado' => $estado
                ]);
            }
            
            $this->pdo->commit();
            return true;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error SICA - registrarAsistencia: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Calcula el porcentaje de asistencia por alumno
     * @return float 0-100
     */
    public function calcularPorcentaje($matricula, $id_materia) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'Presente' THEN 1 ELSE 0 END) as presentes
                FROM asistencias 
                WHERE matricula = :matricula AND id_materia = :id_materia";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':matricula' => $matricula, ':id_materia' => $id_materia]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || $row['total'] == 0) return 0;

        return round(($row['presentes'] / $row['total']) * 100, 2);
    }

    /**
     * Obtiene historial de últimos 30 días para dashboard alumno
     */
    public function obtenerHistorial($matricula, $limite = 30) {
        $sql = "SELECT a.fecha, a.estado, m.nombre as materia 
                FROM asistencias a
                INNER JOIN materias m ON a.id_materia = m.id
                WHERE a.matricula = :matricula 
                ORDER BY a.fecha DESC LIMIT :limite";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':matricula', $matricula);
        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>