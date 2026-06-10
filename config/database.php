<?php
// Configuration and Database Connection Class using PDO

class Database {
    private $host = "localhost";
    private $db_name = "educational_db";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    public $conn;

    // Get the database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $exception) {
            // Send clear JSON response if connection fails
            header('Content-Type: application/json; charset=UTF-8');
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Database connection failed. Please ensure MySQL is running and configured correctly.",
                "details" => $exception->getMessage()
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        return $this->conn;
    }
}
