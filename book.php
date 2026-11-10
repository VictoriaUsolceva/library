<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/LibraryRepository.php';

init_session();

$book_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($book_id === false || $book_id === null) {
  header('HTTP/1.1 404 Not Found');
  $error_type = '404';
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$repo = new LibraryRepository($pdo);
$book = $repo->findBookById($book_id);

if (!$book) {
  header('HTTP/1.1 404 Not Found');
  $error_type = '404';
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$copies = $repo->getBookCopies($book_id);

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/book_detail_tpl.php';
require_once __DIR__ . '/templates/footer.php';
