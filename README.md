# VivaMark — Movie Booking System

A PHP/MySQL movie ticket booking system with admin, employee, and customer roles, seat selection, OTP email verification, and booking management.

## Tech Stack
- PHP (mysqli)
- MySQL / MariaDB
- PHPMailer (SMTP email for OTP verification)
- Bootstrap / vanilla CSS & JS

## Project Structure
```
VivaMark/
├── admin-*.php              Admin pages
├── employee-*.php           Employee pages
├── database/
│   └── vivamark.sql         Full DB schema (import this first)
├── dbmoviebookingsystem.php DB connection config
├── mail_config.example.php  Template for SMTP credentials
├── mail_config.php          Your real SMTP credentials (NOT committed — see setup)
├── vendor/                  Composer dependencies (NOT committed — run composer install)
└── ...
```

## Setup

1. **Clone the repo** and place it in your local server's web root (e.g. `htdocs` for XAMPP).

2. **Import the database**
   - Create a database named `db_moviebookingsystem` in phpMyAdmin / MySQL Workbench.
   - Import `database/vivamark.sql` into it.

3. **Configure the database connection**
   - Open `dbmoviebookingsystem.php` and update `$servername`, `$username`, and `$password` to match your local MySQL setup.

4. **Configure email (SMTP)**
   - Copy `mail_config.example.php` to `mail_config.php`.
   - Fill in your own Gmail address and a [Gmail App Password](https://myaccount.google.com/apppasswords) (not your normal Gmail password).
   - `mail_config.php` is git-ignored and will never be pushed to GitHub.

5. **Install dependencies**
   ```
   composer install
   ```

6. Start your local server (e.g. XAMPP/Apache) and visit the project folder in your browser.

## Notes
- The original SMTP credentials used during development have been rotated/removed from this repo for security. Generate your own as described above.
