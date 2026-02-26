<?php
/**
 * Documento Model
 * Handles database operations for the DOC_DOCUMENTO table
 * Implements unique code generation logic
 */

class Documento {
    private $db;
    private $tipoModel;
    private $procesoModel;
    
    public function __construct() {
        $this->db = Database::getConnection();
        $this->tipoModel = new TipoDocumento();
        $this->procesoModel = new Proceso();
    }
    
    /**
     * Generate unique code for document
     * Format: TIP_PREFIJO-PRO_PREFIJO-<Consecutivo único>
     * The consecutive number is unique for the combination of Tipo and Proceso
     */
    public function generarCodigo($idTipo, $idProceso) {
        // Get prefixes
        $tipo = $this->tipoModel->getById($idTipo);
        $proceso = $this->procesoModel->getById($idProceso);
        
        if (!$tipo || !$proceso) {
            return null;
        }
        
        $tipPrefijo = $tipo['tip_prefijo'];
        $proPrefijo = $proceso['pro_prefijo'];
        
        // Get the maximum consecutive number for this tipo + proceso combination
        $sql = "SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(doc_codigo, '-', 3), '-', -1) AS UNSIGNED)) as max_consecutivo 
                FROM doc_documento 
                WHERE doc_id_tipo = :idTipo AND doc_id_proceso = :idProceso";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['idTipo' => $idTipo, 'idProceso' => $idProceso]);
        $result = $stmt->fetch();
        
        $consecutivo = ($result['max_consecutivo'] !== null) ? $result['max_consecutivo'] + 1 : 1;
        
        return $tipPrefijo . '-' . $proPrefijo . '-' . $consecutivo;
    }
    
    /**
     * Recalculate code when tipo or proceso changes
     */
    public function recalcularCodigo($idTipo, $idProceso, $excludeDocId = null) {
        // Get prefixes
        $tipo = $this->tipoModel->getById($idTipo);
        $proceso = $this->procesoModel->getById($idProceso);
        
        if (!$tipo || !$proceso) {
            return null;
        }
        
        $tipPrefijo = $tipo['tip_prefijo'];
        $proPrefijo = $proceso['pro_prefijo'];
        
        // Get the maximum consecutive number for this tipo + proceso combination
        // Excluding the current document if specified
        $sql = "SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(doc_codigo, '-', 3), '-', -1) AS UNSIGNED)) as max_consecutivo 
                FROM doc_documento 
                WHERE doc_id_tipo = :idTipo AND doc_id_proceso = :idProceso";
        
        $params = ['idTipo' => $idTipo, 'idProceso' => $idProceso];
        
        if ($excludeDocId !== null) {
            $sql .= " AND doc_id != :excludeId";
            $params['excludeId'] = $excludeDocId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        $consecutivo = ($result['max_consecutivo'] !== null) ? $result['max_consecutivo'] + 1 : 1;
        
        return $tipPrefijo . '-' . $proPrefijo . '-' . $consecutivo;
    }
    
    /**
     * Get all documents with optional search
     */
    public function getAll($search = null) {
        $sql = "SELECT d.*, t.tip_nombre, t.tip_prefijo, p.pro_nombre, p.pro_prefijo 
                FROM doc_documento d
                LEFT JOIN tip_tipo_doc t ON d.doc_id_tipo = t.tip_id
                LEFT JOIN pro_proceso p ON d.doc_id_proceso = p.pro_id";
        
        if ($search !== null && $search !== '') {
            $sql .= " WHERE d.doc_nombre LIKE :search 
                      OR d.doc_codigo LIKE :search 
                      OR t.tip_nombre LIKE :search 
                      OR p.pro_nombre LIKE :search";
        }
        
        $sql .= " ORDER BY d.doc_fecha_creacion DESC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($search !== null && $search !== '') {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(':search', $searchParam, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get document by ID
     */
    public function getById($id) {
        $sql = "SELECT d.*, t.tip_nombre, t.tip_prefijo, p.pro_nombre, p.pro_prefijo 
                FROM doc_documento d
                LEFT JOIN tip_tipo_doc t ON d.doc_id_tipo = t.tip_id
                LEFT JOIN pro_proceso p ON d.doc_id_proceso = p.pro_id
                WHERE d.doc_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Create a new document
     */
    public function create($data) {
        // Generate unique code
        $codigo = $this->generarCodigo($data['doc_id_tipo'], $data['doc_id_proceso']);
        
        $sql = "INSERT INTO doc_documento (doc_nombre, doc_codigo, doc_contenido, doc_id_tipo, doc_id_proceso) 
                VALUES (:nombre, :codigo, :contenido, :idTipo, :idProceso)";
        
        $stmt = $this->db->prepare($sql);
        
        $result = $stmt->execute([
            'nombre' => $data['doc_nombre'],
            'codigo' => $codigo,
            'contenido' => $data['doc_contenido'],
            'idTipo' => $data['doc_id_tipo'],
            'idProceso' => $data['doc_id_proceso']
        ]);
        
        return $result ? $this->db->lastInsertId() : false;
    }
    
    /**
     * Update an existing document
     */
    public function update($id, $data) {
        // Get current document
        $currentDoc = $this->getById($id);
        
        if (!$currentDoc) {
            return false;
        }
        
        // Check if tipo or proceso changed
        $tipoChanged = ($currentDoc['doc_id_tipo'] != $data['doc_id_tipo']);
        $procesoChanged = ($currentDoc['doc_id_proceso'] != $data['doc_id_proceso']);
        
        // Recalculate code if tipo or proceso changed
        $codigo = $currentDoc['doc_codigo'];
        if ($tipoChanged || $procesoChanged) {
            $codigo = $this->recalcularCodigo($data['doc_id_tipo'], $data['doc_id_proceso'], $id);
        }
        
        $sql = "UPDATE doc_documento 
                SET doc_nombre = :nombre, 
                    doc_codigo = :codigo, 
                    doc_contenido = :contenido, 
                    doc_id_tipo = :idTipo, 
                    doc_id_proceso = :idProceso 
                WHERE doc_id = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            'id' => $id,
            'nombre' => $data['doc_nombre'],
            'codigo' => $codigo,
            'contenido' => $data['doc_contenido'],
            'idTipo' => $data['doc_id_tipo'],
            'idProceso' => $data['doc_id_proceso']
        ]);
    }
    
    /**
     * Delete a document
     */
    public function delete($id) {
        $sql = "DELETE FROM doc_documento WHERE doc_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
