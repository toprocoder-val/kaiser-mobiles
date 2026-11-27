# Kaiser Mobiles — Web Technologies Project

## Requirements
- PHP 8.1 or later
- MySQL 8 / MariaDB
- XAMPP (recommended for local development)

## Run locally
1. Copy this project folder into `C:/xampp/htdocs/`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/schema.sql`.
5. Check database credentials in `config.php` (default XAMPP root with blank password).
6. Open `http://localhost/01_Kaiser_Mobiles/`.
7. Register an account.
8. In phpMyAdmin, run the promotion query shown at the bottom of `database/schema.sql`, replacing the email with your registered email.
9. Log in and open Dashboard.

## Included features
- Responsive HTML/CSS layout
- JavaScript required-field and email validation
- PHP registration and login with password hashing
- PDO prepared statements for database access
- Admin-only dashboard and record listing
- Record editing and updating
- Record deletion
- Public form submission and MySQL insertion

## Important remaining production checks
- Configure a strong database password and environment-specific credentials.
- Add CSRF tokens and rate limiting before public production use.
- Test create, read, update and delete operations end-to-end.
- Configure HTTPS and secure cookie settings on hosting.
- Do not deploy with default local database credentials.
- Create genuine screenshots from the running application.
