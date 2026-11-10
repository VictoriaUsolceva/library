<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

init_session();

function check_auth(): void
{
  if (empty($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
  }
}

function check_librarian_gate(): void
{
  check_auth();

  if (($_SESSION['role'] ?? '') !== 'librarian') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      header('HTTP/1.1 403 Forbidden');
      exit;
    }

    header('Location: /index.php');
    exit;
  }
}
