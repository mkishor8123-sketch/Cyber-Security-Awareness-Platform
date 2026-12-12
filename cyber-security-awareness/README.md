# Cyber Security Awareness Platform

A beginner-friendly responsive website for learning about phishing, digital arrest scams, malicious applications, suspicious URLs, and basic cybersecurity safety.

## Features

- Responsive blue, white, and light-grey interface
- Phishing, digital arrest, and malicious-app education pages
- Server-side cyber quiz with stored scores
- Scam report and feedback forms
- Basic suspicious URL warning checks
- Protected administrator login and dashboard
- Prepared PDO database queries and CSRF protection
- Safe XSS escaping for displayed user data

## Technologies

- HTML5, CSS3, JavaScript
- PHP
- MySQL
- XAMPP (Apache and MySQL)
- Git and GitHub

## Requirements

- XAMPP with Apache and MySQL
- PHP 8.1 or newer
- MySQL/MariaDB
- Git optional for version control

## XAMPP Installation

1. Install XAMPP from the official Apache Friends website.
2. Open XAMPP Control Panel.
3. Start Apache and MySQL.
4. Copy the `cyber-security-awareness` folder into `C:\xampp\htdocs\`.

## Database Setup

1. Open `http://localhost/phpmyadmin`.
2. Import `database/database.sql`.
   - This creates `cyber_security_awareness` and required tables plus sample quiz questions.

## Database Configuration

The project reads environment variables when available:

- `DB_HOST` (default `127.0.0.1`)
- `DB_PORT` (default `3306`)
- `DB_NAME` (default `cyber_security_awareness`)
- `DB_USER` (default `root`)
- `DB_PASSWORD` (default blank)

For standard XAMPP, the default settings usually work. Do not add real credentials to GitHub. `config/database.php` is ignored by Git. The example file is `config/database.example.php`.

## Run the Project

Open:

`http://localhost/cyber-security-awareness/`

## Initial Admin Account

No public password is included in the project. Create an account once through a terminal:

1. Open PowerShell or Command Prompt.
2. Change to the project folder.
3. Run:

```powershell
C:\xampp\php\php.exe create_admin.php yourusername YourStrongPassword123!
```

Replace the username and password with your own values. The password must be at least 12 characters. Then open:

`http://localhost/cyber-security-awareness/admin/login.php`

## Security Notes

- Scam reports and feedback must not include passwords, OTPs, PINs, banking information, or payment card details.
- The URL checker uses simple local rules only and is not a guaranteed scam detector.
- Educational content is not a substitute for official cybercrime reporting or emergency services.
- Use `https://cybercrime.gov.in` or call `1930` in India for cybercrime reporting.

## GitHub

Initialize and commit locally only. Do not push until you provide a GitHub repository URL and explicitly approve the push.

```powershell
git init
git add .
git commit -m "Initial Cyber Security Awareness Platform"
```

The `.gitignore` excludes local database configuration and environment files. Review changes before every commit and never commit real reports or credentials.
