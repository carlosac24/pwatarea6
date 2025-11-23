<?php
require_once __DIR__ . '/../models/Supply.php';

class SupplyController {
    private $supplyModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->supplyModel = new Supply();
    }

    public function create()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 5) {
            header('Location: index.php'); exit;
        }

        $name = $_POST['name'] ?? null;
        $quantity = intval($_POST['quantity'] ?? 0);

        if (!$name || $quantity <= 0) {
            $_SESSION['error'] = 'Nombre y cantidad requeridos.';
            header('Location: index.php?page=dashboard&role=supplier'); exit;
        }

        $this->supplyModel->create($name, $quantity, $_SESSION['user']['id']);
        $_SESSION['success'] = 'Suministro publicado.';
        header('Location: index.php?page=dashboard&role=supplier'); exit;
    }

    public function listAll()
    {
        return $this->supplyModel->getAll();
    }
}
