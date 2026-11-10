<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth_check.php';

check_auth();

$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare('
    SELECT b.id, b.borrowed_at, b.due_at, bc.inventory_number, books.id AS book_id, books.title, books.author
    FROM borrows b
    JOIN book_copies bc ON b.copy_id = bc.id
    JOIN books ON bc.book_id = books.id
    WHERE b.user_id = :user_id AND b.returned_at IS NULL
    ORDER BY b.due_at ASC
');
$stmt->execute(['user_id' => $user_id]);
$my_loans = $stmt->fetchAll();

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/profile_tpl.php';
require_once __DIR__ . '/templates/footer.php';
