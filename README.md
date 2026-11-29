# Student LMS Web

> Lightweight Student Directory CRUD with Live Filter, Modal & Exports

![PHP 8+ (PDO)](https://img.shields.io/badge/PHP_8%2B_(PDO)-1e293b?style=flat-square) ![MySQL 8](https://img.shields.io/badge/MySQL_8-1e293b?style=flat-square) ![Vanilla ES6 JS](https://img.shields.io/badge/Vanilla_ES6_JS-1e293b?style=flat-square) ![CSV / JSON Export](https://img.shields.io/badge/CSV_%2F_JSON_Export-1e293b?style=flat-square) ![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

![Student LMS Web Official Banner](docs/banner.svg)

## 📌 Executive Overview

Standalone PHP (PDO) and MySQL Student Directory CRUD application featuring instant client-side filtering, course dropdown filters, summary KPI cards, quick-view modals, pagination, and CSV/JSON exports.

### Key Features
- Summary metrics cards (total students, active courses, top course) and paginated directory (`10` rows/page)
- Instant on-page live search paired with server-side NIC/name/course filtering
- Quick-view student detail modal (`assets/js/main.js`) and responsive mobile card rows (`<= 768px`)
- Full CRUD with PDO prepared statements, XSS escaping, CSRF-protected deletion, and CSV/JSON export (`export.php`)
- Pre-seeded with 8 sample student records across 4 courses in `database/student_lms_db.sql`

---

## 🏛️ System Architecture

![Student LMS Web Architecture Diagram](docs/diagram.svg)

---

## 📷 Live Application Interface

Below is a genuine live capture rendered from the running local application:

![Student LMS Web Live Interface](docs/preview.png)

---

## 🛠️ Tech Stack

- **PHP 8+ (PDO)**
- **MySQL / MariaDB (InnoDB)**
- **HTML5 & Responsive CSS3**
- **Vanilla ES6 JavaScript**

---

## 🚀 How to Run

1. **Clone the repository:**
   ```bash
   git clone https://github.com/pushpikaodisha/student-lms-web.git
   cd student-lms-web
   ```

2. Import `database/student_lms_db.sql` into MySQL and configure `config/database.php` (or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

3. Serve locally with `php -S localhost:8000`.

---

## 👨‍💻 Author & Lead Maintainer

<table>
  <tr>
    <td align="center" width="150" valign="middle">
      <a href="https://github.com/pushpikaodisha">
        <img src="https://github.com/pushpikaodisha.png" width="105" height="105" style="border-radius: 50%;" alt="Pushpika Odisha" />
      </a>
      <br /><br />
      <b>Pushpika Odisha</b><br />
      <sub><i>Full-Stack Engineer</i></sub>
    </td>
    <td valign="top">
      <p>
        Designed, engineered, and maintained by <b>Pushpika Odisha</b>. Full-Stack Engineer focused on building scalable web architectures, robust backend systems, and responsive, high-performance digital experiences.
      </p>
      <p>
        <a href="https://github.com/pushpikaodisha"><img src="https://img.shields.io/badge/GitHub-pushpikaodisha-181717?style=flat-square&amp;logo=github&amp;logoColor=white" alt="GitHub Profile" /></a>
        <a href="mailto:pushpikaodisha.contact@gmail.com"><img src="https://img.shields.io/badge/Email-pushpikaodisha.contact%40gmail.com-EA4335?style=flat-square&amp;logo=gmail&amp;logoColor=white" alt="Contact Email" /></a>
        <a href="https://github.com/pushpikaodisha?tab=repositories"><img src="https://img.shields.io/badge/Portfolio-Featured_Repositories-2563EB?style=flat-square&amp;logo=codeforces&amp;logoColor=white" alt="Portfolio" /></a>
      </p>
    </td>
  </tr>
</table>

---

## 📄 License

Distributed under the **MIT License**.
