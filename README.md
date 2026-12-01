## Supabase setup

This Laravel app connects to Supabase through PostgreSQL; no Supabase client SDK or browser API key is needed.

### Copy the current local data

1. In Supabase, create a project and copy its **Session pooler** connection string from **Connect**. URL-encode special characters in the database password.
2. Put the URL in local `.env` as `SUPABASE_DATABASE_URL`. Keep `DB_CONNECTION` set to the current local database (`mysql` in Laragon) for the copy.
3. Ensure the active Laragon PHP has `pdo_pgsql` enabled. The DLL is included with Laragon PHP; enable `extension=pdo_pgsql` in its `php.ini`, then restart the PHP/web server.
4. Create the Supabase tables:

   ```sh
   php artisan migrate --database=pgsql --force
   ```

5. Copy existing products, site settings, and user accounts into the **empty** Supabase tables:

   ```sh
   php artisan db:copy-to-supabase
   ```

   The command refuses to copy if any destination table already contains rows. It copies existing admin password hashes and does not change the local database. Do not run `db:seed` for this migration; the seeder resets the product catalog.

6. Point Laragon at Supabase by setting these values in `.env`. Keep `SUPABASE_DATABASE_URL` configured:

   ```dotenv
   DB_CONNECTION=pgsql
   SESSION_DRIVER=cookie
   CACHE_STORE=array
   QUEUE_CONNECTION=sync
   ```

   These session, cache, and queue drivers do not require extra database tables.

### Connect the Vercel deployment

In the Vercel project settings, add `DB_CONNECTION=pgsql` and `DATABASE_URL` for all required environments. Use the Supabase **Transaction pooler** connection string for the serverless deployment, and add `?sslmode=require` if it is not already present. Set only `DATABASE_URL` in Vercel; `SUPABASE_DATABASE_URL` is the local override. PostgreSQL emulated prepares are enabled for transaction-pooler compatibility. Redeploy after saving the variables. Do not put database credentials in frontend variables such as `VITE_*`.

The Vercel entry point already detects PostgreSQL `DATABASE_URL` and configures serverless session, cache, and queue drivers. Keep the Supabase database password in Vercel environment settings and local `.env` only; never commit either value.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
