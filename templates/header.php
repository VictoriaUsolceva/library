<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
init_session();
$is_logged_in = !empty($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library</title>
  <link rel="stylesheet" href="css/base/main.css">
  <link rel="stylesheet" href="css/components/buttons.css">
  <link rel="stylesheet" href="css/pages/layout.css">
</head>

<body>
  <header class="header">
    <div class="container header__container">
      <a href="index.php" class="header__logo">Library</a>
      <nav class="header__nav">
        <?php if ($is_logged_in): ?>
          <?php if ($role === 'librarian'): ?>
            <a href="dashboard.php" class="header__link">Панель библиотекаря</a>
          <?php else: ?>
            <a href="profile.php" class="header__link">Личный кабинет</a>
          <?php endif; ?>
          <span class="header__user"><?= e($username) ?></span>
          <!-- TODO: сделать logout actions -->
          <a href="../actions/logout_action.php" class="btn btn--danger">Выйти</a>
        <?php else: ?>
          <a href="login.php" class="btn btn--primary">Log in</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main>