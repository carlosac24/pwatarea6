<?php
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Room.php';

class BookingController {
    private $bookingModel;
    private $roomModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->bookingModel = new Booking();
        $this->roomModel = new Room();
    }

    public function create()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login'); exit;
        }

        $user_id = $_SESSION['user']['id'];
        $room_id = $_POST['room_id'] ?? null;
        $check_in = $_POST['check_in_date'] ?? null;
        $check_out = $_POST['check_out_date'] ?? null;

        if (!$room_id || !$check_in || !$check_out) {
            $_SESSION['error'] = 'Datos incompletos para reserva.';
            header('Location: index.php?page=rooms'); exit;
        }

        $booking_date = date('Y-m-d');
        $this->bookingModel->create($user_id, $room_id, $booking_date, $check_in, $check_out);
        // mark room unavailable
        $this->roomModel->setAvailability($room_id, 0);
        $_SESSION['success'] = 'Reserva creada correctamente.';
        header('Location: index.php?page=my_bookings'); exit;
    }

    public function myBookings()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login'); exit;
        }
        return $this->bookingModel->getByUser($_SESSION['user']['id']);
    }

    public function allBookings()
    {
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role_id'], [1,2])) {
            header('Location: index.php'); exit;
        }
        return $this->bookingModel->getAll();
    }
}
