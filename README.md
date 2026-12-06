# Service Information System

## Requirements
XAMPP with Apache, MySQL, PHP, and PDO MySQL support.

## Database
- Database name: `service_db`
- Main table: `services`

## Setup
1. Copy this project folder into `C:\xampp\htdocs`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Click **Import**, choose this folder's `database.sql`, then click **Go**.
5. Check `config.php`. Default username is `root` and password is empty; change them if your local settings differ.
6. Open the Local URL below.

## Local URL
`http://localhost/service-system/index.php`

## Features
Create, list, view, edit, and delete records. Deletion requires confirmation.

## Case-specific validation
Fee must be nonnegative with at most two decimal places. Available slots must be a whole number at least zero.

The SQL file includes three fictional sample records.
