<?php
require_once __DIR__ . '/Database.php';

class Author extends Database
{
    public function create($name, $country)
    {
        $sql = "INSERT INTO author (name, country) VALUES (?, ?)";
        return $this->executeQuery($sql, [$name, $country]);
    }

    public function update($id, $name, $country)
    {
        $sql = "UPDATE author SET name = ?, country = ? WHERE id = ?";
        return $this->executeQuery($sql, [$name, $country, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM author WHERE id = ?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {
        if ($id) {
            $sql = "SELECT * FROM author WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        }

        return $this->fetchQuery("SELECT * FROM author ORDER BY name");
    }

    public function search($term)
    {
        $searchTerm = '%' . $term . '%';
        $sql = "SELECT * FROM author
                WHERE name LIKE ? OR country LIKE ?
                ORDER BY name";

        return $this->fetchQuery($sql, [$searchTerm, $searchTerm]);
    }

    public function countAll()
    {
        $result = $this->fetchQuery("SELECT COUNT(*) AS total FROM author");
        return $result['status'] === 'success' ? (int) $result['data'][0]->total : 0;
    }
}
