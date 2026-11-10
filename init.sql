CREATE DATABASE IF NOT EXISTS library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library;

DROP TABLE IF EXISTS borrows;
DROP TABLE IF EXISTS book_copies;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('librarian', 'reader') NOT NULL DEFAULT 'reader',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE books (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(17) NOT NULL UNIQUE,
    genre VARCHAR(100) NOT NULL,
    description TEXT,
    year INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    
    CONSTRAINT chk_book_year CHECK (year > 0 AND year <= 2026)
) ENGINE=InnoDB;

CREATE TABLE book_copies (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    book_id BIGINT NOT NULL,
    inventory_number VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('available', 'borrowed', 'maintenance') NOT NULL DEFAULT 'available',
    
    CONSTRAINT fk_book_copies_book_id 
        FOREIGN KEY (book_id) REFERENCES books(id) 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE borrows (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    copy_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    borrowed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_at TIMESTAMP NOT NULL,
    returned_at TIMESTAMP NULL,
    
    CONSTRAINT chk_borrows_dates CHECK (due_at >= borrowed_at),
    CONSTRAINT chk_actual_return_date CHECK (returned_at IS NULL OR returned_at >= borrowed_at),

    CONSTRAINT fk_borrows_copy_id 
        FOREIGN KEY (copy_id) REFERENCES book_copies(id) 
        ON DELETE CASCADE,
        
    CONSTRAINT fk_borrows_user_id 
        FOREIGN KEY (user_id) REFERENCES users(id) 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_author ON books(author);
CREATE INDEX idx_books_genre ON books(genre);
