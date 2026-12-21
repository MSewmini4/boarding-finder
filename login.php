<?php
require 'includes/auth.php';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        redirect($user['role'] === 'admin' ? '/admin/dashboard.php' : '/index.php');
    }
    $error = 'Email or password is incorrect.';
}
require 'includes/header.php';
?>
<div class="card mx-auto p-4" style="max-width:420px">
  <h1 class="h4">Log in</h1>
  <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?= e($email) ?>" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100">Log in</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
