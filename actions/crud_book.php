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
$raw_year = trim((string)($_POST['year'] ?? ''));
$year = filter_var($raw_year, FILTER_VALIDATE_INT);

function save_form_flash(string $action, ?int $book_id, string $title, string $author, string $isbn, string $genre, string $description, string $raw_year): void
{
  $_SESSION['book_form_old'] = [
    'action' => $action,
    'book_id' => $book_id,
    'title' => $title,
    'author' => $author,
    'isbn' => $isbn,
    'genre' => $genre,
    'description' => $description,
    'year' => $raw_year,
  ];
}

if ($action === 'update') {
  $book_id = filter_var($_POST['book_id'] ?? null, FILTER_VALIDATE_INT);
  if ($book_id === false || $book_id === null) {
    header('Location: ../dashboard.php');
    exit;
  }

  if ($title === '' || $author === '' || $isbn === '' || $genre === '' || $year === false || $year === null) {
    save_form_flash('update', $book_id, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=empty');
    exit;
  }

  if ($year < 1 || $year > 2026) {
    save_form_flash('update', $book_id, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=year');
    exit;
  }

  if ($repo->isIsbnExists($isbn, $book_id) || !$repo->updateBook($book_id, $title, $author, $isbn, $genre, $description, $year)) {
    save_form_flash('update', $book_id, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=duplicate_isbn');
    exit;
  }

  unset($_SESSION['book_form_old']);
  header('Location: ../dashboard.php?success=updated');
  exit;
}

if ($action === 'create') {
  if ($title === '' || $author === '' || $isbn === '' || $genre === '' || $year === false || $year === null) {
    save_form_flash('create', null, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=empty');
    exit;
  }

  if ($year < 1 || $year > 2026) {
    save_form_flash('create', null, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=year');
    exit;
  }

  if ($repo->isIsbnExists($isbn) || !$repo->createBook($title, $author, $isbn, $genre, $description, $year)) {
    save_form_flash('create', null, $title, $author, $isbn, $genre, $description, $raw_year);
    header('Location: ../dashboard.php?error=duplicate_isbn');
    exit;
  }

  unset($_SESSION['book_form_old']);
  header('Location: ../dashboard.php?success=created');
  exit;
}

header('Location: ../dashboard.php');
exit;
