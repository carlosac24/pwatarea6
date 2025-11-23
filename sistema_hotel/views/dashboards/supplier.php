<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../../controllers/SupplyController.php';
$sc = new SupplyController();
$supplies = $sc->listAll();
?>
<h3>Dashboard Proveedor</h3>
<div class="row">
  <div class="col-md-6">
    <h5>Crear Suministro</h5>
    <form method="post" action="index.php?page=supply_create">
      <div class="mb-2"><input class="form-control" name="name" placeholder="Nombre del producto" required></div>
      <div class="mb-2"><input type="number" class="form-control" name="quantity" placeholder="Cantidad" required></div>
      <button class="btn btn-success">Publicar</button>
    </form>
  </div>
  <div class="col-md-6">
    <h5>Suministros publicados</h5>
    <table class="table table-striped">
      <thead><tr><th>Producto</th><th>Cantidad</th><th>Proveedor</th></tr></thead>
      <tbody>
        <?php foreach ($supplies as $s): ?>
          <tr>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo $s['quantity']; ?></td>
            <td><?php echo htmlspecialchars($s['supplier_name']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
