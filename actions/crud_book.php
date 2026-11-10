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

if ($action === 'delete') {
  $book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
  if ($book_id === false || $book_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  if ($repo->hasActiveLoans($book_id)) {
    header('Location: ../dashboard.php?error=active_loans');
    exit;
  }

  $repo->deleteBook($book_id);
  header('Location: ../dashboard.php?success=deleted');
  exit;
}

$title = trim((string)($_POST['title'] ?? ''));
$author = trim((string)($_POST['author'] ?? ''));
$isbn = trim((string)($_POST['isbn'] ?? ''));
$genre = trim((string)($_POST['genre'] ?? ''));
$description = trim((string)($_POST['description'] ?? ''));
$year = filter_var($_POST['year'] ?? null, FILTER_VALIDATE_INT);

if ($title === '' || $author === '' || $isbn === '' || $genre === '' || $year === false || $year === null) {
  header('Location: ../dashboard.php?error=empty');
  exit;
}

if ($year < 0 || $year > 2026) {
  header('Location: ../dashboard.php?error=year');
  exit;
}

if ($action === 'update') {
  $book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
  if ($book_id === false || $book_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  $repo->updateBook($book_id, $title, $author, $isbn, $genre, $description, $year);
  header('Location: ../dashboard.php?success=updated');
  exit;
}

if ($action === 'create') {
  $repo->createBook($title, $author, $isbn, $genre, $description, $year);
  header('Location: ../dashboard.php?success=created');
  exit;
}

header('Location: ../dashboard.php');
exit;
