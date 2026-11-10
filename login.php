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
  $status_message = 'Регистрация завершена! Войдите.';
}

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/login_tpl.php';
require_once __DIR__ . '/templates/footer.php';
