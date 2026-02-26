<?php
/**
 * Proceso Model
 * Handles database operations for the PRO_PROCESO table
 */

class Proceso {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Get all processes
     */
    public function getAll() {
        $sql = "SELECT * FROM pro_proceso ORDER BY pro_nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get process by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM pro_proceso WHERE pro_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get process by prefix
     */
    public function getByPrefijo($prefijo) {
        $sql = "SELECT * FROM pro_proceso WHERE pro_prefijo = :prefijo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['prefijo' => $prefijo]);
        return $stmt->fetch();
    }
}
