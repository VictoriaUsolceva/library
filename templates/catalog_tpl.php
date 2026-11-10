<?php declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/catalog.css">

<div class="container catalog-page">
    <h1 class="catalog-page__title">Каталог книг</h1>
    
    <form method="GET" action="index.php" class="catalog-page__filters">
        <div class="form-group catalog-page__search-group">
            <label for="search" class="form-label">Поиск книги</label>
            <input type="text" id="search" name="search" class="form-input" value="<?= e($search) ?>" placeholder="Название или автор...">
        </div>
        
        <div class="form-group">
            <label for="genre" class="form-label">Жанр</label>
            <select id="genre" name="genre" class="form-select">
                <option value="">Все жанры</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= e($g) ?>" <?= $genre === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn--primary catalog-page__filter-btn">Применить</button>
    </form>

    <?php if (empty($books)): ?>
        <div class="card">
            <p class="card__message">Книги по вашему запросу не найдены.</p>
        </div>
    <?php else: ?>
        <div class="catalog-page__grid">
            <?php foreach ($books as $book): ?>
                <div class="card catalog-item">
                    <img src="<?= e($book['image']) ?>" alt="Обложка книги <?= e($book['title']) ?>" class="catalog-item__image">
                    <h2 class="card__title catalog-item__title"><?= e($book['title']) ?></h2>
                    <p class="catalog-item__author"><?= e($book['author']) ?></p>
                    <p class="card__message catalog-item__genre"><?= e($book['genre']) ?></p>
                    <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn--primary catalog-item__btn">Подробнее</a>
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
