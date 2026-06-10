<?php
require_once __DIR__ . '/Database.php';

class User extends Database
{
    public function create($name, $email, $password, $userType)
    {
        $sql = "INSERT INTO `user` (name, email, password, user_type) VALUES (?, ?, ?, ?)";
        return $this->executeQuery($sql, [$name, $email, password_hash($password, PASSWORD_DEFAULT), $userType]);
    }

    public function update($id, $name, $email, $userType, $password = '')
    {
        if ($password !== '') {
            $sql = "UPDATE `user` SET name = ?, email = ?, password = ?, user_type = ? WHERE id = ?";
            return $this->executeQuery($sql, [$name, $email, password_hash($password, PASSWORD_DEFAULT), $userType, $id]);
        }

        $sql = "UPDATE `user` SET name = ?, email = ?, user_type = ? WHERE id = ?";
        return $this->executeQuery($sql, [$name, $email, $userType, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM `user` WHERE id = ?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {
        if ($id) {
            $sql = "SELECT id, name, email, user_type FROM `user` WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        }

        return $this->fetchQuery("SELECT id, name, email, user_type FROM `user` ORDER BY name");
    }

    public function findByEmail($email)
    {
        $result = $this->fetchQuery("SELECT * FROM `user` WHERE email = ?", [$email]);
        return $result['status'] === 'success' && count($result['data']) > 0 ? $result['data'][0] : null;
    }
}
