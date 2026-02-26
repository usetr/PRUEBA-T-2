<?php
/**
 * TipoDocumento Model
 * Handles database operations for the TIP_TIPO_DOC table
 */

class TipoDocumento {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    /**
     * Get all document types
     */
    public function getAll() {
        $sql = "SELECT * FROM tip_tipo_doc ORDER BY tip_nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get document type by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM tip_tipo_doc WHERE tip_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get document type by prefix
     */
    public function getByPrefijo($prefijo) {
        $sql = "SELECT * FROM tip_tipo_doc WHERE tip_prefijo = :prefijo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['prefijo' => $prefijo]);
        return $stmt->fetch();
    }
}
