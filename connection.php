<?php
require_once 'constant.php';

class Database {
    private $connection;
    
    public function __construct() {
        try {
            $this->connection = new mysqli(HOST_NAME, DATABASE_USER, PASSWORD, DATABASE_NAME);
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function closeConnection() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}

// Create database instance
$db = new Database();
$conn = $db->getConnection();
?>