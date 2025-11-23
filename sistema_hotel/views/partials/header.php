<?php
if (session_status() == PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema Hotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Hotel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <?php if (!isset($user) || (isset($user) && $user['role_id'] != 5)): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?page=rooms">Habitaciones</a></li>
        <?php endif; ?>
        <?php if (!$user): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?page=login">Iniciar Sesión</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=register">Registrarse</a></li>
        <?php else: ?>
          <?php if ($user['role_id'] == 1): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard&role=admin">Admin</a></li>
          <?php endif; ?>
          <?php if ($user['role_id'] == 2): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard&role=manager">Manager</a></li>
          <?php endif; ?>
          <?php if ($user['role_id'] == 3): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard&role=receptionist">Recepción</a></li>
          <?php endif; ?>
          <?php if ($user['role_id'] == 4): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard&role=customer">Mi Cuenta</a></li>
          <?php endif; ?>
          <?php if ($user['role_id'] == 5): ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard&role=supplier">Suministros</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="index.php?page=logout">Cerrar Sesión</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>
  <?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php endif; ?>
