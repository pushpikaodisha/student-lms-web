# Student LMS Web

A lightweight, standalone PHP (PDO) and MySQL Student Management CRUD application for managing student enrollments, course filters, and NIC-based lookups.

## Features

- **Student Directory & Stats**: Summary cards (total students, active courses, top course), pagination, and responsive mobile card table layout.
- **Live Filter & Quick-View Modal**: Instant on-page search filtering and modal detail inspection (`assets/js/main.js`).
- **Full CRUD & Export**: Student registration, editing, CSRF-protected deletion, and CSV/JSON export (`export.php`).
- **Demo Seed Data**: Pre-seeded with 8 sample student records across 4 courses (`database/student_lms_db.sql`).

## Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/<username>/student-lms-web.git
   ```
2. Import [`database/student_lms_db.sql`](database/student_lms_db.sql) into MySQL/MariaDB.
3. Update credentials in `config/database.php` (or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see `config/database.example.php`).
4. Serve via Apache/Nginx/PHP built-in server (`php -S localhost:8000`).
