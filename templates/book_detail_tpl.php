<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/tables.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/book-detail.css">

<div class="container book-detail-page">
  <div class="book-detail-page__layout">
    <div class="book-detail-page__cover-col">
      <img src="<?= e($book['image']) ?>" alt="Обложка книги <?= e($book['title']) ?>" class="book-detail-page__image">
    </div>

    <div class="book-detail-page__info-col">
      <h1 class="book-detail-page__title"><?= e($book['title']) ?></h1>
      <p class="book-detail-page__author"><strong>Автор:</strong> <?= e($book['author']) ?></p>
      <p class="book-detail-page__meta"><strong>Жанр:</strong> <?= e($book['genre']) ?></p>
      <p class="book-detail-page__meta"><strong>ISBN:</strong> <?= e($book['isbn']) ?></p>
      <p class="book-detail-page__meta"><strong>Год издания:</strong> <?= (int)$book['year'] ?></p>

      <div class="book-detail-page__description">
        <h2 class="book-detail-page__section-title">Описание</h2>
        <p class="book-detail-page__text"><?= nl2br(e($book['description'])) ?></p>
      </div>
    </div>
  </div>

  <div class="card book-detail-page__instances">
    <h2 class="book-detail-page__section-title">Физические экземпляры</h2>
    <?php if (empty($copies)): ?>
      <p class="card__message">В библиотеке пока нет физических экземпляров этой книги.</p>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Инвентарный номер</th>
              <th>Статус</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($copies as $copy): ?>
              <tr>
                <td><?= e($copy['inventory_number']) ?></td>
                <td>
                  <?php if ($copy['status'] === 'available'): ?>
                    <span class="badge badge--success">На полке</span>
                  <?php elseif ($copy['status'] === 'borrowed'): ?>
                    <span class="badge badge--danger">Выдана</span>
                  <?php else: ?>
                    <span class="badge badge--danger" style="background-color: var(--color-divider);">Обслуживание</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($is_librarian): ?>
    <div class="card book-detail-page__admin-panel">
      <h2 class="book-detail-page__section-title">Добавить физический экземпляр</h2>
      <form action="actions/add_instance_action.php" method="POST" class="book-detail-page__form">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">

        <div class="form-group">
          <label for="inventory_number" class="form-label">Инвентарный номер</label>
          <input type="text" id="inventory_number" name="inventory_number" class="form-input" placeholder="Например, INV-2026-XXXX" required>
        </div>

        <button type="submit" class="btn btn--primary">Добавить на полку</button>
      </form>
    </div>
  <?php endif; ?>
</div>
