<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="../css/components/buttons.css">
<link rel="stylesheet" href="../css/components/forms.css">
<link rel="stylesheet" href="../css/components/cards.css">
<link rel="stylesheet" href="../css/pages/catalog.css">

<div class="container catalog-page">
  <h1 class="catalog-page__title">Каталог книг</h1>

  <form method="GET" class="catalog-page__filters">
    <div class="form-group catalog-page__search-group">
      <label for="search" class="form-label">Поиск книги</label>
      <input type="text" id="search" name="search" class="form-input" placeholder="Название или автор...">
    </div>

    <div class="form-group">
      <label for="genre" class="form-label">Жанр</label>
      <select id="genre" name="genre" class="form-select">
        <option value="">Все жанры</option>
        <option value="sci-fi">Научная фантастика</option>
        <option value="drama">Драма</option>
      </select>
    </div>

    <button type="submit" class="btn btn--primary catalog-page__filter-btn">Применить</button>
  </form>

  <div class="catalog-page__grid">
    <div class="card catalog-item">
      <img src="../assets/images/book-placeholder.png" alt="Обложка книги" class="catalog-item__image">
      <h2 class="card__title catalog-item__title">Основы реляционных БД</h2>
      <p class="catalog-item__author">И. И. Иванов</p>
      <p class="card__message catalog-item__genre">Научная литература</p>
      <a href="../book.php?id=1" class="btn btn--primary catalog-item__btn">Подробнее</a>
    </div>
  </div>
</div>