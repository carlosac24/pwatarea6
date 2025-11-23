<?php require_once __DIR__ . '/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../controllers/RoomController.php';
$user = null;
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$rc = new RoomController();
$rooms = $rc->listAvailable();
?>
<h3>Lista de habitaciones</h3>
<div class="row">
  <?php foreach ($rooms as $room): ?>
    <div class="col-md-4">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Habitación #<?php echo htmlspecialchars($room['room_number']); ?></h5>
          <p class="card-text">Tipo: <?php echo htmlspecialchars($room['room_type']); ?></p>
          <p class="card-text">Precio: $<?php echo number_format($room['room_price'],2); ?></p>
          <?php if (!($user && $user['role_id'] == 1)): // Disable booking form for Administrators ?>
            <form method="post" action="index.php?page=book_action">
              <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
              <div class="mb-2">
                <label>Check-in</label>
                <input type="date" name="check_in_date" class="form-control" required>
              </div>
              <div class="mb-2">
                <label>Check-out</label>
                <input type="date" name="check_out_date" class="form-control" required>
              </div>
              <button class="btn btn-primary">Reservar</button>
            </form>
          <?php else: ?>
            <div class="alert alert-secondary">Habitación disponible.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
