<?php
require 'includes/auth.php';
$user = current_user();
require 'includes/header.php';
?>
<h1 class="h3">Find a verified boarding place near USJ</h1>
<?php if ($user): ?>
  <p>Welcome, <?= e($user['name']) ?> (<?= e($user['role']) ?>).</p>
<?php else: ?>
  <p>Log in or register to continue.</p>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
