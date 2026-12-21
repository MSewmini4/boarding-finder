<?php
require '../includes/auth.php';
$admin = requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($id === (int)$admin['id']) {
        flash('You cannot change your own account.', 'danger');
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('User deleted.');
    } elseif ($action === 'role' && in_array($role, ['student', 'owner', 'admin'], true)) {
        $stmt = $conn->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->bind_param('si', $role, $id);
        $stmt->execute();
        flash('Role updated.');
    }
    redirect('/admin/users.php');
}

$q = trim($_GET['q'] ?? '');
$like = "%$q%";
$stmt = $conn->prepare('SELECT id, name, email, role FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY name');
$stmt->bind_param('ss', $like, $like);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
require '../includes/header.php';
?>
<h1 class="h4">Manage users</h1>
<form class="d-flex gap-2 mb-3">
  <input class="form-control" name="q" placeholder="Search name or email" value="<?= e($q) ?>">
  <button class="btn btn-primary">Search</button>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
  <tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr>
  <?php foreach ($users as $u): ?>
  <tr>
    <td><?= e($u['name']) ?></td>
    <td><?= e($u['email']) ?></td>
    <td>
      <form method="post" class="d-flex gap-1">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
        <input type="hidden" name="action" value="role">
        <select class="form-select form-select-sm w-auto" name="role">
          <?php foreach (['student', 'owner', 'admin'] as $r): ?>
            <option <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-outline-primary">Save</button>
      </form>
    </td>
    <td>
      <form method="post" onsubmit="return confirm('Delete this user?')">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
        <button class="btn btn-sm btn-danger" name="action" value="delete">Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
