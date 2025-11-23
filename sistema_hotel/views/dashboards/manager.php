<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../../controllers/RoomController.php';
require_once __DIR__ . '/../../controllers/BookingController.php';
$rc = new RoomController();
$bc = new BookingController();
$rooms = $rc->listAll();
$bookings = $bc->allBookings();
?>
<h3>Dashboard Gerente</h3>
<div class="row">
  <div class="col-md-6">
    <h5>Crear habitación</h5>
    <form method="post" action="index.php?page=room_create">
      <div class="mb-2">
        <input class="form-control" name="room_number" placeholder="Número" required>
      </div>
      <div class="mb-2">
        <input class="form-control" name="room_type" placeholder="Tipo (Simple, Doble, Suite)" required>
      </div>
      <div class="mb-2">
        <input type="number" step="0.01" class="form-control" name="room_price" placeholder="Precio" required>
      </div>
      <button class="btn btn-success">Crear</button>
    </form>
  </div>
  <div class="col-md-6">
    <h5>Habitaciones</h5>
    <table class="table table-striped">
      <thead><tr><th>#</th><th>Tipo</th><th>Precio</th><th>Disponibilidad</th></tr></thead>
      <tbody>
        <?php foreach ($rooms as $r): ?>
          <tr>
            <td><?php echo $r['room_number']; ?></td>
            <td><?php echo htmlspecialchars($r['room_type']); ?></td>
            <td><?php echo number_format($r['room_price'],2); ?></td>
            <td><?php echo $r['is_available'] ? 'Disponible' : 'Ocupada'; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<h5 class="mt-4">Reporte de Reservas</h5>
<table class="table table-hover">
  <thead><tr><th>ID</th><th>Usuario</th><th>Habitación</th><th>Check-in</th><th>Check-out</th></tr></thead>
  <tbody>
    <?php foreach ($bookings as $b): ?>
      <tr>
        <td><?php echo $b['id']; ?></td>
        <td><?php echo htmlspecialchars($b['user_name']); ?></td>
        <td><?php echo $b['room_number']; ?></td>
        <td><?php echo $b['check_in_date']; ?></td>
        <td><?php echo $b['check_out_date']; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
