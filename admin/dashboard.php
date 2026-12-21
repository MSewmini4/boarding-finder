<?php
require '../includes/auth.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id > 0 && in_array($status, ['approved', 'rejected', 'pending'], true)) {
        $stmt = $conn->prepare('UPDATE listings SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        flash("Listing marked as $status.");
    } else {
        flash('Invalid request.', 'danger');
    }
    redirect('/admin/dashboard.php');
}

$filter = $_GET['status'] ?? 'pending';
if (!in_array($filter, ['pending', 'approved', 'rejected'], true)) $filter = 'pending';
$stmt = $conn->prepare('SELECT l.*, u.name AS owner, u.email, u.phone FROM listings l
    JOIN users u ON u.id = l.owner_id WHERE l.status = ? ORDER BY l.created_at DESC');
$stmt->bind_param('s', $filter);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
require '../includes/header.php';
?>
<h1 class="h4">Listing approvals</h1>
<div class="mb-3">
<?php foreach (['pending', 'approved', 'rejected'] as $s): ?>
  <a class="btn btn-sm <?= $s === $filter ? 'btn-primary' : 'btn-outline-primary' ?>" href="?status=<?= $s ?>"><?= ucfirst($s) ?></a>
<?php endforeach; ?>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
  <tr><th>Title</th><th>Address</th><th>Rent (Rs.)</th><th>Owner</th><th>Action</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['title']) ?><div class="small text-muted"><?= e($r['description']) ?></div></td>
    <td><?= e($r['address']) ?></td>
    <td><?= e($r['price']) ?></td>
    <td><?= e($r['owner']) ?><div class="small"><?= e($r['email']) ?></div><div class="small"><?= e($r['phone']) ?></div></td>
    <td>
      <form method="post" class="d-flex gap-1">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <button class="btn btn-sm btn-success" name="status" value="approved">Approve</button>
        <button class="btn btn-sm btn-danger" name="status" value="rejected">Reject</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5">No <?= e($filter) ?> listings.</td></tr><?php endif; ?>
</table>
</div>
<?php require '../includes/footer.php'; ?>
