<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/LibraryRepository.php';

check_librarian_gate();

$repo = new LibraryRepository($pdo);

$catalog_books = $repo->getAllBooksWithStats();
$active_borrows = $repo->getActiveBorrows();
$archive_borrows = $repo->getArchiveBorrows(50);
$copies_by_book = $repo->getAllCopiesGroupedByBook();
$available_inventories = $repo->getAvailableInventoryNumbers();
$readers_list = $repo->getReaderUsernames();

$book_form_old = $_SESSION['book_form_old'] ?? null;
unset($_SESSION['book_form_old']);

$error_type = $_GET['error'] ?? null;
$success_type = $_GET['success'] ?? null;
$error_message = null;
$success_message = null;

if ($error_type === 'empty') {
    $error_message = 'Пожалуйста, заполните все обязательные поля.';
} elseif ($error_type === 'user_not_found') {
    $error_message = 'Читатель с таким именем пользователя не найден.';
} elseif ($error_type === 'copy_unavailable') {
    $error_message = 'Этот экземпляр занят или не существует.';
} elseif ($error_type === 'duplicate_copy') {
    $error_message = 'Этот инвентарный номер уже зарегистрирован в системе.';
} elseif ($error_type === 'duplicate_isbn') {
    $error_message = 'Книга с таким ISBN уже существует в каталоге.';
} elseif ($error_type === 'active_loans') {
    $error_message = 'Запрещено удалять книгу. Некоторые её экземпляры находятся на руках.';
} elseif ($error_type === 'copy_borrowed') {
    $error_message = 'Нельзя удалить экземпляр, который сейчас находится у читателя на руках.';
} elseif ($error_type === 'year') {
    $error_message = 'Некорректный год издания книги (не может превышать 2026).';
}

if ($success_type === 'issued') {
    $success_message = 'Книга успешно выдана читателю.';
} elseif ($success_type === 'returned') {
    $success_message = 'Возврат успешно зафиксирован.';
} elseif ($success_type === 'copy_added') {
    $success_message = 'Физический экземпляр успешно добавлен на полку.';
} elseif ($success_type === 'copy_deleted') {
    $success_message = 'Физический экземпляр (копия) успешно удален из системы учета.';
} elseif ($success_type === 'created') {
    $success_message = 'Новая книга успешно внесена в каталог фонда.';
} elseif ($success_type === 'updated') {
    $success_message = 'Изменения в описании книги успешно сохранены.';
} elseif ($success_type === 'deleted') {
    $success_message = 'Книга и связанные свободные экземпляры полностью удалены.';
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
