# Payroll System

A payroll and HR management web app built with Laravel. Admins manage branches, departments, job titles and employees, record monthly salaries, export them to Excel and email each employee their salary slip.

## Features

- Role-based access: **admin** and **salary editor**
- Manage branches, departments, job titles and employees (full CRUD)
- Monthly salary periods that can be opened or closed
- Record and update employee salaries per month
- Search and filter employees by name, branch, department and job title
- Find employees who have no salary recorded yet
- Export a month's salaries to an Excel file (admin only)
- Send salary slips to every employee by email using queued jobs (admin only)
- Fully styled, RTL-friendly interface

## Tech Stack

- PHP 8.3
- Laravel 13
- MySQL
- Blade templates
- Laravel queues (database driver) and Mailables

## Getting Started

1. Clone the repository

```bash
git clone https://github.com/abdo633/payroll-system.git
cd payroll-system
```

2. Install dependencies

```bash
composer install
npm install
```

3. Set up the environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set your database (for example `DB_DATABASE=payroll`).

4. Run migrations and seeders

```bash
php artisan migrate --seed
```

5. Start the app

```bash
php artisan serve
```

## Sending Salary Emails

Emails are sent through a queue, so keep a worker running:

```bash
php artisan queue:work
```

For local testing you can use [Mailpit](https://github.com/axllent/mailpit) with:

```
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
```

## Roles

| Role | Can do |
|------|--------|
| Admin | Manage branches, departments, job titles and employees. View salaries, export to Excel, send salary emails |
| Salary editor | Record and update monthly salaries, close months |

## Author

**Abdelrahman Al Saeed**
GitHub: [@abdo633](https://github.com/abdo633)

Built as part of my Full Stack Web Development training at NTI.
