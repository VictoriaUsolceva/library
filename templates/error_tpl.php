<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ошибка системы | Library</title>
  <link rel="stylesheet" href="../css/base/main.css">
  <link rel="stylesheet" href="../css/components/cards.css">
  <link rel="stylesheet" href="../css/components/buttons.css">
  <link rel="stylesheet" href="../css/pages/error.css">
</head>

<body class="page-error">
  <main class="page-error__container">
    <div class="card page-error__card">
      <div class="page-error__icon" aria-hidden="true">
        <img src="../assets/icons/alert.svg" alt="" width="64" height="64">
      </div>
      <h1 class="card__title page-error__title">Упс! Что-то пошло не так</h1>
      <p class="card__message page-error__message">
        Запрашиваемая книга не найдена или база данных библиотеки временно недоступна.
      </p>

      <?php if (isset($errorMessage)): ?>
        <div class="card__debug page-error__debug">
          <pre class="card__debug-text page-error__debug-text"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></pre>
        </div>
      <?php endif; ?>

      <div class="page-error__actions">
        <a href="../index.php" class="btn btn--danger">Вернуться в каталог</a>
      </div>
    </div>
  </main>
</body>

</html>