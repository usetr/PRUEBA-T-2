<?php
/**
 * Application Configuration
 */

class Config {
    // Session configuration
    const SESSION_NAME = 'documentos_session';
    const SESSION_LIFETIME = 3600; // 1 hour
    
    // User credentials (hardcoded as per requirements)
    const USER_USERNAME = 'admin';
    const USER_PASSWORD = 'admin123';
    
    // Application paths
    const BASE_PATH = '';
    const APP_NAME = 'Document Management System';
    
    // Timezone
    const TIMEZONE = 'America/Bogota';
    
    /**
     * Start session with secure settings
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_strict_mode', 1);
            session_name(self::SESSION_NAME);
            session_start();
            
            // Set session timeout
            if (!isset($_SESSION['last_activity'])) {
                $_SESSION['last_activity'] = time();
            } else {
                if (time() - $_SESSION['last_activity'] > self::SESSION_LIFETIME) {
                    session_unset();
                    session_destroy();
                    session_start();
                }
            }
            $_SESSION['last_activity'] = time();
        }
    }
    
    /**
     * Get base URL
     */
    public static function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $path = self::BASE_PATH;
        
        // Ensure path starts with / and doesn't end with /
        if (empty($path)) {
            $path = '';
        } elseif (substr($path, -1) === '/') {
            $path = substr($path, 0, -1);
        }
        
        return "$protocol://$host$path";
    }
    
    /**
     * Redirect to URL
     */
    public static function redirect($url) {
        // If URL doesn't start with /, add it
        if (substr($url, 0, 1) !== '/') {
            $url = '/' . $url;
        }
        header('Location: ' . self::getBaseUrl() . $url);
        exit;
    }
}
