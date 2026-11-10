<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

init_session();

if (!empty($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error_type = $_GET['error'] ?? null;
$error_message = null;

if ($error_type === 'empty') {
  $error_message = 'Пожалуйста, заполните все поля.';
} elseif ($error_type === 'username_length') {
  $error_message = 'Имя пользователя должно быть от 4 до 50 символов.';
} elseif ($error_type === 'password_length') {
  $error_message = 'Пароль должен быть не менее 6 символов.';
} elseif ($error_type === 'username_chars') {
  $error_message = 'Имя пользователя может содержать только латинские буквы, цифры и знак подчеркивания.';
} elseif ($error_type === 'username_taken') {
  $error_message = 'Это имя пользователя уже занято.';
} elseif ($error_type === 'password_mismatch') {
  $error_message = 'Введенные пароли не совпадают.';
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

<?php
require_once __DIR__ . '/templates/register_tpl.php';
require_once __DIR__ . '/templates/footer.php';
