<?php
class Database
{
    private $servername = "127.0.0.1";
    private $username = "root";
    private $password = "cranecrane";
    private $dbname = "php_paulaEsteves";

    private function connect()
    {
        $pdo = new PDO(
            "mysql:host=" . $this->servername . ";dbname=" . $this->dbname . ";charset=utf8mb4",
            $this->username,
            $this->password
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    public function fetchQuery($sql, $params = [])
    {
        try {
            $pdo = $this->connect();
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $results = $stmt->fetchAll(PDO::FETCH_CLASS);

            return [
                'status' => 'success',
                'data' => $results
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'data' => $e->getMessage()
            ];
        }
    }

    public function executeQuery($sql, $params = [])
    {
        try {
            $pdo = $this->connect();
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            return [
                'status' => 'success',
                'lastID' => $pdo->lastInsertId(),
                'affectedRows' => $stmt->rowCount()
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'data' => $e->getMessage()
            ];
        }
    }
}
