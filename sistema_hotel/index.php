<?php
// Simple router
require_once __DIR__ . '/config/db.php';
// controllers are autoloaded manually when needed

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'login':
        require __DIR__ . '/views/login.php';
        break;
    case 'register':
        require __DIR__ . '/views/register.php';
        break;
    case 'login_action':
        require __DIR__ . '/controllers/AuthController.php';
        $c = new AuthController(); $c->login();
        break;
    case 'register_action':
        require __DIR__ . '/controllers/AuthController.php';
        $c = new AuthController(); $c->register();
        break;
    case 'logout':
        require __DIR__ . '/controllers/AuthController.php';
        $c = new AuthController(); $c->logout();
        break;
    case 'rooms':
        // Prevent suppliers (role_id = 5) from accessing the rooms catalog
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['user']) && $_SESSION['user']['role_id'] == 5) {
            // Return 403 Forbidden for suppliers instead of redirecting
            header($_SERVER['SERVER_PROTOCOL'] . ' 403 Forbidden', true, 403);
            require __DIR__ . '/views/partials/header.php';
            echo '<div class="container mt-4"><div class="alert alert-danger">Acceso prohibido: no tienes permiso para ver el catálogo de habitaciones.</div>';
            echo '<a class="btn btn-secondary" href="index.php?page=dashboard&role=supplier">Ir al panel de proveedor</a></div>';
            require __DIR__ . '/views/partials/footer.php';
            exit;
        }
        require __DIR__ . '/views/rooms_catalog.php';
        break;
    case 'book_action':
        require __DIR__ . '/controllers/BookingController.php';
        $bc = new BookingController();
        // if receptionist wants to create for user_id param, accept it
        if (!empty($_POST['user_id'])) {
            // create booking for a specific user (receptionist)
            $user_id = intval($_POST['user_id']);
            // temporarily override session user id for creation
            session_start();
            $orig = $_SESSION['user'] ?? null;
            $_SESSION['user']['id'] = $user_id;
            $bc->create();
            if ($orig) $_SESSION['user'] = $orig;
        } else {
            $bc->create();
        }
        break;
    case 'my_bookings':
        require __DIR__ . '/controllers/BookingController.php';
        require __DIR__ . '/views/partials/header.php';
        $bc = new BookingController();
        $bookings = $bc->myBookings();
        require __DIR__ . '/views/dashboards/customer.php';
        break;
    case 'dashboard':
        $role = $_GET['role'] ?? null;
        session_start();
        if (!isset($_SESSION['user'])) { header('Location: index.php?page=login'); exit; }
        switch ($role) {
            case 'admin': require __DIR__ . '/views/dashboards/admin.php'; break;
            case 'manager': require __DIR__ . '/views/dashboards/manager.php'; break;
            case 'receptionist': require __DIR__ . '/views/dashboards/receptionist.php'; break;
            case 'customer': require __DIR__ . '/views/dashboards/customer.php'; break;
            case 'supplier': require __DIR__ . '/views/dashboards/supplier.php'; break;
            default: echo 'Dashboard no disponible.';
        }
        break;
    case 'room_create':
        require __DIR__ . '/controllers/RoomController.php';
        $rc = new RoomController(); $rc->create();
        break;
    case 'supply_create':
        require __DIR__ . '/controllers/SupplyController.php';
        $sc = new SupplyController(); $sc->create();
        break;
    case 'user_delete':
        require __DIR__ . '/controllers/UserController.php';
        $uc = new UserController(); $uc->delete();
        break;
    case 'user_create':
        require __DIR__ . '/controllers/UserController.php';
        $uc = new UserController(); $uc->create();
        break;
    case 'user_edit':
        require __DIR__ . '/controllers/UserController.php';
        $uc = new UserController(); $uc->edit();
        break;
    case 'user_update':
        require __DIR__ . '/controllers/UserController.php';
        $uc = new UserController(); $uc->update();
        break;
    case 'user_create_receptionist':
        require __DIR__ . '/controllers/UserController.php';
        $uc = new UserController(); $uc->createByReceptionist();
        break;
    default:
        // home -> redirect to rooms
        header('Location: index.php?page=rooms');
        break;
}
