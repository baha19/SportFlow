<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BackOffice - <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="back-body">

<div class="navbar">
  <div class="brand">
    <div class="brand-badge">SF</div>
    SportFlow — Admin Panel
  </div>

  <div class="nav-links">
    <a href="<?= BASE_URL ?>/index.php?url=user/list">Users</a>
    <a href="<?= BASE_URL ?>/index.php?url=activity/list">Activities</a>
    <a href="<?= BASE_URL ?>/index.php?url=enrollment/list">Enrollments</a>
    <a href="<?= BASE_URL ?>/index.php?url=auth/logout">Logout</a>
  </div>
</div>

<div class="container">
