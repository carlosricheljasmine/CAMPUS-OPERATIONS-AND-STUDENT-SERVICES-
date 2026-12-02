# Campus Operations and Student Services

A PHP + MySQL web portal for student services and campus operations with role-based access (admin, student, faculty).

## Structure
| Path | Purpose |
|---|---|
| `index.php`, `login.php`, `register.php`, `dashboard.php`, `logout.php` | Core pages |
| `config/` | Database connection |
| `admin/`, `student/`, `faculty/` | Role modules |
| `services/` | Student services module |
| `operations/` | Campus operations module |
| `includes/` | Reusable header, footer, auth helpers |
| `assets/` | CSS, JS, images |
| `database/` | SQL schema |
| `documentation/` | Project docs |

## Installation
1. Install XAMPP/WAMP/Laragon (PHP 8+ and MySQL).
2. Copy this folder to `htdocs` (or `www`).
3. Import `database/campus_db.sql` in phpMyAdmin.
4. Edit `config/database.php` with your DB credentials.
5. Open `http://localhost/Campus-Operations-and-Student-Services/`.
6. Register an account, then make it admin: `UPDATE users SET role='admin' WHERE email='you@example.com';`

If you use a different folder name, update `base_url()` in `includes/auth.php`.
