<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/pages/book-detail.css">

<div class="container book-detail-page">
  <div class="book-detail-page__layout">

    <div class="book-detail-page__cover-col">
      <img src="<?= e($book['image']) ?>" alt="Обложка книги <?= e($book['title']) ?>" class="book-detail-page__image">
    </div>

    <div class="book-detail-page__info-col">
      <?php
      $has_free_copy = false;
      foreach ($copies as $copy) {
        if ($copy['status'] === 'available') {
          $has_free_copy = true;
          break;
        }
      }
      ?>

      <?php if ($has_free_copy): ?>
        <div class="monumental-banner monumental-banner--available">
          <span class="monumental-banner__status">Доступна</span>
        </div>
      <?php else: ?>
        <div class="monumental-banner monumental-banner--unavailable">
          <span class="monumental-banner__status">Нет свободных</span>
        </div>
      <?php endif; ?>

      <h1 class="book-detail-page__title"><?= e($book['title']) ?></h1>

      <div class="book-detail-page__modern-meta">
        <div class="meta-row">
          <span class="meta-row__label">Автор издания</span>
          <span class="meta-row__value"><?= e($book['author']) ?></span>
        </div>
        <div class="meta-row">
          <span class="meta-row__label">Жанровая группа</span>
          <span class="meta-row__value"><?= e($book['genre']) ?></span>
        </div>
        <div class="meta-row">
          <span class="meta-row__label">Идентификатор ISBN</span>
          <span class="meta-row__value" style="font-family: var(--font-mono); font-size: 0.95rem;"><?= e($book['isbn']) ?></span>
        </div>
        <div class="meta-row">
          <span class="meta-row__label">Релизный год</span>
          <span class="meta-row__value"><?= (int)$book['year'] ?></span>
        </div>
      </div>

      <div class="book-detail-page__description">
        <h2 class="book-detail-page__section-title">Аннотация</h2>
        <p class="book-detail-page__text"><?= nl2br(e($book['description'])) ?></p>
      </div>

      <div class="book-detail-page__action-box">
        <a href="index.php" class="btn btn--primary" style="background-color: transparent; border-color: rgba(255,255,255,0.15); color: var(--text-muted); padding: 0.8rem 2.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; border-radius: var(--radius-sm);">← Вернуться к инвентарю</a>
      </div>

    </div>
  </div>
</div>