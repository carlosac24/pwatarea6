<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->userModel = new User();
    }

    public function login()
    {
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!$email || !$password) {
            $_SESSION['error'] = 'Email y contraseña requeridos.';
            header('Location: index.php?page=login');
            exit;
        }

        $user = $this->userModel->verifyPassword($email, $password);
        if ($user) {
            // Previene fijación de sesión: regenerar ID tras autenticación
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role_id' => $user['role_id']
            ];
            // Redirect by role
            switch ($user['role_id']) {
                case 1: header('Location: index.php?page=dashboard&role=admin'); break;
                case 2: header('Location: index.php?page=dashboard&role=manager'); break;
                case 3: header('Location: index.php?page=dashboard&role=receptionist'); break;
                case 4: header('Location: index.php?page=dashboard&role=customer'); break;
                case 5: header('Location: index.php?page=dashboard&role=supplier'); break;
                default: header('Location: index.php'); break;
            }
            exit;
        }

        $_SESSION['error'] = 'Credenciales inválidas.';
        header('Location: index.php?page=login');
        exit;
    }

    public function logout()
    {
        session_start();
        // Eliminar datos de sesión
        $_SESSION = [];
        // Borrar cookie de sesión si existe
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    public function register()
    {
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!$name || !$email || !$password) {
            $_SESSION['error'] = 'Todos los campos son requeridos.';
            header('Location: index.php?page=register');
            exit;
        }

        // Default role customer
        $role_id = 4;
        try {
            $this->userModel->create($name, $email, $password, $role_id);
            $_SESSION['success'] = 'Registro exitoso. Por favor inicia sesión.';
            header('Location: index.php?page=login');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al registrar: ' . $e->getMessage();
            header('Location: index.php?page=register');
            exit;
        }
    }
}
