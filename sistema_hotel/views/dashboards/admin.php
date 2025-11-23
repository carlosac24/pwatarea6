<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
require_once __DIR__ . '/../../controllers/UserController.php';
$uc = new UserController();
$users = $uc->index();
// Fetch roles for select
require_once __DIR__ . '/../../config/db.php';
$pdo = Database::getInstance()->getConnection();
$rolesStmt = $pdo->query('SELECT id, name FROM roles ORDER BY id');
$roles = $rolesStmt->fetchAll();
?>
<h3>Dashboard Administrador</h3>
<p>CRUD de usuarios</p>
<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Crear Usuario</h5>
    <form method="post" action="index.php?page=user_create">
      <div class="row">
        <div class="col-md-4 mb-2">
          <input class="form-control" name="name" placeholder="Nombre" required>
        </div>
        <div class="col-md-4 mb-2">
          <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>
        <div class="col-md-4 mb-2">
          <input type="password" class="form-control" name="password" placeholder="Contraseña" required minlength="6">
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 mb-2">
          <select name="role_id" class="form-control" required>
            <?php foreach ($roles as $r): ?>
              <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4 mb-2">
          <button class="btn btn-primary">Crear Usuario</button>
        </div>
      </div>
    </form>
  </div>
</div>
<table class="table table-striped table-hover">
  <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['role_name']); ?></td>
        <td>
          <a class="btn btn-sm btn-secondary" href="index.php?page=user_edit&id=<?php echo $u['id']; ?>">Editar</a>
          <form method="post" action="index.php?page=user_delete" style="display:inline; margin-left:4px;">
            <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
            <button class="btn btn-sm btn-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
