<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../includes/LibraryRepository.php';

check_librarian_gate();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('HTTP/1.1 405 Method Not Allowed');
  exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
  header('HTTP/1.1 403 Forbidden');
  exit;
}

$repo = new LibraryRepository($pdo);
$action = (string)($_POST['action'] ?? '');

if ($action === 'issue') {
  $inventory_number = trim((string)($_POST['inventory_number'] ?? ''));
  $username = trim((string)($_POST['username'] ?? ''));
  $days = filter_var($_POST['days'] ?? 14, FILTER_VALIDATE_INT);

  if ($inventory_number === '' || $username === '' || $days === false || $days < 1) {
    header('Location: ../dashboard.php?error=empty');
    exit;
  }

  $user = $repo->findUserByUsername($username);
  if (!$user || $user['role'] !== 'reader') {
    header('Location: ../dashboard.php?error=user_not_found');
    exit;
  }

  $success = $repo->transactionalIssueBook($inventory_number, (int)$user['id'], $days);
  if (!$success) {
    header('Location: ../dashboard.php?error=copy_unavailable');
    exit;
  }

  header('Location: ../dashboard.php?success=issued');
  exit;
}

if ($action === 'return') {
  $borrow_id = filter_var($_POST['borrow_id'] ?? null, FILTER_VALIDATE_INT);
  if ($borrow_id === false || $borrow_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  $success = $repo->transactionalReturnBook($borrow_id);
  if (!$success) {
    header('Location: ../dashboard.php');
    exit;
  }

  header('Location: ../dashboard.php?success=returned');
  exit;
}

header('Location: ../dashboard.php');
exit;
