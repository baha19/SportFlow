<?php
$user = $_SESSION[SESSION_USER] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="front-body">

<?php
$notifCount = 0;
if ($user && $user['role'] === 'member') {
    $notifModel = new Notification();
    $notifCount = $notifModel->countUnreadByUser($user['id']);
}
?>

<div class="navbar">
  <div class="brand">
    <div class="brand-badge">SF</div>
    SportFlow
  </div>

  <div class="nav-links">
    <?php if ($user): ?>
      <a href="<?= BASE_URL ?>/index.php?url=activity/list">Activities</a>
      <a href="<?= BASE_URL ?>/index.php?url=enrollment/my_enrollments">My Enrollments</a>
      <a href="<?= BASE_URL ?>/index.php?url=planning/my_planning">My Planning</a>

      <?php if ($user['role'] === 'member'): ?>
        <a href="<?= BASE_URL ?>/index.php?url=notification/list">
          🔔 Notifications<?= $notifCount > 0 ? ' ('.$notifCount.')' : '' ?>
        </a>
      <?php endif; ?>

      <a href="<?= BASE_URL ?>/index.php?url=auth/logout">Logout</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/index.php?url=auth/login">Login</a>
      <a href="<?= BASE_URL ?>/index.php?url=auth/register">Register</a>
    <?php endif; ?>
  </div>
</div>

<div class="container">
