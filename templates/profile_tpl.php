<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/tables.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/pages/profile.css">

<div class="container profile-page">
  <h1 class="profile-page__title">Личный кабинет читателя</h1>

  <div class="card profile-page__section">
    <h2 class="profile-page__subtitle">Книги, которые находятся у вас на руках</h2>

    <?php if (empty($my_loans)): ?>
      <p class="card__message">На данный момент у вас нет книг на руках. Вы можете выбрать интересующие издания в общем каталоге.</p>
      <div style="margin-top: var(--space-md);">
        <a href="index.php" class="btn btn--primary">Перейти в каталог</a>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Инвентарный №</th>
              <th>Название книги</th>
              <th>Автор</th>
              <th>Дата выдачи</th>
              <th>Срок возврата до</th>
              <th>Статус</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($my_loans as $loan): ?>
              <?php
              $is_overdue = strtotime($loan['due_at']) < time();
              ?>
              <tr>
                <td><?= e($loan['inventory_number']) ?></td>
                <td>
                  <a href="book.php?id=<?= (int)$loan['book_id'] ?>" style="font-weight: 500;">
                    <?= e($loan['title']) ?>
                  </a>
                </td>
                <td><?= e($loan['author']) ?></td>
                <td><?= date('d.m.Y', strtotime($loan['borrowed_at'])) ?></td>
                <td style="<?= $is_overdue ? 'color: var(--color-danger); font-weight: 600;' : '' ?>">
                  <?= date('d.m.Y', strtotime($loan['due_at'])) ?>
                </td>
                <td>
                  <?php if ($is_overdue): ?>
                    <span class="badge" style="background-color: var(--color-danger); color: var(--text-title);">Просрочена</span>
                  <?php else: ?>
                    <span class="badge badge--success">На руках</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>