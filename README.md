# Campus Operations and Student Services System

A PHP + MySQL web application starter project for managing campus service requests, facility maintenance reports, user accounts, and basic student records.

## Technology stack
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- HTML5, CSS3, JavaScript
- Apache via XAMPP
- Git and GitHub

## Features included
- Session-based sign in and sign out
- Role-aware user management page (Administrator and Registrar Staff)
- Dashboard summary cards
- Student service request submission and tracking
- Campus facility issue reporting and tracking
- Responsive professional campus-management interface
- PDO prepared statements, output escaping, and CSRF token checks

## Setup using XAMPP
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the `Campus-Operations-and-Student-Services` folder into `C:\\xampp\\htdocs\\`.
4. Open `http://localhost/phpmyadmin`.
5. Import `database/campus_operations.sql`.
6. Check `config/database.php`. The default XAMPP settings are host `localhost`, database `campus_operations`, user `root`, and blank password.
7. Open `http://localhost/Campus-Operations-and-Student-Services/`.
8. Sign in with the demo account below.

## Demo account
- Email: `admin@campus.edu`
- Password: `password`

Change the demo password and remove demo credentials before any real deployment.

## GitHub upload
Create a repository named `Campus-Operations-and-Student-Services`. Upload the project files and folders, or run:

```bash
git init
git add .
git commit -m "Initial Campus Operations and Student Services system"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/Campus-Operations-and-Student-Services.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username.

## Project structure
```text
Campus-Operations-and-Student-Services/
├── assets/css/style.css
├── assets/js/app.js
├── config/database.php
├── database/campus_operations.sql
├── includes/functions.php
├── documentation/
├── index.php
├── login.php
├── dashboard.php
├── services.php
├── operations.php
├── users.php
├── logout.php
├── README.md
└── .gitignore
```

## Important notes
This is an academic starter implementation, not a production-ready campus information system. Before real deployment, add password reset, account creation approval, audit logs, stronger authorization policies for every record, backups, HTTPS, rate limiting, and thorough testing. Restrict database credentials and never commit secrets or real student personal information to a public repository.
