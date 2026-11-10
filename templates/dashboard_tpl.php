<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/tables.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/dashboard.css">

<div class="container dashboard-page">
  <h1 class="dashboard-page__title">Панель библиотекаря</h1>

  <div class="card dashboard-page__issue-box">
    <h2 class="dashboard-page__subtitle">Оформить новую выдачу</h2>
    <form action="actions/issue_book.php" method="POST" class="dashboard-page__form">
      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
      <input type="hidden" name="action" value="issue">

      <div class="form-group">
        <label for="inventory_number" class="form-label">Инвентарный номер экземпляра</label>
        <input type="text" id="inventory_number" name="inventory_number" class="form-input" required>
      </div>

      <div class="form-group">
        <label for="username" class="form-label">Логин студента (читателя)</label>
        <input type="text" id="username" name="username" class="form-input" required>
      </div>

      <div class="form-group">
        <label for="days" class="form-label">Срок аренды (дней)</label>
        <select id="days" name="days" class="form-select">
          <option value="7">7 дней</option>
          <option value="14" selected>14 дней</option>
          <option value="30">30 дней</option>
        </select>
      </div>

      <button type="submit" class="btn btn--primary">Выдать книгу</button>
    </form>
  </div>

  <div class="dashboard-page__lists">
    <div class="card dashboard-page__list-section">
      <h2 class="dashboard-page__subtitle">Список выданных книг (Активные)</h2>
      <?php if (empty($active_borrows)): ?>
        <p class="card__message">Нет активных выдач.</p>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>Экземпляр</th>
                <th>Книга</th>
                <th>Читатель</th>
                <th>Срок до</th>
                <th>Действие</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($active_borrows as $row): ?>
                <tr>
                  <td><?= e($row['inventory_number']) ?></td>
                  <td><?= e($row['title']) ?></td>
                  <td><?= e($row['username']) ?></td>
                  <td><?= date('d.m.Y', strtotime($row['due_at'])) ?></td>
                  <td>
                    <form action="actions/issue_book.php" method="POST">
                      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                      <input type="hidden" name="action" value="return">
                      <input type="hidden" name="borrow_id" value="<?= (int)$row['id'] ?>">
                      <button type="submit" class="btn btn--primary" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">Отметить возврат</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <div class="card dashboard-page__list-section">
      <h2 class="dashboard-page__subtitle">Список возвращенных книг (Архив)</h2>
      <?php if (empty($archive_borrows)): ?>
        <p class="card__message">Архив пуст.</p>
      <?php else: ?>
        <div class="table-wrapper">
          <table class="table">
            <thead>
              <tr>
                <th>Экземпляр</th>
                <th>Книга</th>
                <th>Читатель</th>
                <th>Выдано</th>
                <th>Возвращено</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($archive_borrows as $row): ?>
                <tr>
                  <td><?= e($row['inventory_number']) ?></td>
                  <td><?= e($row['title']) ?></td>
                  <td><?= e($row['username']) ?></td>
                  <td><?= date('d.m.Y', strtotime($row['borrowed_at'])) ?></td>
                  <td><?= date('d.m.Y H:i', strtotime($row['returned_at'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>