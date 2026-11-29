# Student LMS Web

A lightweight, standalone **PHP (PDO)** and **MySQL** Student Directory CRUD application featuring instant live search, course filters, summary metrics, modal previews, and CSV/JSON exports.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## Preview

![Student LMS Web Preview](docs/preview.png)

## Key Features

- **Directory & Summary Stats**: Displays total students, active courses, top course, and paginated records (`10` per page).
- **Live Filter & Quick-View Modal**: Instant client-side filtering alongside server-side NIC/name/course search and a modal detail viewer.
- **Full CRUD & Exports**: Registration, editing, CSRF-protected deletion, and filtered CSV/JSON exports (`export.php`).
- **Responsive Mobile Cards**: Table rows adapt cleanly into stacked cards on mobile viewports (`<= 768px`).
- **Demo Seed Data**: Pre-seeded with 8 sample student records across 4 courses in [`database/student_lms_db.sql`](database/student_lms_db.sql).

## Tech Stack

- **Backend**: PHP 8+ (PDO prepared statements)
- **Database**: MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript

## Quick Start

1. Clone the repository:
   ```bash
   git clone https://github.com/pushpikaodisha/student-lms-web.git
   ```
2. Import [`database/student_lms_db.sql`](database/student_lms_db.sql) into MySQL/MariaDB.
3. Configure credentials in `config/database.php` (or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see [`config/database.example.php`](config/database.example.php)).
4. Start a local server:
   ```bash
   php -S localhost:8000
   ```

## Project Structure

```text
student-lms-web/
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── config/
│   ├── database.example.php
│   └── database.php
├── database/
│   └── student_lms_db.sql
├── docs/
│   └── preview.png
├── create.php
├── delete.php
├── edit.php
├── export.php
├── index.php
└── README.md
```

## License

This project is licensed under the [MIT License](LICENSE).
