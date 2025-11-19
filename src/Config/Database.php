<?php
namespace Src\Config;

class Database {
    private static ?Database $instance = null;
    private \PDO $connection;

    private function __construct() {
        $dbFile = __DIR__ . '/../../database.sqlite';
        $dsn = "sqlite:$dbFile";
        try {
            $this->connection = new \PDO($dsn);
            // modo exceptions
            $this->connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            // foreign keys ON
            $this->connection->exec('PRAGMA foreign_keys = ON;');
        } catch (\PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'DB Connection failed', 'message' => $e->getMessage()]);
            exit;
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): \PDO {
        return $this->connection;
    }
}