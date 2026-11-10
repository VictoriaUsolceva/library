<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="../css/components/buttons.css">
<link rel="stylesheet" href="../css/components/forms.css">
<link rel="stylesheet" href="../css/components/cards.css">
<link rel="stylesheet" href="../css/pages/auth.css">

<div class="auth-page">
  <div class="card auth-page__card">
    <h1 class="card__title auth-page__title">Авторизация</h1>
    <form action="../actions/login_action.php" method="POST" class="auth-page__form">
      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

      <div class="form-group">
        <label for="username" class="form-label">Имя пользователя</label>
        <input type="text" id="username" name="username" class="form-input" required autocomplete="username">
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Пароль</label>
        <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
      </div>

      <button type="submit" class="btn btn--primary auth-page__submit">Войти</button>
    </form>
  </div>
</div>