<?php
require 'includes/auth.php';
$errors = [];
$name = $email = $phone = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $role     = $_POST['role'] ?? '';

    if ($name === '' || strlen($name) > 100) $errors[] = 'Enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $errors[] = 'Enter a valid email.';
    if (strlen($password) < 8) $errors[] = 'Password needs at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!in_array($role, ['student', 'owner'], true)) $errors[] = 'Choose a valid role.';

    if (($role === 'owner' || $phone !== '') && !preg_match('/^0\d{9}$/', $phone)) $errors[] = 'Enter a 10-digit phone number.';
    if (!$errors) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssss', $name, $email, $phone, $hash, $role);
            $stmt->execute();
            flash('Account created. Please log in.');
            redirect('/login.php');
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() !== 1062) throw $ex;
            $errors[] = 'That email is already registered.';
        }
    }
}
require 'includes/header.php';
?>
<div class="card mx-auto p-4" style="max-width:420px">
  <h1 class="h4">Create account</h1>
  <?php foreach ($errors as $err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" id="regForm">
    <?= csrf_field() ?>
    <input class="form-control mb-2" name="name" placeholder="Name" maxlength="100" value="<?= e($name) ?>" required>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?= e($email) ?>" required>
    <input class="form-control mb-2" type="tel" name="phone" placeholder="Phone (required for owners)" pattern="0[0-9]{9}" maxlength="10" value="<?= e($phone) ?>">
    <input class="form-control mb-2" type="password" name="password" placeholder="Password (8+ characters)" minlength="8" required>
    <input class="form-control mb-2" type="password" name="confirm" placeholder="Confirm password" required>
    <select class="form-select mb-3" name="role">
      <option value="student" <?= $role === 'student' ? 'selected' : '' ?>>Student</option>
      <option value="owner" <?= $role === 'owner' ? 'selected' : '' ?>>Boarding owner</option>
    </select>
    <button class="btn btn-primary w-100">Register</button>
  </form>
</div>
<script>
const f = document.getElementById('regForm');
f.addEventListener('input', () => {
  f.confirm.setCustomValidity(f.password.value === f.confirm.value ? '' : 'Passwords do not match');
});
</script>
<?php require 'includes/footer.php'; ?>
