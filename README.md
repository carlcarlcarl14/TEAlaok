# TEAlaok

TEAlaok is a PHP and MySQL milk tea ordering web application with customer and admin interfaces.

## Features

- User registration and login
- Product browsing with images and pricing
- Order submission
- Team section
- Admin dashboard with CRUD management for admins, users, products, orders, and team members

## Tech Stack

- PHP (procedural)
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- Font Awesome

## Requirements

- PHP 8.x (or compatible)
- MySQL / MariaDB
- Apache (XAMPP recommended)

## Local Setup

1. Place the project in your web root (example: `c:\xampp\htdocs\tealaok`).
2. Start Apache and MySQL in XAMPP.
3. Create/import the database:
   - Open phpMyAdmin.
   - Import `tealaok_db.sql`.
4. Confirm DB connection settings in:
   - `database.php`
   - `admin/database.php`
5. Open the app:
   - User side: `http://localhost/tealaok/login.php`
   - Admin side: `http://localhost/tealaok/admin/adminLogin.php`

## Sample Admin Login

- Username: `admin`
- Password: `admin`

## Default Database Name

- `tealaok_db`

## Notes

- This project currently includes sample data in `tealaok_db.sql`.
- For production use, review security hardening (prepared statements, stricter validation, and secure credential handling).
