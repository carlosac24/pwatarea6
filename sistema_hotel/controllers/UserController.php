<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->userModel = new User();
    }

    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) {
            header('Location: index.php'); exit;
        }
        // Return all users except customers (role_id = 4)
        return $this->userModel->getAllExceptRole(4);
    }

    public function create()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) { header('Location: index.php'); exit; }
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        $role_id = intval($_POST['role_id'] ?? 4);

        if (!$name || !$email || !$password) {
            $_SESSION['error'] = 'Todos los campos son requeridos.';
            header('Location: index.php?page=dashboard&role=admin'); exit;
        }

        try {
            $this->userModel->create($name, $email, $password, $role_id);
            $_SESSION['success'] = 'Usuario creado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = 'El email ya está registrado.';
            } else {
                $_SESSION['error'] = 'Error al crear usuario: ' . $e->getMessage();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al crear usuario: ' . $e->getMessage();
        }

        header('Location: index.php?page=dashboard&role=admin'); exit;
    }

    // Allow receptionist to create customers (role_id = 4)
    public function createByReceptionist()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 3) { header('Location: index.php'); exit; }
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        if (!$name || !$email || !$password) {
            $_SESSION['error'] = 'Todos los campos para crear cliente son requeridos.';
            header('Location: index.php?page=dashboard&role=receptionist'); exit;
        }
        try {
            $newId = $this->userModel->create($name, $email, $password, 4);
            $_SESSION['success'] = 'Cliente creado correctamente.';
            // Guardar id para preseleccionar en el dashboard de recepcionista
            $_SESSION['new_user_id'] = $newId;
        } catch (PDOException $e) {
            // Manejar clave única de email de forma amigable
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = 'El email ya está registrado. Busca el cliente en la lista.';
            } else {
                $_SESSION['error'] = 'Error al crear cliente: ' . $e->getMessage();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al crear cliente: ' . $e->getMessage();
        }
        header('Location: index.php?page=dashboard&role=receptionist'); exit;
    }

    public function delete()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) { header('Location: index.php'); exit; }
        $id = intval($_POST['id']);
        $this->userModel->delete($id);
        header('Location: index.php?page=dashboard&role=admin'); exit;
    }

    // Show edit form
    public function edit()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) { header('Location: index.php'); exit; }
        $id = intval($_GET['id'] ?? 0);
        if (!$id) { header('Location: index.php?page=dashboard&role=admin'); exit; }
        $user = $this->userModel->findById($id);
        if (!$user) { header('Location: index.php?page=dashboard&role=admin'); exit; }
        // Render edit view
        require __DIR__ . '/../views/dashboards/user_edit.php';
    }

    public function update()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role_id'] != 1) { header('Location: index.php'); exit; }
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        $role_id = intval($_POST['role_id'] ?? 1);
        $password = $_POST['password'] ?? null;

        if (!$id || !$name || !$email) {
            $_SESSION['error'] = 'Todos los campos obligatorios deben rellenarse.';
            header('Location: index.php?page=dashboard&role=admin'); exit;
        }

        try {
            $this->userModel->updateWithPassword($id, $name, $email, $role_id, $password ?: null);
            $_SESSION['success'] = 'Usuario actualizado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = 'El email ya está registrado por otro usuario.';
            } else {
                $_SESSION['error'] = 'Error al actualizar usuario: ' . $e->getMessage();
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar usuario: ' . $e->getMessage();
        }
        header('Location: index.php?page=dashboard&role=admin'); exit;
    }
}
