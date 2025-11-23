<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../../controllers/BookingController.php';
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../models/User.php';
$bc = new BookingController();
$rc = new RoomController();
$available = $rc->listAvailable();

// Fetch customers to populate select
$userModel = new User();
$customers = $userModel->getByRole(4);
// If a new user was just created, preselect them
$selectedUserId = null;
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['new_user_id'])) {
  $selectedUserId = $_SESSION['new_user_id'];
  unset($_SESSION['new_user_id']);
}
?>
<h3>Dashboard Recepcionista</h3>
<div class="row">
  <div class="col-md-6">
    <h5>Crear Reserva para usuario existente</h5>
    <form method="post" action="index.php?page=book_action">
      <div class="mb-2">
        <label>Usuario</label>
        <select name="user_id" class="form-control" required>
          <?php foreach ($customers as $c): ?>
            <option value="<?php echo $c['id']; ?>" <?php echo ($selectedUserId && $selectedUserId == $c['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['name']); ?> &lt;<?php echo htmlspecialchars($c['email']); ?>&gt;</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-2">
        <label>Habitación</label>
        <select name="room_id" class="form-control">
          <?php foreach ($available as $r): ?>
            <option value="<?php echo $r['id']; ?>"><?php echo $r['room_number']; ?> - <?php echo htmlspecialchars($r['room_type']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-2"><label>Check-in</label><input type="date" name="check_in_date" class="form-control" required></div>
      <div class="mb-2"><label>Check-out</label><input type="date" name="check_out_date" class="form-control" required></div>
      <button class="btn btn-primary">Registrar Check-in</button>
    </form>
  </div>
  <div class="col-md-6">
    <h5>Crear nuevo cliente</h5>
    <form method="post" action="index.php?page=user_create_receptionist">
      <div class="mb-2"><label>Nombre</label><input class="form-control" name="name" required></div>
      <div class="mb-2"><label>Email</label><input type="email" class="form-control" name="email" required></div>
      <div class="mb-2"><label>Contraseña</label><input type="password" class="form-control" name="password" minlength="6" required></div>
      <button class="btn btn-success">Crear Cliente</button>
    </form>

    <hr>

    <h5>Disponibilidad</h5>
    <ul class="list-group">
      <?php foreach ($available as $r): ?>
        <li class="list-group-item"><?php echo $r['room_number']; ?> - <?php echo htmlspecialchars($r['room_type']); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
