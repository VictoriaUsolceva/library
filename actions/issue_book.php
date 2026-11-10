<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

check_librarian_gate();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('HTTP/1.1 405 Method Not Allowed');
  exit;
}

$token = $_POST['csrf_token'] ?? null;
if (!verify_csrf_token($token)) {
  header('HTTP/1.1 403 Forbidden');
  exit;
}

$action = (string)($_POST['action'] ?? '');

if ($action === 'issue') {
  $inventory_number = trim((string)($_POST['inventory_number'] ?? ''));
  $username = trim((string)($_POST['username'] ?? ''));
  $days = filter_var($_POST['days'] ?? 14, FILTER_VALIDATE_INT);

  if ($inventory_number === '' || $username === '' || $days === false || $days < 1) {
    header('Location: ../dashboard.php?error=empty');
    exit;
  }

  $user_stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username AND role = \'reader\'');
  $user_stmt->execute(['username' => $username]);
  $user = $user_stmt->fetch();

  if (!$user) {
    header('Location: ../dashboard.php?error=user_not_found');
    exit;
  }

  try {
    $pdo->beginTransaction();

    $copy_stmt = $pdo->prepare('SELECT id, status FROM book_copies WHERE inventory_number = :inventory_number FOR UPDATE');
    $copy_stmt->execute(['inventory_number' => $inventory_number]);
    $copy = $copy_stmt->fetch();

    if (!$copy || $copy['status'] !== 'available') {
      $pdo->rollBack();
      header('Location: ../dashboard.php?error=copy_unavailable');
      exit;
    }

    $update_stmt = $pdo->prepare('UPDATE book_copies SET status = \'borrowed\' WHERE id = :id');
    $update_stmt->execute(['id' => $copy['id']]);

    $due_at = date('Y-m-to H:i:s', strtotime("+$days days"));
    $insert_stmt = $pdo->prepare('INSERT INTO borrows (copy_id, user_id, due_at) VALUES (:copy_id, :user_id, :due_at)');
    $insert_stmt->execute([
      'copy_id' => $copy['id'],
      'user_id' => $user['id'],
      'due_at' => $due_at
    ]);

    $pdo->commit();
    header('Location: ../dashboard.php?success=issued');
    exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    header('HTTP/1.1 500 Internal Server Error');
    include __DIR__ . '/../templates/error_tpl.php';
    exit;
  }
}

if ($action === 'return') {
  $borrow_id = filter_var($_POST['borrow_id'] ?? null, FILTER_VALIDATE_INT);
  if ($borrow_id === false || $borrow_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  try {
    $pdo->beginTransaction();

    $borrow_stmt = $pdo->prepare('SELECT copy_id FROM borrows WHERE id = :id AND returned_at IS NULL FOR UPDATE');
    $borrow_stmt->execute(['id' => $borrow_id]);
    $borrow = $borrow_stmt->fetch();

    if (!$borrow) {
      $pdo->rollBack();
      header('Location: ../dashboard.php');
      exit;
    }

    $update_borrow = $pdo->prepare('UPDATE borrows SET returned_at = CURRENT_TIMESTAMP WHERE id = :id');
    $update_borrow->execute(['id' => $borrow_id]);

    $update_copy = $pdo->prepare('UPDATE book_copies SET status = \'available\' WHERE id = :copy_id');
    $update_copy->execute(['copy_id' => $borrow['copy_id']]);

    $pdo->commit();
    header('Location: ../dashboard.php?success=returned');
    exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    header('HTTP/1.1 500 Internal Server Error');
    include __DIR__ . '/../templates/error_tpl.php';
    exit;
  }
}

header('Location: ../dashboard.php');
exit;
