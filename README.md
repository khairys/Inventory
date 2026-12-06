# IMWA — Inventory Management Web App

[![CI](https://github.com/khairys/Inventory/actions/workflows/ci.yml/badge.svg)](https://github.com/khairys/Inventory/actions/workflows/ci.yml)

**In plain words:** a website that lets warehouse staff record which materials come in, which go out, and how much is left in stock, with supervisors approving each document. Built during my software development internship.

Under the hood, it is a web-based inventory system for a manufacturing warehouse. It runs on top of the company's existing ERP database (Microsoft SQL Server) and reuses its stored procedures for authentication, permissions, and document numbering.

## Features
- **Dashboard monitoring**: pending approval list, low-stock alerts with stock-level indicators, and most-issued items.
- **Material Received**: record incoming material from suppliers (PO-based) or other departments, with filtering by period and document series.
- **Material Issued**: issue material to departments/projects, including ship-to, vehicle, and driver data and auto-generated document numbers.
- **Material Stock**: stock monitoring and item search.
- **Approval workflow and audit trail**: department approval actions and per-transaction history logs.
- **Excel export**: list and per-document detail export with PhpSpreadsheet.
- **ERP-based access control**: login and module/action permissions come from the ERP's stored procedures, so users keep their existing accounts and roles.

## Security
- Login is rate-limited (5 attempts per minute) and the session is regenerated after login to prevent session fixation.
- Logout is a CSRF-protected POST request.
- Every page except login requires a session, and each module checks the user's ERP permissions.
- Raw SQL is used only with bound parameters or whitelisted sort columns.
- GitHub Actions runs the tests and `composer audit` on every push.

## Tech stack
PHP 8.2 · Laravel 12 · Blade · JavaScript · Tailwind CSS · Microsoft SQL Server (stored procedures) · PhpSpreadsheet

## Project structure
```
app/Http/Controllers/Material/   Received, Issued, and Stock modules
app/Helpers/                     Document number generation (ERP stored procedure)
app/Console/Commands/            Permission analysis tool for debugging user access
Dokumentasi_user.md              End-user guide (Indonesian)
```

## Running locally
> Requires access to a SQL Server database with the ERP schema and stored procedures, so it will not run against an empty database.

```bash
composer install
npm install && npm run build
cp .env.example .env   # fill in the SQL Server connection
php artisan key:generate
# set DB_CONNECTION=sqlsrv and the DB_* credentials in .env
php artisan serve
```

## Tests
```bash
vendor/bin/phpunit
```
The ERP database is not available in CI, so the tests cover the web layer: access control, login validation, rate limiting, and logout.

A separate `DEMO` branch replaces the ERP with a MySQL database of dummy data and recreated procedures, for demonstrations without company data.

## Team
Built by a two-person intern team. Commit history: [@khairys](https://github.com/khairys) and A-engg.
