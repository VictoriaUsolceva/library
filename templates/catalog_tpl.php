<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/catalog.css">

<div class="container catalog-page">
    <h1 class="catalog-page__title">Каталог книг</h1>
    <form method="GET" action="index.php" id="search-hub-form" class="catalog-search-hub">
        <input type="hidden" id="hidden-genre" name="genre" value="<?= e($genre) ?>">

        <div id="search-bar-container" class="catalog-search-bar <?= $search !== '' || $genre !== '' ? 'catalog-search-bar_active' : '' ?>">
            <input type="text" id="search" name="search" class="catalog-search-bar__input" value="<?= e($search) ?>" placeholder="Найти произведение или автора..." autocomplete="off" aria-label="Поиск">
            <button type="submit" class="catalog-search-bar__btn" aria-label="Запустить поиск">
                <!-- Минималистичная SVG-иконка лупы -->
                <svg
                    aria-hidden="true"
                    class="catalog-search-bar__icon" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="24" x2="16.65" y2="19.35"></line>
                </svg>
            </button>
        </div>

        <div id="tags-container" class="catalog-tags <?= $search !== '' || $genre !== '' ? 'catalog-tags_visible' : '' ?>">
            <div class="catalog-tag <?= $genre === '' ? 'catalog-tag_active' : '' ?>" data-genre="">Все направления</div>
            <?php foreach ($genres as $g): ?>
                <div class="catalog-tag <?= $genre === $g ? 'catalog-tag_active' : '' ?>" data-genre="<?= e($g) ?>"><?= e($g) ?></div>
            <?php endforeach; ?>
        </div>
    </form>

    <?php if (empty($books)): ?>
        <div class="card">
            <p class="card__message">Книги по вашему запросу не найдены.</p>
        </div>
    <?php else: ?>
        <div class="catalog-page__grid">
            <?php foreach ($books as $book): ?>
                <div class="catalog-item">
                    <img src="<?= e($book['image']) ?>" alt="Обложка книги <?= e($book['title']) ?>" class="catalog-item__cover">

                    <div class="catalog-item__details">
                        <h2 class="catalog-item__title"><?= e($book['title']) ?></h2>
                        <p class="catalog-item__author"><?= e($book['author']) ?></p>
                        <p class="catalog-item__genre"><?= e($book['genre']) ?></p>
                        <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn--primary catalog-item__btn">Подробнее</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($total_pages > 1): ?>
            <div class="catalog-page__pagination">
                <?php if ($page > 1): ?>
                    <a href="index.php?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&genre=<?= urlencode($genre) ?>" class="btn btn--primary">Назад</a>
                <?php endif; ?>

                <span class="catalog-page__page-info">Страница <?= $page ?> из <?= $total_pages ?></span>

                <?php if ($page < $total_pages): ?>
                    <a href="index.php?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&genre=<?= urlencode($genre) ?>" class="btn btn--primary">Вперед</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search');
        const barContainer = document.getElementById('search-bar-container');
        const tagsContainer = document.getElementById('tags-container');
        const hiddenGenre = document.getElementById('hidden-genre');
        const form = document.getElementById('search-hub-form');

        searchInput.addEventListener('focus', () => {
            barContainer.classList.add('catalog-search-bar_active');
            tagsContainer.classList.add('catalog-tags_visible');
        });

        document.querySelectorAll('.catalog-tag').forEach(tag => {
            tag.addEventListener('click', () => {
                document.querySelectorAll('.catalog-tag').forEach(t => t.classList.remove('catalog-tag_active'));
                tag.classList.add('catalog-tag_active');

                hiddenGenre.value = tag.getAttribute('data-genre');

                form.submit();
            });
        });
    });
</script>