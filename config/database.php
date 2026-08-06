<?php
// =====================================================
// AFUSTA SUG PORTAL - Database Configuration
// =====================================================

class Database {
    private static $instance = null;
    private $connection;
    
    // Database Credentials
    private $host = 'localhost';
    private $dbname = 'afusta_sug';
    private $username = 'root';
    private $password = '';


    // private $host = 'localhost';
    // private $dbname = 'tprfispr_afustasug';
    // private $username = 'tprfispr_kverify';
    // private $password = 'Abdulx32@/';
    
    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Prevent cloning
    private function __clone() {}
    
    // Prevent unserialization
    public function __wakeup() {}
}

// Helper function to get DB connection
function getDB() {
    return Database::getInstance()->getConnection();
}
?>