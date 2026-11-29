# Pharmacy Management System

A minimal pharmacy inventory and sales management system built with PHP, HTML, CSS, and MySQL/MariaDB. Intended for local development using XAMPP.

## Team modules

| Member | Module | Main file |
|---|---|---|
| 1 | Database foundation + Categories | `pages/categories.php` |
| 2 | Medicines / inventory | `pages/medicines.php` |
| 3 | Suppliers | `pages/suppliers.php` |
| 4 | Sales + documentation coordination | `pages/sales.php` |

Each member should also create or maintain the relevant handler in `actions/`.

## Requirements

- XAMPP with Apache and MySQL enabled
- PHP with PDO MySQL (`pdo_mysql`) enabled
- MySQL 8+ or a compatible MariaDB version
- Git

## 1. Clone the repository

Open XAMPP's `htdocs` folder in a terminal:

```bash
cd C:/xampp/htdocs
git clone <YOUR-GITHUB-REPOSITORY-URL> Pharmacy-Management-System
cd Pharmacy-Management-System
```

Replace the placeholder with the URL of your group's GitHub repository.

## 2. Start XAMPP

In XAMPP Control Panel, start:
- Apache
- MySQL

## 3. Create the database

Open XAMPP Shell:

```bash
mysql -u root
```

If your MySQL root account has a password:

```bash
mysql -u root -p
```

Run the schema and seed scripts from the MySQL prompt:

```sql
SOURCE C:/xampp/htdocs/Pharmacy-Management-System/database/01_schema.sql;
SOURCE C:/xampp/htdocs/Pharmacy-Management-System/database/02_seed.sql;
```

The seed script uses `INSERT IGNORE` for fixed sample IDs. It is safe to rerun for the supplied starter records, but do not use it to reset a database after changing sample data.

## 4. Configure the PHP connection

Copy `config/database.example.php` to `config/database.php`.

Windows Command Prompt:

```cmd
copy config\database.example.php config\database.php
```

Open `config/database.php` and adjust the host, port, database name, username, and password to match your local XAMPP installation.

`config/database.php` is ignored by Git so local credentials are not committed.

## 5. Open the application

Visit:

```text
http://localhost/Pharmacy-Management-System/
```

The starter dashboard checks the database connection and displays basic table counts.

## Project structure

```text
Pharmacy-Management-System/
├── actions/              # POST handlers for CRUD operations
├── assets/
│   ├── css/style.css     # Shared styling
│   └── js/app.js         # Shared frontend JavaScript
├── config/
│   ├── database.example.php
│   └── database.php      # Local only; ignored by Git
├── database/
│   ├── 01_schema.sql
│   └── 02_seed.sql
├── docs/
│   ├── BUSINESS_RULES.md
│   ├── DATA_DICTIONARY.md
│   └── DOCUMENTATION_OUTLINE.md
├── includes/
│   ├── bootstrap.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── pages/
│   ├── categories.php
│   ├── medicines.php
│   ├── suppliers.php
│   └── sales.php
├── tests/
│   └── validation-checklist.md
├── index.php
└── README.md
```

## Team rules

1. Do not rename database tables or columns without discussing it with the group.
2. Do not commit `config/database.php`, passwords, or other secrets.
3. Use PDO prepared statements for all user-provided values in SQL queries.
4. Use POST for create, update, and delete operations. Do not delete records through a GET link.
5. Escape output with `htmlspecialchars()` before displaying user/database content.
6. Keep each member's work in their assigned page and action files.
7. Test against the shared schema before opening a pull request.
8. Do not use real patient or customer information. Use fictional demo data.

## Git workflow

Create a branch for each module:

```bash
git switch -c feature/categories
git switch -c feature/medicines
git switch -c feature/suppliers
git switch -c feature/sales
```

Each member should commit their work:

```bash
git add .
git commit -m "Add medicines listing and CRUD"
git push -u origin feature/medicines
```

Then open a Pull Request on GitHub. The project lead reviews and merges it into `main`.

Do not have everyone push directly to `main`.

## Important scope note

This is a classroom demonstration project, not production pharmacy software. It does not implement prescription handling, patient records, regulatory compliance, authentication, or real payment processing.
