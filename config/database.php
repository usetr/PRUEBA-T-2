<?php
/**
 * Database Configuration
 * Using PDO for secure database connection
 */

class Database {
    private static $host = 'localhost';
    private static $dbname = 'documentos_db';
    private static $username = 'root';
    private static $password = '123456';
    private static $charset = 'utf8mb4';
    
    private static $pdo = null;
    
    /**
     * Get PDO instance (Singleton pattern)
     */
    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=" . self::$charset;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                self::$pdo = new PDO($dsn, self::$username, self::$password, $options);
            } catch (PDOException $e) {
                die("Database connection error: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
    
    /**
     * Close connection
     */
    public static function closeConnection() {
        self::$pdo = null;
    }
}
