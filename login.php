<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

init_session();

if (!empty($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error_type = $_GET['error'] ?? null;
$is_registered = ($_GET['registered'] ?? null) === '1';
$error_message = null;
$status_message = null;

if ($error_type === 'invalid') {
  $error_message = 'Неверное имя пользователя или пароль.';
} elseif ($error_type === 'empty') {
  $error_message = 'Пожалуйста, заполните все поля.';
}

if ($is_registered) {
  $status_message = 'Регистрация успешно завершена! Теперь вы можете войти в систему.';
}

require_once __DIR__ . '/templates/header.php';
?>

<?php if ($error_message): ?>
  <div class="container">
    <div class="card card--danger" role="alert" style="border-left: 4px solid var(--color-danger); margin-top: var(--space-md);">
      <p class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600;"><?= e($error_message) ?></p>
    </div>
  </div>
<?php endif; ?>

<?php if ($status_message): ?>
  <div class="container">
    <div class="card" role="alert" style="border-left: 4px solid var(--color-success); background-color: var(--bg-primary); margin-top: var(--space-md);">
      <p class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600;"><?= e($status_message) ?></p>
    </div>
  </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/templates/login_tpl.php';
?>
<div style="margin-top: calc(-1 * var(--space-xl)); margin-bottom: var(--space-xl); text-align: center;">
  <a href="register.php" class="header__link">Нет аккаунта? Зарегистрироваться</a>
</div>
<?php
require_once __DIR__ . '/templates/footer.php';
