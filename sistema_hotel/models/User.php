<?php
require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($name, $email, $password, $role_id)
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('INSERT INTO users (name,email,password,role_id) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $hash, $role_id]);
        return $this->db->lastInsertId();
    }

    public function getAll()
    {
        $stmt = $this->db->query('SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id');
        return $stmt->fetchAll();
    }

    public function getByRole($role_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE role_id = ? ORDER BY name');
        $stmt->execute([$role_id]);
        return $stmt->fetchAll();
    }

    public function getAllExceptRole($role_id)
    {
        $stmt = $this->db->prepare('SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.role_id != ? ORDER BY u.id');
        $stmt->execute([$role_id]);
        return $stmt->fetchAll();
    }

    public function updateWithPassword($id, $name, $email, $role_id, $password = null)
    {
        if ($password) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare('UPDATE users SET name = ?, email = ?, role_id = ?, password = ? WHERE id = ?');
            return $stmt->execute([$name, $email, $role_id, $hash, $id]);
        } else {
            return $this->update($id, $name, $email, $role_id);
        }
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $name, $email, $role_id)
    {
        $stmt = $this->db->prepare('UPDATE users SET name = ?, email = ?, role_id = ? WHERE id = ?');
        return $stmt->execute([$name, $email, $role_id, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function verifyPassword($email, $password)
    {
        $user = $this->findByEmail($email);
        if (!$user) return false;
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
