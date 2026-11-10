<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/auth.css">

<div class="auth-page">
  <div class="card auth-page__card">
    <h1 class="card__title auth-page__title">Регистрация</h1>
    <form action="actions/register_action.php" method="POST" class="auth-page__form" onsubmit="if(document.getElementById('password').value !== document.getElementById('password_confirm').value){ alert('Пароли не совпадают!'); return false; }">
      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

      <div class="form-group">
        <label for="username" class="form-label">Имя пользователя</label>
        <input type="text" id="username" name="username" class="form-input" required autocomplete="username">
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Пароль</label>
        <input type="password" id="password" name="password" class="form-input" required autocomplete="new-password">
      </div>

      <div class="form-group">
        <label for="password_confirm" class="form-label">Подтверждение пароля</label>
        <input type="password" id="password_confirm" name="password_confirm" class="form-input" required autocomplete="new-password">
      </div>

      <button type="submit" class="btn btn--primary auth-page__submit">Создать аккаунт</button>
    </form>
    <!-- FIXME: стили убрать в отдельные папки -->
    <div style="margin-top: var(--space-md); text-align: center;">
      <a href="login.php" class="header__link">Уже есть аккаунт? Войти</a>
    </div>
  </div>
</div>