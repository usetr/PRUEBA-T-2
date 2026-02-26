<?php
/**
 * DocumentoController
 * Handles CRUD operations for documents
 */

class DocumentoController {
    private $documentoModel;
    private $tipoModel;
    private $procesoModel;
    
    public function __construct() {
        AuthController::requireLogin();
        
        $this->documentoModel = new Documento();
        $this->tipoModel = new TipoDocumento();
        $this->procesoModel = new Proceso();
    }
    
    /**
     * Display list of documents with search
     */
    public function index() {
        $search = $_GET['search'] ?? null;
        $documentos = $this->documentoModel->getAll($search);
        
        include 'views/layout/header.php';
        include 'views/documentos/index.php';
        include 'views/layout/footer.php';
    }
    
    /**
     * Display create form
     */
    public function create() {
        $tipos = $this->tipoModel->getAll();
        $procesos = $this->procesoModel->getAll();
        
        // Generate initial code preview
        $codigoPreview = null;
        if (!empty($_POST['doc_id_tipo']) && !empty($_POST['doc_id_proceso'])) {
            $codigoPreview = $this->documentoModel->generarCodigo($_POST['doc_id_tipo'], $_POST['doc_id_proceso']);
        }
        
        include 'views/layout/header.php';
        include 'views/documentos/create.php';
        include 'views/layout/footer.php';
    }
    
    /**
     * Store new document
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'doc_nombre' => trim($_POST['doc_nombre'] ?? ''),
                'doc_contenido' => trim($_POST['doc_contenido'] ?? ''),
                'doc_id_tipo' => $_POST['doc_id_tipo'] ?? null,
                'doc_id_proceso' => $_POST['doc_id_proceso'] ?? null
            ];
            
            // Validate required fields
            if (empty($data['doc_nombre']) || empty($data['doc_id_tipo']) || empty($data['doc_id_proceso'])) {
                $_SESSION['error'] = 'Please fill in all required fields';
                Config::redirect('/index.php?controller=documento&action=create');
                return;
            }
            
            $id = $this->documentoModel->create($data);
            
            if ($id) {
                $_SESSION['success'] = 'Document created successfully';
                Config::redirect('/index.php?controller=documento&action=index');
            } else {
                $_SESSION['error'] = 'Error creating document';
                Config::redirect('/index.php?controller=documento&action=create');
            }
        } else {
            Config::redirect('/index.php?controller=documento&action=create');
        }
    }
    
    /**
     * Display edit form
     */
    public function edit() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $_SESSION['error'] = 'Document not found';
            Config::redirect('/index.php?controller=documento&action=index');
            return;
        }
        
        $documento = $this->documentoModel->getById($id);
        
        if (!$documento) {
            $_SESSION['error'] = 'Document not found';
            Config::redirect('/index.php?controller=documento&action=index');
            return;
        }
        
        $tipos = $this->tipoModel->getAll();
        $procesos = $this->procesoModel->getAll();
        
        // Generate code preview if tipo or proceso changed
        $codigoPreview = $documento['doc_codigo'];
        if (!empty($_POST['doc_id_tipo']) && !empty($_POST['doc_id_proceso'])) {
            $tipoChanged = ($documento['doc_id_tipo'] != $_POST['doc_id_tipo']);
            $procesoChanged = ($documento['doc_id_proceso'] != $_POST['doc_id_proceso']);
            
            if ($tipoChanged || $procesoChanged) {
                $codigoPreview = $this->documentoModel->recalcularCodigo($_POST['doc_id_tipo'], $_POST['doc_id_proceso'], $id);
            }
        }
        
        include 'views/layout/header.php';
        include 'views/documentos/edit.php';
        include 'views/layout/footer.php';
    }
    
    /**
     * Update document
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['doc_id'] ?? null;
            
            if (!$id) {
                $_SESSION['error'] = 'Document not found';
                Config::redirect('/index.php?controller=documento&action=index');
                return;
            }
            
            $data = [
                'doc_nombre' => trim($_POST['doc_nombre'] ?? ''),
                'doc_contenido' => trim($_POST['doc_contenido'] ?? ''),
                'doc_id_tipo' => $_POST['doc_id_tipo'] ?? null,
                'doc_id_proceso' => $_POST['doc_id_proceso'] ?? null
            ];
            
            // Validate required fields
            if (empty($data['doc_nombre']) || empty($data['doc_id_tipo']) || empty($data['doc_id_proceso'])) {
                $_SESSION['error'] = 'Please fill in all required fields';
                Config::redirect('/index.php?controller=documento&action=edit&id=' . $id);
                return;
            }
            
            $result = $this->documentoModel->update($id, $data);
            
            if ($result) {
                $_SESSION['success'] = 'Document updated successfully';
                Config::redirect('/index.php?controller=documento&action=index');
            } else {
                $_SESSION['error'] = 'Error updating document';
                Config::redirect('/index.php?controller=documento&action=edit&id=' . $id);
            }
        } else {
            Config::redirect('/index.php?controller=documento&action=index');
        }
    }
    
    /**
     * Delete document
     */
    public function delete() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $_SESSION['error'] = 'Document not found';
            Config::redirect('/index.php?controller=documento&action=index');
            return;
        }
        
        $result = $this->documentoModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Document deleted successfully';
        } else {
            $_SESSION['error'] = 'Error deleting document';
        }
        
        Config::redirect('/index.php?controller=documento&action=index');
    }
    
    /**
     * Generate code preview via AJAX
     */
    public function previewCodigo() {
        header('Content-Type: application/json');
        
        $idTipo = $_POST['doc_id_tipo'] ?? null;
        $idProceso = $_POST['doc_id_proceso'] ?? null;
        $excludeId = $_POST['exclude_id'] ?? null;
        
        if ($idTipo && $idProceso) {
            if ($excludeId) {
                $codigo = $this->documentoModel->recalcularCodigo($idTipo, $idProceso, $excludeId);
            } else {
                $codigo = $this->documentoModel->generarCodigo($idTipo, $idProceso);
            }
            echo json_encode(['success' => true, 'codigo' => $codigo]);
        } else {
            echo json_encode(['success' => false, 'codigo' => '']);
        }
        exit;
    }
}
