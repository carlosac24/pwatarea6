<?php
require_once __DIR__ . '/BaseModel.php';

class Room extends BaseModel {
    public function getAll()
    {
        $stmt = $this->db->query('SELECT * FROM rooms ORDER BY room_number');
        return $stmt->fetchAll();
    }

    public function getAvailable()
    {
        $stmt = $this->db->prepare('SELECT * FROM rooms WHERE is_available = 1');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($room_number, $room_type, $room_price, $is_available = 1)
    {
        $stmt = $this->db->prepare('INSERT INTO rooms (room_number, room_type, room_price, is_available) VALUES (?,?,?,?)');
        $stmt->execute([$room_number, $room_type, $room_price, $is_available]);
        return $this->db->lastInsertId();
    }

    public function update($id, $room_number, $room_type, $room_price, $is_available)
    {
        $stmt = $this->db->prepare('UPDATE rooms SET room_number=?, room_type=?, room_price=?, is_available=? WHERE id=?');
        return $stmt->execute([$room_number, $room_type, $room_price, $is_available, $id]);
    }

    public function setAvailability($id, $available)
    {
        $stmt = $this->db->prepare('UPDATE rooms SET is_available = ? WHERE id = ?');
        return $stmt->execute([$available, $id]);
    }
}
