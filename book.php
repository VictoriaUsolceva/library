<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

init_session();

$book_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($book_id === false || $book_id === null) {
  header('HTTP/1.1 404 Not Found');
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$stmt = $pdo->prepare('SELECT id, title, author, isbn, genre, description, year, image FROM books WHERE id = :id');
$stmt->execute(['id' => $book_id]);
$book = $stmt->fetch();

if (!$book) {
  header('HTTP/1.1 404 Not Found');
  include __DIR__ . '/templates/error_tpl.php';
  exit;
}

$copies_stmt = $pdo->prepare('SELECT id, inventory_number, status FROM book_copies WHERE book_id = :book_id');
$copies_stmt->execute(['book_id' => $book_id]);
$copies = $copies_stmt->fetchAll();

$is_librarian = ($_SESSION['role'] ?? '') === 'librarian';
$error_type = $_GET['error'] ?? null;
$error_message = null;

if ($error_type === 'duplicate') {
  $error_message = 'Этот инвентарный номер уже зарегистрирован в системе.';
} elseif ($error_type === 'empty') {
  $error_message = 'Инвентарный номер не может быть пустым.';
}

require_once __DIR__ . '/templates/header.php';
?>

<?php if ($error_message): ?>
  <div class="container">
    <div class="card card--danger" role="alert" style="border-left: 4px solid var(--color-danger); margin-top: var(--space-md);">
      <p class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600;"><?= e($error_message) ?></p>
    </div>
  </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/templates/book_detail_tpl.php';
require_once __DIR__ . '/templates/footer.php';
