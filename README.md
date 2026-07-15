# Umoja SACCO MIS — PHP/MySQL

A deployable SACCO management starter system for Kenyan BOSA/Non-WDT operations. It includes staff authentication, member registration, automatically opened deposit/share accounts, deposits, share capital, configurable loan products, applications, loan disbursement, repayments, double-entry journals, welfare claims, trial balance reporting and audit logs.

## Requirements

- PHP 8.1 or newer with PDO MySQL
- MySQL 8 or MariaDB 10.4+
- Apache with mod_rewrite, XAMPP, WAMP or cPanel
- HTTPS in production

## Installation on XAMPP

1. Copy the `sacco_system` folder into `C:/xampp/htdocs/`.
2. Open phpMyAdmin and import `database/schema.sql`.
3. Edit `config/config.php` if your database username/password differs.
4. Visit `http://localhost/sacco_system/public/`.
5. Log in using `admin@sacco.local` and `Admin@2026`.
6. Change the default password before real use.

## Installation on cPanel

1. Create a MySQL database and user, then grant all privileges.
2. Import `database/schema.sql`. If your host does not permit `CREATE DATABASE`, remove the first two lines and select your cPanel database before importing.
3. Upload the project outside `public_html` where possible.
4. Point a subdomain document root to `sacco_system/public`.
5. Set DB credentials and `base_url` in `config/config.php`.
6. Enable SSL and PHP 8.1+.
7. Make `storage/logs` and `storage/uploads` writable but not publicly browsable.

## Important production work

This package is a substantial operational foundation, not a certified core-banking product. Before live financial use, add formal maker-checker workflows, complete loan eligibility and guarantor reservation, repayment schedules, payroll import/reconciliation, bank and M-Pesa staging, reversals, dividend runs, regulatory returns, automated backups, 2FA, password-change screens, automated tests, and an independent security/accounting review.

Never edit or delete posted transactions directly. Correct them through approved reversal entries.
