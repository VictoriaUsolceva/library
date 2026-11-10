<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth_check.php';

check_librarian_gate();

$active_stmt = $pdo->query('
    SELECT b.id, b.borrowed_at, b.due_at, bc.inventory_number, u.username, books.title
    FROM borrows b
    JOIN book_copies bc ON b.copy_id = bc.id
    JOIN books ON bc.book_id = books.id
    JOIN users u ON b.user_id = u.id
    WHERE b.returned_at IS NULL
    ORDER BY b.borrowed_at DESC
');
$active_borrows = $active_stmt->fetchAll();

$archive_stmt = $pdo->query('
    SELECT b.id, b.borrowed_at, b.returned_at, bc.inventory_number, u.username, books.title
    FROM borrows b
    JOIN book_copies bc ON b.copy_id = bc.id
    JOIN books ON bc.book_id = books.id
    JOIN users u ON b.user_id = u.id
    WHERE b.returned_at IS NOT NULL
    ORDER BY b.returned_at DESC
    LIMIT 50
');
$archive_borrows = $archive_stmt->fetchAll();

$error_type = $_GET['error'] ?? null;
$success_type = $_GET['success'] ?? null;
$error_message = null;
$success_message = null;

if ($error_type === 'empty') {
  $error_message = 'Заполните инвентарный номер и логин читателя.';
} elseif ($error_type === 'user_not_found') {
  $error_message = 'Читатель с таким именем пользователя не найден.';
} elseif ($error_type === 'copy_unavailable') {
  $error_message = 'Этот экземпляр занят, находится на обслуживании или не существует.';
}

if ($success_type === 'issued') {
  $success_message = 'Книга успешно выдана читателю.';
} elseif ($success_type === 'returned') {
  $success_message = 'Возврат успешно зафиксирован. Книга свободна.';
}

require_once __DIR__ . '/templates/header.php';
?>

<div class="container" style="margin-top: var(--space-md);">
  <?php if ($error_message): ?>
    <div class="card card--danger" role="alert" style="border-left: 4px solid var(--color-danger); margin-bottom: var(--space-md);">
      <p class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600;"><?= e($error_message) ?></p>
    </div>
  <?php endif; ?>

  <?php if ($success_message): ?>
    <div class="card" role="alert" style="border-left: 4px solid var(--color-success); background-color: var(--bg-primary); margin-bottom: var(--space-md);">
      <p class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600;"><?= e($success_message) ?></p>
    </div>
  <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/templates/dashboard_tpl.php';
require_once __DIR__ . '/templates/footer.php';
