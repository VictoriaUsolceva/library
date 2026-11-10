<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

init_session();

if (!empty($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}

$error_type = $_GET['error'] ?? null;
$old_username = $_GET['username'] ?? '';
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
require_once __DIR__ . '/templates/register_tpl.php';
require_once __DIR__ . '/templates/footer.php';
