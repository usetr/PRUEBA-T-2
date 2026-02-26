<?php
/**
 * Main Entry Point
 * Handles routing based on controller and action parameters
 */

// Start session
session_start();

// Set timezone
date_default_timezone_set('America/Bogota');

// Include autoloader and configuration
require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Get controller and action from query string
$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';

// Route to appropriate controller
switch ($controller) {
    case 'auth':
        $authController = new AuthController();
        switch ($action) {
            case 'login':
                $authController->login();
                break;
            case 'authenticate':
                $authController->authenticate();
                break;
            case 'logout':
                $authController->logout();
                break;
            default:
                $authController->login();
        }
        break;
        
    case 'documento':
        $documentoController = new DocumentoController();
        switch ($action) {
            case 'index':
                $documentoController->index();
                break;
            case 'create':
                $documentoController->create();
                break;
            case 'store':
                $documentoController->store();
                break;
            case 'edit':
                $documentoController->edit();
                break;
            case 'update':
                $documentoController->update();
                break;
            case 'delete':
                $documentoController->delete();
                break;
            case 'previewCodigo':
                $documentoController->previewCodigo();
                break;
            default:
                $documentoController->index();
        }
        break;
        
    default:
        // Default to login if not authenticated, otherwise to documents
        if (isset($_SESSION['user_id']) && $_SESSION['logged_in']) {
            Config::redirect('/index.php?controller=documento&action=index');
        } else {
            $authController = new AuthController();
            $authController->login();
        }
}
