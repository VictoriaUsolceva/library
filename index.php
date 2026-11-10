<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/LibraryRepository.php';

init_session();

$repo = new LibraryRepository($pdo);

$limit = 6;
$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1;
$offset = ($page - 1) * $limit;

$search = trim((string)($_GET['search'] ?? ''));
$genre = trim((string)($_GET['genre'] ?? ''));

$books = $repo->getCatalogBooks($search, $genre, $limit, $offset);
$total_books = $repo->getCatalogCount($search, $genre);
$genres = $repo->getDistinctGenres();

$total_pages = (int)ceil($total_books / $limit) ?: 1;

require_once __DIR__ . '/templates/header.php';
require_once __DIR__ . '/templates/catalog_tpl.php';
require_once __DIR__ . '/templates/footer.php';
