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

if ($action === 'delete_copy') {
  $copy_id = filter_var($_POST['copy_id'] ?? null, FILTER_VALIDATE_INT);
  if ($copy_id === false || $copy_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  $status = $repo->getCopyStatus($copy_id);
  if ($status === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  if ($status === 'borrowed') {
    header('Location: ../dashboard.php?error=copy_borrowed');
    exit;
  }

  $repo->deleteCopy($copy_id);
  header('Location: ../dashboard.php?success=copy_deleted');
  exit;
}

$book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
$inventory_number = trim((string)($_POST['inventory_number'] ?? ''));

if ($book_id === false || $book_id === null) {
  header('Location: ../dashboard.php');
  exit;
}

if ($inventory_number === '') {
  header('Location: ../dashboard.php?error=empty');
  exit;
}

if ($repo->findCopyByInventoryNumber($inventory_number) !== null) {
  header('Location: ../dashboard.php?error=duplicate_copy');
  exit;
}

$repo->addCopy($book_id, $inventory_number);
header('Location: ../dashboard.php?success=copy_added');
exit;
