<?php $u = Auth::user(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($title) ? $title : APP_NAME) ?> · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
<script src="<?= e(asset('js/validate.js')) ?>" defer></script>
</head>
<body>
<nav class="nav no-print">
  <a class="brand" href="<?= e(url('dashboard/index')) ?>">📘 Report Card System</a>
  <?php if ($u): ?>
  <button type="button" class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">☰</button>
  <div class="links" id="navLinks">
    <a href="<?= e(url('dashboard/index')) ?>">Dashboard</a>
    <?php if ($u['role'] === 'admin'): ?>
      <a href="<?= e(url('students/index')) ?>">Students</a>
      <a href="<?= e(url('subjects/index')) ?>">Subjects</a>
      <a href="<?= e(url('users/index')) ?>">Users</a>
      <a href="<?= e(url('marks/index')) ?>">Marks</a>
    <?php elseif ($u['role'] === 'teacher'): ?>
      <a href="<?= e(url('students/index')) ?>">Students</a>
      <a href="<?= e(url('marks/index')) ?>">Marks</a>
    <?php endif; ?>
    <a href="<?= e(url('report/index')) ?>">Report cards</a>
    <span class="who"><?= e($u['username']) ?> (<?= e($u['role']) ?>)</span>
    <form method="post" action="<?= e(url('auth/logout')) ?>" class="logout-form">
      <?= Csrf::field() ?><button class="link-button">Logout</button>
    </form>
  </div>
  <?php endif; ?>
</nav>
<main class="container">
<?php foreach (get_flash() as $f): ?>
  <div class="flash <?= e($f[0]) ?> no-print" role="status"><?= e($f[1]) ?></div>
<?php endforeach; ?>
