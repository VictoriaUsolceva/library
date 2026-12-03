<?php

declare(strict_types=1);
$create_old = (is_array($book_form_old ?? null) && ($book_form_old['action'] ?? '') === 'create') ? $book_form_old : [];
$update_old = (is_array($book_form_old ?? null) && ($book_form_old['action'] ?? '') === 'update') ? $book_form_old : [];
$reopen_edit_id = isset($update_old['book_id']) ? (int)$update_old['book_id'] : null;
?>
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
        <input type="text" id="inventory_number" name="inventory_number" class="form-input" list="inventory-list" autocomplete="off" required>
        <datalist id="inventory-list">
          <?php foreach ($available_inventories as $inv): ?>
            <option value="<?= e($inv) ?>">
            <?php endforeach; ?>
        </datalist>
      </div>

      <div class="form-group">
        <label for="username" class="form-label">Логин студента (читателя)</label>
        <input type="text" id="username" name="username" class="form-input" list="readers-list" autocomplete="new-password" required>
        <datalist id="readers-list">
          <?php foreach ($readers_list as $user): ?>
            <option value="<?= e($user) ?>">
            <?php endforeach; ?>
        </datalist>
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

  <div class="card dashboard-page__section" style="margin-bottom: var(--space-xl);">
    <h2 class="dashboard-page__subtitle">Управление фондом книг</h2>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Название / Метаданные</th>
            <th>ISBN / Год</th>
            <th>Всего копий</th>
            <th>На полке</th>
            <th>Действия</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($catalog_books as $book): ?>
            <?php
            $b_id = (int)$book['id'];
            $is_edit_error = ($reopen_edit_id === $b_id);
            $edit_title = $is_edit_error ? (string)($update_old['title'] ?? $book['title']) : (string)$book['title'];
            $edit_author = $is_edit_error ? (string)($update_old['author'] ?? $book['author']) : (string)$book['author'];
            $edit_isbn = $is_edit_error ? (string)($update_old['isbn'] ?? $book['isbn']) : (string)$book['isbn'];
            $edit_genre = $is_edit_error ? (string)($update_old['genre'] ?? $book['genre']) : (string)$book['genre'];
            $edit_description = $is_edit_error ? (string)($update_old['description'] ?? $book['description']) : (string)($book['description'] ?? '');
            $edit_year = $is_edit_error ? (string)($update_old['year'] ?? $book['year']) : (string)$book['year'];
            ?>
            <tr>
              <td>
                <strong><?= e($book['title']) ?></strong><br>
                <span style="font-size:0.85rem; color: var(--text-muted);"><?= e($book['author']) ?> | <?= e($book['genre']) ?></span>
              </td>
              <td><?= e($book['isbn']) ?><br><?= (int)$book['year'] ?></td>
              <td><?= (int)$book['total_copies'] ?></td>
              <td><?= (int)$book['available_copies'] ?></td>
              <td>
                <div style="display: flex; gap: var(--space-xs); flex-wrap: wrap;">
                  <button type="button" class="btn btn--primary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="document.getElementById('add-copy-modal-<?= $b_id ?>').showModal()">+ Копия</button>
                  <button type="button" class="btn btn--primary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem; background-color: var(--color-divider); color: var(--text-title);" onclick="document.getElementById('edit-book-modal-<?= $b_id ?>').showModal()">Править</button>
                  <button type="button" class="btn btn--danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;" onclick="document.getElementById('delete-book-modal-<?= $b_id ?>').showModal()">Удалить</button>
                </div>

                <dialog id="edit-book-modal-<?= $b_id ?>" class="card" style="max-width: 500px; width: 100%; border: 1px solid var(--border-color); background-color: var(--bg-primary); padding: var(--space-lg); border-radius: var(--radius-lg); color: var(--text-main);">
                  <h3 style="color: var(--text-title); margin-top:0;">Редактировать книгу</h3>
                  <?php if ($is_edit_error && !empty($error_message)): ?>
                    <div class="card card--danger" role="alert" style="border-left: 4px solid var(--color-danger); margin-bottom: var(--space-sm); padding: var(--space-xs) var(--space-sm);">
                      <p class="card__message" style="color: var(--text-title); margin: 0; font-size: 0.9rem; font-weight: 600;"><?= e($error_message) ?></p>
                    </div>
                  <?php endif; ?>
                  <form action="actions/crud_book.php" method="POST" style="display:flex; flex-direction:column; gap: var(--space-sm);">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="book_id" value="<?= $b_id ?>">
                    <input type="hidden" name="action" value="update">
                    <div class="form-group">
                      <label class="form-label">Название</label>
                      <input type="text" name="title" class="form-input" value="<?= e($edit_title) ?>" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label">Автор</label>
                      <input type="text" name="author" class="form-input" value="<?= e($edit_author) ?>" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label">ISBN</label>
                      <input type="text" name="isbn" class="form-input" value="<?= e($edit_isbn) ?>" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label">Жанр</label>
                      <input type="text" name="genre" class="form-input" value="<?= e($edit_genre) ?>" required>
                    </div>
                    <div class="form-group">
                      <label class="form-label">Описание</label>
                      <textarea name="description" class="form-input" rows="3" style="resize:vertical;"><?= e($edit_description) ?></textarea>
                    </div>
                    <div class="form-group">
                      <label class="form-label">Год издания</label>
                      <input type="number" name="year" class="form-input" min="1" max="2026" value="<?= e($edit_year) ?>" required>
                    </div>
                    <div style="display:flex; justify-content: flex-end; gap: var(--space-xs); margin-top: var(--space-sm);">
                      <button type="button" class="btn" style="background-color: var(--color-divider); color: var(--text-title);" onclick="document.getElementById('edit-book-modal-<?= $b_id ?>').close()">Отмена</button>
                      <button type="submit" class="btn btn--primary">Сохранить</button>
                    </div>
                  </form>
                </dialog>

                <dialog id="add-copy-modal-<?= $b_id ?>" class="card" style="max-width: 400px; border: 1px solid var(--border-color); background-color: var(--bg-primary); padding: var(--space-md); border-radius: var(--radius-lg); color: var(--text-main);">
                  <h3 style="color: var(--text-title); margin-top:0;">Добавить экземпляр</h3>
                  <p style="font-size:0.9rem;">Книга: «<?= e($book['title']) ?>»</p>
                  <form action="actions/add_instance_action.php" method="POST" style="display:flex; flex-direction:column; gap: var(--space-sm);">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="book_id" value="<?= $b_id ?>">
                    <div class="form-group">
                      <label class="form-label">Инвентарный номер</label>
                      <input type="text" name="inventory_number" class="form-input" placeholder="INV-XXXX" required>
                    </div>
                    <div style="display:flex; justify-content: flex-end; gap: var(--space-xs); margin-top: var(--space-sm);">
                      <button type="button" class="btn" style="background-color: var(--color-divider); color: var(--text-title);" onclick="document.getElementById('add-copy-modal-<?= $b_id ?>').close()">Отмена</button>
                      <button type="submit" class="btn btn--primary">Сохранить</button>
                    </div>
                  </form>
                </dialog>

                <dialog id="delete-book-modal-<?= $b_id ?>" class="card" style="max-width: 400px; border: 1px solid var(--border-color); background-color: var(--bg-primary); padding: var(--space-md); border-radius: var(--radius-lg); color: var(--text-main);">
                  <h3 style="color: var(--text-title); margin-top:0;">Удалить книгу?</h3>
                  <p style="font-size:0.9rem;">Удаление сотрет все физические копии книги: «<?= e($book['title']) ?>».</p>
                  <form action="actions/crud_book.php" method="POST" style="display:flex; justify-content: flex-end; gap: var(--space-xs); margin-top: var(--space-sm);">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="book_id" value="<?= $b_id ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="button" class="btn" style="background-color: var(--color-divider); color: var(--text-title);" onclick="document.getElementById('delete-book-modal-<?= $b_id ?>').close()">Отмена</button>
                    <button type="submit" class="btn btn--danger">Да, удалить</button>
                  </form>
                </dialog>
              </td>
            </tr>
            <?php if (!empty($copies_by_book[$b_id])): ?>
              <tr>
                <td colspan="5" style="background-color: rgba(255,255,255,0.02); padding: var(--space-xs) var(--space-sm);">
                  <div style="display:flex; gap: var(--space-md); flex-wrap:wrap; align-items:center; font-size: 0.85rem;">
                    <strong style="color:var(--text-muted);">Копии на учете:</strong>
                    <?php foreach ($copies_by_book[$b_id] as $copy): ?>
                      <div style="display:inline-flex; align-items:center; gap: var(--space-xs); background: rgba(0,0,0,0.2); padding: 2px 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-color);">
                        <span style="color: <?= $copy['status'] === 'available' ? 'var(--color-success)' : 'var(--color-danger)' ?>;">
                          <?= e($copy['inventory_number']) ?>
                        </span>
                        <form action="actions/add_instance_action.php" method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Удалить эту физическую копию из системы?');">
                          <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                          <input type="hidden" name="action" value="delete_copy">
                          <input type="hidden" name="copy_id" value="<?= (int)$copy['id'] ?>">
                          <button type="submit" style="background:none; border:none; color:var(--color-danger); cursor:pointer; font-weight:700; padding:0 2px;">&times;</button>
                        </form>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card dashboard-page__section" id="create-book-section" style="margin-bottom: var(--space-xl);">
    <h2 class="dashboard-page__subtitle">Добавить новую книгу в фонд</h2>
    <form action="actions/crud_book.php" method="POST" class="dashboard-page__form" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: var(--space-md); align-items: end;">
      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
      <input type="hidden" name="action" value="create">

      <div class="form-group">
        <label class="form-label">Название книги</label>
        <input type="text" name="title" class="form-input" value="<?= e((string)($create_old['title'] ?? '')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Автор</label>
        <input type="text" name="author" class="form-input" value="<?= e((string)($create_old['author'] ?? '')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-input" placeholder="978-X-XXXX-XXXX-X" value="<?= e((string)($create_old['isbn'] ?? '')) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Жанр</label>
        <input type="text" name="genre" class="form-input" value="<?= e((string)($create_old['genre'] ?? '')) ?>" required>
      </div>
      <div class="form-group" style="grid-column: span 2;">
        <label class="form-label">Аннотация / Описание</label>
        <input type="text" name="description" class="form-input" value="<?= e((string)($create_old['description'] ?? '')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Год издания</label>
        <input type="number" name="year" class="form-input" min="1" max="2026" value="<?= e((string)($create_old['year'] ?? '')) ?>" required>
      </div>
      <button type="submit" class="btn btn--primary" style="height: 44px; width: 100%;">Внести в каталог</button>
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

<?php if ($reopen_edit_id !== null): ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('edit-book-modal-<?= $reopen_edit_id ?>');
    if (modal && typeof modal.showModal === 'function') {
      modal.showModal();
    }
  });
</script>
<?php endif; ?>
