# Inventory Management System

Web-based inventory system untuk mengelola raw material dan finished goods.

## Fitur Utama

- **Dashboard** - Overview pending approvals dan statistik inventory
- **Material Received** - Tracking raw material yang masuk
- **Material Issued** - Monitoring raw material yang keluar
- **Material Stock** - Monitoring posisi stock real-time

## Tech Stack

- Laravel 12.44
- PHP 8.3.26
- SQL Server
- Bootstrap & Custom CSS

## Login Credentials

Default user untuk testing:
- Username: `internship`
- Password: `123`

Lihat file sistem untuk user credentials lainnya.

## Setup

1. Clone repository
2. Copy `.env.example` ke `.env` dan konfigurasi database
3. Run `composer install`
4. Run `php artisan serve`
5. Akses aplikasi di `http://127.0.0.1:8000`

## Database

Sistem menggunakan SQL Server dengan stored procedures untuk business logic:
- `SP_ZLoginAuthUser` - Autentikasi user
- `SP_Gridutama_RMIN` - Material Received
- `SP_Gridutama_RMOUT` - Material Issued
- `SP_Gridutama_INV_sSUM` - Stock Monitoring

Database backup: `fungsidb.txt`

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
