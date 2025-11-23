<?php
require_once __DIR__ . '/BaseModel.php';

class Booking extends BaseModel {
    public function create($user_id, $room_id, $booking_date, $check_in_date, $check_out_date)
    {
        $stmt = $this->db->prepare('INSERT INTO bookings (user_id, room_id, booking_date, check_in_date, check_out_date) VALUES (?,?,?,?,?)');
        $stmt->execute([$user_id, $room_id, $booking_date, $check_in_date, $check_out_date]);
        return $this->db->lastInsertId();
    }

    public function getByUser($user_id)
    {
        $stmt = $this->db->prepare('SELECT b.*, r.room_number, r.room_type FROM bookings b JOIN rooms r ON b.room_id = r.id WHERE b.user_id = ? ORDER BY b.booking_date DESC');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getAll()
    {
        $stmt = $this->db->query('SELECT b.*, u.name as user_name, r.room_number FROM bookings b JOIN users u ON b.user_id = u.id JOIN rooms r ON b.room_id = r.id ORDER BY b.booking_date DESC');
        return $stmt->fetchAll();
    }
}
