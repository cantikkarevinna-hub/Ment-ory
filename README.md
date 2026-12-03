<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Ment-ory account setup

All application pages require login. Run database migrations, then create the first
administrator from a terminal:

```bash
php artisan migrate
php artisan app:create-admin
```

The admin command prompts for a name, email, and password (minimum 12 characters);
the password is not stored in source code. Sign in at `/login`. Guest users can only
access the login page; admins create member accounts from **Tambah Akun Anggota** in
the **Panel Admin** menu and can reset each member's password there. Member passwords
must be at least 12 characters and confirmed. No sample member accounts are seeded.

Profile photos are served from the `public` storage disk through an authenticated
application route, so shared hosting does not require `php artisan storage:link`.
Inventory and trash records retain creator/updater/deleter audit information where
available; older records without audit data display `-`.

## System documentation

The system analysis, current and digitalized flowmaps, use case diagram, and ERD
are available as separate documents in [`docs/README.md`](docs/README.md):

- [`docs/01-ANALISIS-SISTEM.md`](docs/01-ANALISIS-SISTEM.md)
- [`docs/02-FLOWMAP-BERJALAN.md`](docs/02-FLOWMAP-BERJALAN.md)
- [`docs/03-FLOWMAP-TERDIGITALISASI.md`](docs/03-FLOWMAP-TERDIGITALISASI.md)
- [`docs/04-USE-CASE.md`](docs/04-USE-CASE.md)
- [`docs/05-ERD.md`](docs/05-ERD.md)

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
