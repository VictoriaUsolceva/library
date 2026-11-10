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

if ($action === 'delete') {
  $book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
  if ($book_id === false || $book_id === null) {
    header('Location: ../index.php');
    exit;
  }

  $stmt = $pdo->prepare('
        SELECT COUNT(*) 
        FROM book_copies bc
        JOIN borrows b ON bc.id = b.copy_id
        WHERE bc.book_id = :book_id AND b.returned_at IS NULL
    ');
  $stmt->execute(['book_id' => $book_id]);
  $active_loans = (int)$stmt->fetchColumn();

  if ($active_loans > 0) {
    header("Location: ../book.php?id=$book_id&error=active_loans");
    exit;
  }

  $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
  $stmt->execute(['id' => $book_id]);

  header('Location: ../index.php?deleted=1');
  exit;
}

$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$isbn = trim((string)($_POST['isbn'] ?? ''));
$genre = trim((string)($_POST['genre'] ?? ''));
$description = trim((string)($_POST['description'] ?? ''));
$year = filter_var($_POST['year'] ?? null, FILTER_VALIDATE_INT);

if ($title === '' || $author === '' || $isbn === '' || $genre === '' || $year === false || $year === null) {
  $redirect_url = $action === 'edit' ? '../edit_book.php?id=' . $_POST['book_id'] . '&error=empty' : '../create_book.php?error=empty';
  header("Location: $redirect_url");
  exit;
}

if ($year < 0 || $year > 2026) {
  $redirect_url = $action === 'edit' ? '../edit_book.php?id=' . $_POST['book_id'] . '&error=year' : '../create_book.php?error=year';
  header("Location: $redirect_url");
  exit;
}

$image_path = 'assets/images/book-placeholder.png';

if ($action === 'edit') {
  $book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
  if ($book_id === false || $book_id === null) {
    header('Location: ../index.php');
    exit;
  }

  $stmt = $pdo->prepare('UPDATE books SET title = :title, author = :author, isbn = :isbn, genre = :genre, description = :description, year = :year WHERE id = :id');
  $stmt->execute([
    'title' => $title,
    'author' => $author,
    'isbn' => $isbn,
    'genre' => $genre,
    'description' => $description,
    'year' => $year,
    'id' => $book_id
  ]);

  header("Location: ../book.php?id=$book_id&updated=1");
  exit;
}

$stmt = $pdo->prepare('INSERT INTO books (title, author, isbn, genre, description, year, image) VALUES (:title, :author, :isbn, :genre, :description, :year, :image)');
$stmt->execute([
  'title' => $title,
  'author' => $author,
  'isbn' => $isbn,
  'genre' => $genre,
  'description' => $description,
  'year' => $year,
  'image' => $image_path
]);
$new_book_id = $pdo->lastInsertId();

header("Location: ../book.php?id=$new_book_id&created=1");
exit;
