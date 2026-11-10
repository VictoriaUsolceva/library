<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/LibraryRepository.php';

init_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$password_confirm = (string)($_POST['password_confirm'] ?? '');

if ($username === '' || $password === '') {
    header('Location: ../register.php?error=empty');
    exit;
}

if (mb_strlen($username) < 4 || mb_strlen($username) > 50) {
    header('Location: ../register.php?error=username_length');
    exit;
}

if (mb_strlen($password) < 6) {
    header('Location: ../register.php?error=password_length');
    exit;
}

if ($password !== $password_confirm) {
    header('Location: ../register.php?error=password_mismatch');
    exit;
}

if (!preg_match('/^[a-zA-Z0-9_а-яА-ЯёЁ]+$/u', $username)) {
    header('Location: ../register.php?error=username_chars');
    exit;
}

$repo = new LibraryRepository($pdo);

if ($repo->findUserByUsername($username) !== null) {
    header('Location: ../register.php?error=username_taken');
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$repo->createUser($username, $password_hash);

header('Location: ../login.php?registered=1');
exit;
