<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../../controllers/BookingController.php';
$bc = new BookingController();
$bookings = $bc->myBookings();
?>
<h3>Mi Cuenta - Mis Reservas</h3>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Habitación</th><th>Check-in</th><th>Check-out</th></tr></thead>
  <tbody>
    <?php foreach ($bookings as $b): ?>
      <tr>
        <td><?php echo $b['id']; ?></td>
        <td><?php echo $b['room_number']; ?> (<?php echo htmlspecialchars($b['room_type']); ?>)</td>
        <td><?php echo $b['check_in_date']; ?></td>
        <td><?php echo $b['check_out_date']; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
