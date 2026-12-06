# IMWA — Inventory Management Web App

A web-based inventory system for tracking material movement in a manufacturing warehouse, built during my software development internship. It runs on top of the company's existing ERP database (Microsoft SQL Server) and reuses its stored procedures for authentication, permissions, and document numbering.

## Features
- **Dashboard monitoring**: pending approval list, low-stock alerts with stock-level indicators, and most-issued items.
- **Material Received**: record incoming material from suppliers (PO-based) or other departments, with filtering by period and document series.
- **Material Issued**: issue material to departments/projects, including ship-to, vehicle, and driver data and auto-generated document numbers.
- **Material Stock**: stock monitoring and item search.
- **Approval workflow and audit trail**: department approval actions and per-transaction history logs.
- **Excel export**: list and per-document detail export with PhpSpreadsheet.
- **ERP-based access control**: login and module/action permissions come from the ERP's stored procedures, so users keep their existing accounts and roles.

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
cp .env.example .env
php artisan key:generate
# set DB_CONNECTION=sqlsrv and the DB_* credentials in .env
php artisan serve
```

## Team
Built by a two-person intern team. Commit history: [@khairys](https://github.com/khairys) and A-engg.
