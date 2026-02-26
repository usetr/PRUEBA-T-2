<?php
/**
 * AuthController
 * Handles user authentication (login/logout)
 */

class AuthController {
    
    /**
     * Display login form
     */
    public function login() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            Config::redirect('/views/dashboard.php');
        }
        
        include 'views/layout/header.php';
        include 'views/auth/login.php';
        include 'views/layout/footer.php';
    }
    
    /**
     * Process login request
     */
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Validate credentials against hardcoded values
            if ($username === Config::USER_USERNAME && $password === Config::USER_PASSWORD) {
                // Set session variables
                $_SESSION['user_id'] = 1;
                $_SESSION['username'] = $username;
                $_SESSION['logged_in'] = true;
                
                Config::redirect('/views/dashboard.php');
            } else {
                // Invalid credentials
                $_SESSION['error'] = 'Invalid username or password';
                Config::redirect('/index.php?controller=auth&action=login');
            }
        } else {
            Config::redirect('/index.php?controller=auth&action=login');
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        // Destroy session
        session_unset();
        session_destroy();
        
        Config::redirect('/index.php?controller=auth&action=login');
    }
    
    /**
     * Check if user is logged in
     */
    public static function requireLogin() {
        if (!isset($_SESSION['user_id']) || !$_SESSION['logged_in']) {
            Config::redirect('/index.php?controller=auth&action=login');
        }
    }
}
