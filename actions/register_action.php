<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

init_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('HTTP/1.1 405 Method Not Allowed');
  exit;
}

$token = $_POST['csrf_token'] ?? null;
if (!verify_csrf_token($token)) {
  header('HTTP/1.1 403 Forbidden');
  exit;
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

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

if (!preg_match('/^[a-zA-M0-9_]+$/', $username)) {
  header('Location: ../register.php?error=username_chars');
  exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
$stmt->execute(['username' => $username]);
if ($stmt->fetch()) {
  header('Location: ../register.php?error=username_taken');
  exit;
}

$password_confirm = (string)($_POST['password_confirm'] ?? '');
if ($password !== $password_confirm) {
  header('Location: ../register.php?error=password_mismatch');
  exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :password_hash, \'reader\')');
$stmt->execute([
  'username' => $username,
  'password_hash' => $password_hash
]);

header('Location: ../login.php?registered=1');
exit;
