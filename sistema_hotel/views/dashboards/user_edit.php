<?php require_once __DIR__ . '/../../views/partials/header.php'; ?>
<?php
// $user must be provided by UserController::edit()
if (!isset($user)) {
    header('Location: index.php?page=dashboard&role=admin'); exit;
}
require_once __DIR__ . '/../../config/db.php';
$pdo = Database::getInstance()->getConnection();
$rolesStmt = $pdo->query('SELECT id, name FROM roles ORDER BY id');
$roles = $rolesStmt->fetchAll();
?>
<h3>Editar Usuario</h3>
<form method="post" action="index.php?page=user_update">
  <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
  <div class="mb-2">
    <label class="form-label">Nombre</label>
    <input class="form-control" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
  </div>
  <div class="mb-2">
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
  </div>
  <div class="mb-2">
    <label class="form-label">Contraseña (dejar en blanco para no cambiar)</label>
    <input type="password" class="form-control" name="password" minlength="6">
  </div>
  <div class="mb-2">
    <label class="form-label">Rol</label>
    <select name="role_id" class="form-control">
      <?php foreach ($roles as $r): ?>
        <option value="<?php echo $r['id']; ?>" <?php echo ($user['role_id'] == $r['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($r['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-primary">Guardar cambios</button>
  <a class="btn btn-secondary" href="index.php?page=dashboard&role=admin">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../../views/partials/footer.php'; ?>
