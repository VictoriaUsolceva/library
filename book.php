<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

init_session();

$book_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($book_id === false || $book_id === null) {
  header('HTTP/1.1 404 Not Found');
  $error_type = '404';
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$stmt = $pdo->prepare('SELECT id, title, author, isbn, genre, description, year, image FROM books WHERE id = :id');
$stmt->execute(['id' => $book_id]);
$book = $stmt->fetch();

if (!$book) {
  header('HTTP/1.1 404 Not Found');
  $error_type = '404';
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$copies_stmt = $pdo->prepare('SELECT id, inventory_number, status FROM book_copies WHERE book_id = :book_id');
$copies_stmt->execute(['book_id' => $book_id]);
$copies = $copies_stmt->fetchAll();

$is_librarian = ($_SESSION['role'] ?? '') === 'librarian';
$error_type_get = $_GET['error'] ?? null;
$error_message = null;

if ($error_type_get === 'duplicate') {
  $error_message = 'Этот инвентарный номер уже зарегистрирован в системе.';
} elseif ($error_type_get === 'empty') {
  $error_message = 'Инвентарный номер не может быть пустым.';
}

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/book_detail_tpl.php';
require_once __DIR__ . '/templates/footer.php';
