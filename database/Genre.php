<?php
require_once __DIR__ . '/Database.php';

class Genre extends Database
{
    public function create($name)
    {
        $sql = "INSERT INTO Genre (name) VALUES (?)";
        return $this->executeQuery($sql, [$name]);
    }

    public function update($id, $name)
    {
        $sql = "UPDATE Genre SET name = ? WHERE id = ?";
        return $this->executeQuery($sql, [$name, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM Genre WHERE id = ?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {
        if ($id) {
            $sql = "SELECT * FROM Genre WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        }

        return $this->fetchQuery("SELECT * FROM Genre ORDER BY name");
    }

    public function countAll()
    {
        $result = $this->fetchQuery("SELECT COUNT(*) AS total FROM Genre");
        return $result['status'] === 'success' ? (int) $result['data'][0]->total : 0;
    }
}
