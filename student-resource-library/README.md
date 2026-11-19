# Collaborative Student Resource Exchange Library

PHP + MySQL mini project extracted from the uploaded project report.

## Requirements
- XAMPP (Apache + MySQL) or PHP 8+ with PDO MySQL enabled
- MySQL 5.7+ / MariaDB 10.4+
- A modern browser

## Run in VS Code with XAMPP
1. Copy this `student-resource-library` folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/schema.sql`, and run the import.
5. Check `includes/config.php`. Default XAMPP settings are:
   - DB_HOST: `localhost`
   - DB_NAME: `student_resource_library`
   - DB_USER: `root`
   - DB_PASS: empty
6. Open the project folder in VS Code.
7. Visit `http://localhost/student-resource-library/`.

## Sample login
- Email: `aman@example.com`
- Password: `password123`

Other sample accounts:
- `bhakti@example.com`
- `arpit@example.com`
- `aalok@example.com`

All sample accounts use password `password123`.

## Main folders
- `includes/` — database connection, authentication helpers, shared header/footer and resource card
- `assets/css/` — stylesheet
- `assets/js/` — browser-side JavaScript
- `database/` — SQL schema and sample data
- `uploads/` — uploaded files at runtime

## Notes
- This is a PHP project; do not run it using VS Code's Live Server extension.
- Use Apache through XAMPP so PHP executes.
- The source files are transcribed from the supplied report. Please check the project in your local PHP/MySQL environment before demonstration.
