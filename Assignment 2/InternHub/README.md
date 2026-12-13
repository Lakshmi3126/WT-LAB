# InternHub – Internship Application Portal

A responsive PHP application form with HTML5 constraints, JavaScript/jQuery interactions, server-side PHP validation, PDF resume upload, and optional MySQL persistence.

## Features
- Personal, contact, 10th, 12th/PUC, undergraduate, internship preference and skills sections.
- Live age calculation from date of birth (18+).
- Expanded searchable CS skills grouped by category (programming, frontend, backend, databases, mobile, AI/data, cloud/DevOps, cybersecurity, design/testing).
- Resume filename and selected-file status preview before submission.
- 10th/12th percentage auto-calculation; obtained marks cannot exceed maximum marks.
- Passing-year sequence validation.
- Indian mobile number (10 digits, starts 6–9) and 6-digit PIN validation.
- CGPA range 0–10; graduation year checks.
- LinkedIn/GitHub URL checks, skill selection, PDF resume up to 2 MB.
- Client-side validation plus independent PHP server-side validation.
- Success page with application ID, summary, and explicit resume-upload confirmation.
- Optional MySQL storage.

## Requirements
- PHP 8.1+ (with `fileinfo`, `pdo`, and `pdo_mysql` extensions for MySQL mode)
- MySQL 8+ (optional)
- Apache/XAMPP/WAMP or PHP's built-in development server

## Run locally with PHP
1. Extract the ZIP into your web server folder (for XAMPP, `htdocs/InternHub`).
2. Start Apache.
3. Open `http://localhost/InternHub/`.

Alternative using PHP's built-in server:
```bash
cd InternHub
php -S localhost:8000
```
Then open `http://localhost:8000`.

## Enable MySQL storage
1. Import `database.sql` into MySQL using phpMyAdmin or the MySQL client.
2. Copy `config.example.php` to `config.php`.
3. Edit the username/password and DSN in `config.php`.
4. Ensure PHP's `pdo_mysql` extension is enabled.

Without `config.php`, the application still validates, uploads the PDF, and displays the success summary. The submission is kept in the session only; it is not a permanent application record.

## Upload folder
The application creates `uploads/` when needed. Ensure the web server can write to this folder. Uploaded resumes are stored under random filenames. In a production deployment, store uploads outside the public web root and add authentication/authorization before exposing them.

## Validation notes
- Date of birth must represent an age from 18 to 60.
- 10th passing year must be before 12th/PUC passing year.
- 12th passing year cannot be after expected graduation year.
- Percentages are calculated as `(marks obtained / maximum marks) × 100`.
- Cover letter is optional; if entered, it must be 50–1000 characters.
- The USN is optional because formats vary by institution.
- Internship availability date is intentionally not collected.
- Email uniqueness is indexed but duplicate prevention is not enabled in this starter project.

## Important
This is a learning/demo project, not a production hiring system. Before real deployment, add CSRF protection, rate limiting, duplicate-email handling, secure private resume storage, database error logging, privacy/retention policy, and stronger upload scanning.
