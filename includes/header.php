<?php $me = current_user(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>USJ Boarding Finder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE ?>/assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE ?>/index.php">USJ Boarding Finder</a>
    <div class="d-flex flex-wrap gap-2 align-items-center">
    <?php if ($me): ?>
      <?php if ($me['role'] === 'admin'): ?>
        <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>/admin/dashboard.php">Listings</a>
        <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>/admin/users.php">Users</a>
      <?php endif; ?>
      <form method="post" action="<?= BASE ?>/logout.php" class="m-0">
        <?= csrf_field() ?><button class="btn btn-sm btn-warning">Log out</button>
      </form>
    <?php else: ?>
      <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>/login.php">Log in</a>
      <a class="btn btn-sm btn-warning" href="<?= BASE ?>/register.php">Register</a>
    <?php endif; ?>
    </div>
  </div>
</nav>
<main class="container">
<?php if (!empty($_SESSION['flash'])): [$msg, $type] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($type) ?>"><?= e($msg) ?></div>
<?php endif; ?>
