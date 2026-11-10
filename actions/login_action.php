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

if ($username === '' || $password === '') {
  header('Location: ../login.php?error=empty');
  exit;
}

$repo = new LibraryRepository($pdo);
$user = $repo->findUserByUsername($username);

if (!$user || !password_verify($password, $user['password_hash'])) {
  header('Location: ../login.php?error=invalid');
  exit;
}

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

header('Location: ../index.php');
exit;
