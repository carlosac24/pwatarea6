<?php
require_once __DIR__ . '/BaseModel.php';

class Supply extends BaseModel {
    public function create($name, $quantity, $supplier_id)
    {
        $stmt = $this->db->prepare('INSERT INTO supplies (name, quantity, supplier_id) VALUES (?,?,?)');
        $stmt->execute([$name, $quantity, $supplier_id]);
        return $this->db->lastInsertId();
    }

    public function getAll()
    {
        $stmt = $this->db->query('SELECT s.*, u.name as supplier_name FROM supplies s JOIN users u ON s.supplier_id = u.id');
        return $stmt->fetchAll();
    }
}
