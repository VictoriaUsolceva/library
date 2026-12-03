<?php

declare(strict_types=1);

class LibraryRepository
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function findUserByUsername(string $username): ?array
  {
    $stmt = $this->pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :username');
    $stmt->execute(['username' => trim($username)]);
    $user = $stmt->fetch();
    return $user ?: null;
  }

  public function createUser(string $username, string $passwordHash): bool
  {
    $stmt = $this->pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :password_hash, \'reader\')');
    return $stmt->execute(['username' => trim($username), 'password_hash' => $passwordHash]);
  }

  public function getCatalogBooks(string $search, string $genre, int $limit, int $offset): array
  {
    $where_clauses = [];
    $params = [];

    if ($search !== '') {
      $where_clauses[] = '(title LIKE :search_title OR author LIKE :search_author)';
      $params['search_title'] = '%' . $search . '%';
      $params['search_author'] = '%' . $search . '%';
    }

    if ($genre !== '') {
      $where_clauses[] = 'genre = :genre';
      $params['genre'] = $genre;
    }

    $where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
    $sql = "SELECT id, title, author, isbn, genre, description, year, image FROM books $where_sql LIMIT :limit OFFSET :offset";

    $stmt = $this->pdo->prepare($sql);
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value);
    }
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
  }

  public function getCatalogCount(string $search, string $genre): int
  {
    $where_clauses = [];
    $params = [];

    if ($search !== '') {
      $where_clauses[] = '(title LIKE :search_title OR author LIKE :search_author)';
      $params['search_title'] = '%' . $search . '%';
      $params['search_author'] = '%' . $search . '%';
    }

    if ($genre !== '') {
      $where_clauses[] = 'genre = :genre';
      $params['genre'] = $genre;
    }

    $where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
    $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM books $where_sql");
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
  }

  public function getDistinctGenres(): array
  {
    $stmt = $this->pdo->query("SELECT DISTINCT genre FROM books WHERE genre IS NOT NULL AND genre != ''");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
  }

  public function getAllBooksWithStats(): array
  {
    $stmt = $this->pdo->query('
            SELECT b.*, 
                   COUNT(bc.id) as total_copies,
                   SUM(CASE WHEN bc.status = \'available\' THEN 1 ELSE 0 END) as available_copies
            FROM books b
            LEFT JOIN book_copies bc ON b.id = bc.book_id
            GROUP BY b.id
            ORDER BY b.title ASC
        ');
    return $stmt->fetchAll();
  }

  public function isIsbnExists(string $isbn, ?int $excludeBookId = null): bool
  {
    if ($excludeBookId !== null) {
      $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM books WHERE isbn = :isbn AND id != :id');
      $stmt->execute(['isbn' => trim($isbn), 'id' => $excludeBookId]);
    } else {
      $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM books WHERE isbn = :isbn');
      $stmt->execute(['isbn' => trim($isbn)]);
    }
    return (int)$stmt->fetchColumn() > 0;
  }

  public function createBook(string $title, string $author, string $isbn, string $genre, string $description, int $year): bool
  {
    try {
      $stmt = $this->pdo->prepare('INSERT INTO books (title, author, isbn, genre, description, year, image) VALUES (:title, :author, :isbn, :genre, :description, :year, \'assets/images/book-placeholder.png\')');
      return $stmt->execute([
        'title' => $title,
        'author' => $author,
        'isbn' => $isbn,
        'genre' => $genre,
        'description' => $description,
        'year' => $year
      ]);
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        return false;
      }
      throw $e;
    }
  }

  public function updateBook(int $id, string $title, string $author, string $isbn, string $genre, string $description, int $year): bool
  {
    try {
      $stmt = $this->pdo->prepare('UPDATE books SET title = :title, author = :author, isbn = :isbn, genre = :genre, description = :description, year = :year WHERE id = :id');
      return $stmt->execute([
        'title' => $title,
        'author' => $author,
        'isbn' => $isbn,
        'genre' => $genre,
        'description' => $description,
        'year' => $year,
        'id' => $id
      ]);
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        return false;
      }
      throw $e;
    }
  }

  public function hasActiveLoans(int $book_id): bool
  {
    $stmt = $this->pdo->prepare('
            SELECT COUNT(*) 
            FROM book_copies bc
            JOIN borrows b ON bc.id = b.copy_id
            WHERE bc.book_id = :book_id AND b.returned_at IS NULL
        ');
    $stmt->execute(['book_id' => $book_id]);
    return (int)$stmt->fetchColumn() > 0;
  }

  public function deleteBook(int $id): bool
  {
    try {
      $stmt = $this->pdo->prepare('DELETE FROM books WHERE id = :id');
      return $stmt->execute(['id' => $id]);
    } catch (PDOException $e) {
      if ($e->getCode() === '23000') {
        return false;
      }
      throw $e;
    }
  }

  public function findCopyByInventoryNumber(string $inventory_number): ?array
  {
    $stmt = $this->pdo->prepare('SELECT id, book_id, inventory_number, status FROM book_copies WHERE inventory_number = :inventory_number');
    $stmt->execute(['inventory_number' => trim($inventory_number)]);
    $copy = $stmt->fetch();
    return $copy ?: null;
  }

  public function getCopyStatus(int $copy_id): ?string
  {
    $stmt = $this->pdo->prepare('SELECT status FROM book_copies WHERE id = :id');
    $stmt->execute(['id' => $copy_id]);
    $status = $stmt->fetchColumn();
    return $status ?: null;
  }

  public function addCopy(int $book_id, string $inventory_number): bool
  {
    $stmt = $this->pdo->prepare('INSERT INTO book_copies (book_id, inventory_number, status) VALUES (:book_id, :inventory_number, \'available\')');
    return $stmt->execute(['book_id' => $book_id, 'inventory_number' => trim($inventory_number)]);
  }

  public function deleteCopy(int $copy_id): bool
  {
    $stmt = $this->pdo->prepare('DELETE FROM book_copies WHERE id = :id');
    return $stmt->execute(['id' => $copy_id]);
  }

  public function transactionalIssueBook(string $inventory_number, int $user_id, int $days): bool
  {
    try {
      $this->pdo->beginTransaction();

      $stmt = $this->pdo->prepare('SELECT id, status FROM book_copies WHERE inventory_number = :inventory_number FOR UPDATE');
      $stmt->execute(['inventory_number' => trim($inventory_number)]);
      $copy = $stmt->fetch();

      if (!$copy || $copy['status'] !== 'available') {
        $this->pdo->rollBack();
        return false;
      }

      $update = $this->pdo->prepare('UPDATE book_copies SET status = \'borrowed\' WHERE id = :id');
      $update->execute(['id' => $copy['id']]);

      $due_at = date('Y-m-d H:i:s', strtotime("+$days days"));
      $insert = $this->pdo->prepare('INSERT INTO borrows (copy_id, user_id, due_at) VALUES (:copy_id, :user_id, :due_at)');
      $insert->execute([
        'copy_id' => $copy['id'],
        'user_id' => $user_id,
        'due_at' => $due_at
      ]);

      $this->pdo->commit();
      return true;
    } catch (Exception $e) {
      $this->pdo->rollBack();
      return false;
    }
  }

  public function transactionalReturnBook(int $borrow_id): bool
  {
    try {
      $this->pdo->beginTransaction();

      $stmt = $this->pdo->prepare('SELECT copy_id FROM borrows WHERE id = :id AND returned_at IS NULL FOR UPDATE');
      $stmt->execute(['id' => $borrow_id]);
      $borrow = $stmt->fetch();

      if (!$borrow) {
        $this->pdo->rollBack();
        return false;
      }

      $update_borrow = $this->pdo->prepare('UPDATE borrows SET returned_at = CURRENT_TIMESTAMP WHERE id = :id');
      $update_borrow->execute(['id' => $borrow_id]);

      $update_copy = $this->pdo->prepare('UPDATE book_copies SET status = \'available\' WHERE id = :copy_id');
      $update_copy->execute(['copy_id' => $borrow['copy_id']]);

      $this->pdo->commit();
      return true;
    } catch (Exception $e) {
      $this->pdo->rollBack();
      return false;
    }
  }

  public function findBookById(int $id): ?array
  {
    $stmt = $this->pdo->prepare('SELECT id, title, author, isbn, genre, description, year, image FROM books WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $book = $stmt->fetch();
    return $book ?: null;
  }

  public function getBookCopies(int $book_id): array
  {
    $stmt = $this->pdo->prepare('SELECT id, inventory_number, status FROM book_copies WHERE book_id = :book_id ORDER BY inventory_number ASC');
    $stmt->execute(['book_id' => $book_id]);
    return $stmt->fetchAll();
  }

  public function getActiveBorrows(): array
  {
    $stmt = $this->pdo->query('
            SELECT b.id, b.borrowed_at, b.due_at, bc.inventory_number, u.username, books.title
            FROM borrows b
            JOIN book_copies bc ON b.copy_id = bc.id
            JOIN books ON bc.book_id = books.id
            JOIN users u ON b.user_id = u.id
            WHERE b.returned_at IS NULL
            ORDER BY b.borrowed_at DESC
        ');
    return $stmt->fetchAll();
  }

  public function getArchiveBorrows(int $limit = 50): array
  {
    $stmt = $this->pdo->prepare('
            SELECT b.id, b.borrowed_at, b.returned_at, bc.inventory_number, u.username, books.title
            FROM borrows b
            JOIN book_copies bc ON b.copy_id = bc.id
            JOIN books ON bc.book_id = books.id
            JOIN users u ON b.user_id = u.id
            WHERE b.returned_at IS NOT NULL
            ORDER BY b.returned_at DESC
            LIMIT :limit
        ');
    $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
  }

  public function getAllCopiesGroupedByBook(): array
  {
    $stmt = $this->pdo->query('SELECT id, book_id, inventory_number, status FROM book_copies ORDER BY inventory_number ASC');
    $all_copies = $stmt->fetchAll();

    $copies_by_book = [];
    foreach ($all_copies as $copy) {
      $copies_by_book[(int)$copy['book_id']][] = $copy;
    }
    return $copies_by_book;
  }

  public function getAvailableInventoryNumbers(): array
  {
    $stmt = $this->pdo->query('SELECT inventory_number FROM book_copies WHERE status = \'available\' ORDER BY inventory_number ASC');
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
  }

  public function getReaderUsernames(): array
  {
    $stmt = $this->pdo->query('SELECT username FROM users WHERE role = \'reader\' ORDER BY username ASC');
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
  }
}
