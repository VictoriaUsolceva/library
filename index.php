<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

init_session();

$limit = 6;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
if ($page === false || $page < 1) {
  $page = 1;
}
$offset = ($page - 1) * $limit;

$search = trim((string)($_GET['search'] ?? ''));
$genre = trim((string)($_GET['genre'] ?? ''));

$where_clauses = [];
$params = [];

if ($search !== '') {
  $where_clauses[] = '(title LIKE :search_title OR author LIKE :search_author)';
  $params['search_title'] = '%' . $search . '%';
  $params['search_author'] = '%' . $search . '%';
}

if ($genre !== '') {
  $where_clauses[] = 'genre = :genre';
  $params['genre'] = $genre;
}

$where_sql = '';
if (!empty($where_clauses)) {
  $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);
}

$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM books $where_sql");
$count_stmt->execute($params);
$total_books = (int)$count_stmt->fetchColumn();
$total_pages = (int)ceil($total_books / $limit);
if ($total_pages < 1) {
  $total_pages = 1;
}

$sql = "SELECT id, title, author, isbn, genre, description, year, image FROM books $where_sql LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
  $stmt->bindValue($key, $value);
}
$stmt->bindValue('limit', $limit, PDO::PARAM_INT);
$stmt->bindValue('offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$books = $stmt->fetchAll();

$genres_stmt = $pdo->query("SELECT DISTINCT genre FROM books WHERE genre IS NOT NULL AND genre != ''");
$genres = $genres_stmt->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/catalog_tpl.php';
require_once __DIR__ . '/templates/footer.php';
