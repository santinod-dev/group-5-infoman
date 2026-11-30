# Gamotika Admin Panel

Gamotika is the fictional pharmacy brand created by Group 6 for this project. This PHP and MariaDB application manages pharmacy categories, suppliers, inventory, and sales.

## Requirements

- XAMPP with Apache and MySQL (MariaDB) installed
- PHP's `pdo_mysql` extension enabled
- Git, if you are working from the shared repository

## Run locally with XAMPP

These instructions match this checkout at `C:\xampp\htdocs\group6-infoman\infoman`. The XAMPP MariaDB service in this setup listens on port `3307`.

### 1. Start Apache and MySQL

Open the XAMPP Control Panel and start **Apache** and **MySQL**. Wait until both services show as running.

### 2. Create and seed the database

Open **Shell** from the XAMPP Control Panel. Connect using XAMPP's bundled MySQL client:

```cmd
C:\xampp\mysql\bin\mysql.exe --protocol=TCP -h 127.0.0.1 -P 3307 -u root
```

If the MySQL `root` account has a password, add `-p` and enter it when prompted:

```cmd
C:\xampp\mysql\bin\mysql.exe --protocol=TCP -h 127.0.0.1 -P 3307 -u root -p
```

At the `mysql>` prompt, run:

```sql
DROP DATABASE IF EXISTS pharmacy_db;
SOURCE C:/xampp/htdocs/group6-infoman/infoman/database/01_schema.sql;
SOURCE C:/xampp/htdocs/group6-infoman/infoman/database/02_seed.sql;
```

**Warning:** `DROP DATABASE` permanently deletes all data currently in `pharmacy_db`. Run it for a fresh setup or intentional reset only. The schema creates the database and tables; the seed adds the starter categories, suppliers, and inventory. To preserve existing data, do not run the drop command.

Type `exit` at the MySQL prompt when setup completes.

### 3. Check the PHP database settings

Open [`config/database.php`](config/database.php) and verify the host, port, database name, username, and password. For this XAMPP setup, the defaults are:

| Setting  | Value                     |
| -------- | ------------------------- |
| Host     | `127.0.0.1`               |
| Port     | `3307`                    |
| Database | `pharmacy_db`             |
| Username | `root`                    |
| Password | blank, unless you set one |

If your XAMPP MariaDB uses a different port, use that same port both here and in the `mysql.exe` command above. `config/database.php` is local configuration and is ignored by Git.

### 4. Open the application

Visit [http://localhost/group6-infoman/infoman/](http://localhost/group6-infoman/infoman/). The dashboard should show the database table counts.

## Project layout

```text
infoman/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   └── database.php          # Local connection settings; ignored by Git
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
│   ├── categories.php        # Category form handler
│   ├── medicines.php         # Medicine form handler
│   ├── sales.php             # Sales form handler
│   ├── header.php
│   └── footer.php
├── actions/
│   └── suppliers.php         # Supplier form handler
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

## Team modules

| Module                  | Main page              |
| ----------------------- | ---------------------- |
| Categories              | `pages/categories.php` |
| Medicines and inventory | `pages/medicines.php`  |
| Suppliers               | `pages/suppliers.php`  |
| Sales                   | `pages/sales.php`      |

## Contribution guidelines

- Keep local credentials out of commits; never commit `config/database.php`, passwords, or other secrets.
- Use PDO prepared statements for SQL queries that include user-provided values.
- Use POST requests for create, update, and delete operations.
- Escape database and user content before rendering it in HTML.
- Test changes against the project schema before opening a pull request.
- Work on a feature branch, push it to the shared repository, and open a pull request instead of pushing directly to `main`.

Example:

```bash
git switch -c feature/medicines
git add .
git commit -m "Update medicines module"
git push -u origin feature/medicines
```
