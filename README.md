# Healthcare Management System - Starter (PHP/MySQL + Bootstrap)

## Quick Start
1. Create database and tables:
   - Import `schema.sql` into MySQL (creates `hms_db`, tables, and demo users).

2. Configure DB credentials:
   - Edit `config.php` to match your MySQL user/password.

3. Run locally:
   - Place the `hms` folder in your PHP server root (e.g., `htdocs` or `www`).
   - Access `http://localhost/hms/login.php`

4. Demo logins (change ASAP):
   - Patient: `patient@example.com` / `password`
   - Doctor:  `doctor@example.com`  / `password`
   - Admin:   `admin@example.com`   / `password`

## Notes
- Passwords in `schema.sql` are **plain text** only to get you started.
- As soon as you log in as Admin, you should convert users to hashed passwords.
- All SQL queries use prepared statements to avoid SQL injection.
- Styling uses Bootstrap 5 (light mode) + a small custom CSS.

## Structure
- `index.php` - Homepage
- `login.php` - Login
- `patient_appointment.php` - Patient booking + list
- `doctor_dashboard.php` - Doctor schedule + status update
- `admin_dashboard.php` - Admin overview
- `actions/` - Form handlers
- `partials/` - Shared components (`header.php`, `footer.php`, `db.php`, `auth_guard.php`)
- `assets/` - CSS/JS

## To use hashed passwords
Update a user's password with PHP hash:

```php
$hash = password_hash('NEW_PASSWORD', PASSWORD_BCRYPT);
UPDATE users SET password = '$hash' WHERE email='patient@example.com';
```
