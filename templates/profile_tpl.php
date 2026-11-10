<?php

declare(strict_types=1); ?>
<link rel="stylesheet" href="../css/components/tables.css">
<link rel="stylesheet" href="../css/components/cards.css">
<link rel="stylesheet" href="../css/pages/profile.css">

<div class="container profile-page">
  <h1 class="profile-page__title">Личный кабинет читателя</h1>

  <div class="card profile-page__section">
    <h2 class="profile-page__subtitle">Книги на руках</h2>
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Инвентарный №</th>
            <th>Название книги</th>
            <th>Дата выдачи</th>
            <th>Срок возврата</th>
            <th>Статус</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>INV-00982</td>
            <td>Основы реляционных БД</td>
            <td>01.11.2026</td>
            <td>15.11.2026</td>
            <td><span class="badge badge--success">Активна</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>