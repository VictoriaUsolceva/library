
INSERT INTO users (id, username, password_hash, role) VALUES
(1, 'librarian_ivan', '$2y$10$wE96mE68rEup9fJbK.78Ue7G3A5bKx.6v.hCg7M/iS2Yg7d7YFqy2', 'librarian'),
(2, 'student_petr', '$2y$10$wE96mE68rEup9fJbK.78Ue7G3A5bKx.6v.hCg7M/iS2Yg7d7YFqy2', 'reader');

INSERT INTO books (id, title, author, isbn, genre, description, year, image) VALUES
(1, 'Основы реляционных баз данных', 'И. И. Иванов', '978-5-97060-123-4', 'Научная литература', 'Подробное руководство по проектированию реляционных моделей данных и нормализации.', 2024, 'assets/images/book-placeholder.png'),
(2, 'Чистый код', 'Роберт Мартин', '978-5-4461-0222-2', 'Программирование', 'Книга посвящена искусству написания хорошего, читаемого и поддерживаемого кода.', 2023, 'assets/images/book-placeholder.png'),
(3, 'Архитектура корпоративных приложений', 'Мартин Фаулер', '978-5-8459-0555-0', 'Программирование', 'Разбор основных шаблонов проектирования сложных информационных систем.', 2025, 'assets/images/book-placeholder.png'),
(4, 'Введение в алгоритмы', 'Томас Кормен', '978-5-90710-444-4', 'Алгоритмы', 'Фундаментальный труд по анализу, построению и оптимизации базовых алгоритмов.', 2022, 'assets/images/book-placeholder.png'),
(5, 'Совершенный код', 'Стив Макконнелл', '978-5-7502-0111-1', 'Программирование', 'Практическое руководство по конструированию программного обеспечения.', 2024, 'assets/images/book-placeholder.png');

INSERT INTO book_copies (id, book_id, inventory_number, status) VALUES
(1, 1, 'INV-2026-001', 'available'),
(2, 1, 'INV-2026-002', 'borrowed'),
(3, 2, 'INV-2026-003', 'available'),
(4, 3, 'INV-2026-004', 'available'),
(5, 4, 'INV-2026-005', 'maintenance'),
(6, 5, 'INV-2026-006', 'available');

INSERT INTO borrows (id, copy_id, user_id, borrowed_at, due_at, returned_at) VALUES
(1, 2, 2, '2026-11-01 10:00:00', '2026-11-15 10:00:00', NULL);
