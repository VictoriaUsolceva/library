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

$book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
$inventory_number = trim((string)($_POST['inventory_number'] ?? ''));

if ($book_id === false || $book_id === null) {
  header('Location: ../index.php');
  exit;
}

if ($inventory_number === '') {
  header("Location: ../book.php?id=$book_id&error=empty");
  exit;
}

$stmt = $pdo->prepare('SELECT id FROM book_copies WHERE inventory_number = :inventory_number');
$stmt->execute(['inventory_number' => $inventory_number]);
if ($stmt->fetch()) {
  header("Location: ../book.php?id=$book_id&error=duplicate");
  exit;
}

$stmt = $pdo->prepare('INSERT INTO book_copies (book_id, inventory_number, status) VALUES (:book_id, :inventory_number, \'available\')');
$stmt->execute([
  'book_id' => $book_id,
  'inventory_number' => $inventory_number
]);

header("Location: ../book.php?id=$book_id");
exit;
