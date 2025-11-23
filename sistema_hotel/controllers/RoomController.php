<?php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Booking.php';

class RoomController {
    private $roomModel;
    private $bookingModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->roomModel = new Room();
        $this->bookingModel = new Booking();
    }

    public function listAvailable()
    {
        return $this->roomModel->getAvailable();
    }

    public function listAll()
    {
        return $this->roomModel->getAll();
    }

    public function create()
    {
        // Manager-only
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
            header('Location: index.php'); exit;
        }

        $room_number = $_POST['room_number'];
        $room_type = $_POST['room_type'];
        $room_price = $_POST['room_price'];

        $this->roomModel->create($room_number, $room_type, $room_price, 1);
        header('Location: index.php?page=dashboard&role=manager');
        exit;
    }

    public function toggleAvailability()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 2) {
            header('Location: index.php'); exit;
        }
        $id = $_POST['id'];
        $available = isset($_POST['available']) ? 1 : 0;
        $this->roomModel->setAvailability($id, $available);
        header('Location: index.php?page=dashboard&role=manager');
        exit;
    }
}
