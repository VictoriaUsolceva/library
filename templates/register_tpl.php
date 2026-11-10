<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="css/components/buttons.css">
<link rel="stylesheet" href="css/components/forms.css">
<link rel="stylesheet" href="css/components/cards.css">
<link rel="stylesheet" href="css/pages/auth.css">

<div class="auth-page">
  <div class="card auth-page__card">
    <h1 class="card__title auth-page__title">Регистрация</h1>

    <div id="js-error-block" class="card card--danger" role="alert" style="<?= $error_message ? 'display: block;' : 'display: none;' ?> border-left: 4px solid var(--color-danger); margin-bottom: var(--space-md); padding: var(--space-sm);">
      <p id="js-error-text" class="card__message" style="color: var(--text-title); margin: 0; font-weight: 600; font-size: 0.95rem;"><?= e($error_message ?? '') ?></p>
    </div>

    <form action="actions/register_action.php" method="POST" id="register-form" class="auth-page__form">
      <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

      <div class="form-group">
        <label for="username" class="form-label">Имя пользователя</label>
        <input type="text" id="username" name="username" class="form-input" value="<?= e($old_username) ?>" minlength="4" maxlength="50" pattern="^[a-zA-Z0-9_а-яА-ЯёЁ]+$" required autocomplete="username">
      </div>

      <div class="form-group" style="position: relative;">
        <label for="password" class="form-label">Пароль</label>
        <div style="position: relative; display: flex; align-items: center;">
          <input type="password" id="password" name="password" class="form-input" style="width: 100%; padding-right: 40px;" minlength="6" required autocomplete="new-password">
          <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)" style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; padding: 0;" aria-label="Показать пароль">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label for="password_confirm" class="form-label">Подтверждение пароля</label>
        <div style="position: relative; display: flex; align-items: center;">
          <input type="password" id="password_confirm" name="password_confirm" class="form-input" style="width: 100%; padding-right: 40px;" required autocomplete="new-password">
          <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirm', this)" style="position: absolute; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; padding: 0;" aria-label="Показать подтверждение пароля">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
        <span id="match-indicator" style="font-size: 0.85rem; margin-top: 4px; display: none; font-weight: 500;"></span>
      </div>

      <button type="submit" id="submit-btn" class="btn btn--primary auth-page__submit">Создать аккаунт</button>
    </form>

    <div style="margin-top: var(--space-md); text-align: center;">
      <a href="login.php" class="header__link">Уже есть аккаунт? Войти</a>
    </div>
  </div>
</div>

<script>
  function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
      input.type = 'text';
      btn.innerHTML = `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;
    } else {
      input.type = 'password';
      btn.innerHTML = `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    const pwd = document.getElementById('password');
    const pwdConfirm = document.getElementById('password_confirm');
    const indicator = document.getElementById('match-indicator');
    const submitBtn = document.getElementById('submit-btn');
    const errorBlock = document.getElementById('js-error-block');
    const errorText = document.getElementById('js-error-text');

    let errorTimeout;
    let indicatorTimeout;

    function autoHideElement(element, timeoutRef) {
      clearTimeout(timeoutRef);
      element.classList.remove('fade-out');
      return setTimeout(() => {
        element.classList.add('fade-out');
        setTimeout(() => {
          element.style.display = 'none';
          element.classList.remove('fade-out');
        }, 500);
      }, 5000);
    }

    if (errorBlock.style.display === 'block') {
      errorTimeout = autoHideElement(errorBlock, errorTimeout);
    }

    function validatePasswords() {
      if (pwdConfirm.value === '') {
        indicator.style.display = 'none';
        submitBtn.disabled = false;
        return;
      }

      indicator.style.display = 'block';
      indicator.classList.remove('fade-out');

      if (pwd.value === pwdConfirm.value) {
        indicator.textContent = 'Пароли совпадают';
        indicator.style.color = 'var(--color-success)';
        submitBtn.disabled = false;
        indicatorTimeout = autoHideElement(indicator, indicatorTimeout);
      } else {
        indicator.textContent = 'Пароли не совпадают';
        indicator.style.color = 'var(--color-danger)';
        submitBtn.disabled = true;
        clearTimeout(indicatorTimeout);
      }
    }

    pwd.addEventListener('input', validatePasswords);
    pwdConfirm.addEventListener('input', validatePasswords);

    form.addEventListener('submit', (e) => {
      if (pwd.value !== pwdConfirm.value) {
        e.preventDefault();
        errorText.textContent = 'Введенные пароли не совпадают.';
        errorBlock.style.display = 'block';
        errorTimeout = autoHideElement(errorBlock, errorTimeout);
      }
    });
  });
</script>