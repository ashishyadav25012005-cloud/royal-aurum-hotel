# Royal Aurum Hotel Management System

A PHP 8.2 + MySQL/MariaDB hotel management starter for XAMPP, using PDO, Bootstrap 5, HTML, CSS and JavaScript.

## Features
- Shared user/admin login and user registration; role-based access.
- Admin dashboard and management for rooms, room types, restaurant menu, bookings, restaurant orders and user accounts.
- User-facing room browsing, booking creation, restaurant menu and order creation.
- Booking status controls and CRUD pages.
- Responsive metallic black, white and gold theme, motion effects and 3D hover cards.
- Password hashing, prepared SQL statements, CSRF protection, server-side validation and output escaping.

## Install on XAMPP
1. Extract this folder into `C:\xampp\htdocs\royal_aurum_hotel`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `database/schema.sql`.
4. Edit `config/config.php` if your MySQL credentials differ. Default XAMPP settings: user `root`, blank password.
5. Open `http://localhost/royal_aurum_hotel/`.
6. Register a normal account from Sign up.
7. To create the first admin, register normally, then in phpMyAdmin run:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
   Sign out and sign in again.

## Notes
- This is a local development starter, not a payment-ready production booking platform.
- Before deployment, configure HTTPS, secure cookies, backups, rate limiting, email verification, audit logging and a proper secrets environment.
- A booking overlap check is included for the chosen room and dates. For high concurrency, add transactional locking or a robust inventory strategy.
