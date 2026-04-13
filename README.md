<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

## Multi-Tenancy (Database Switching)

This app implements simple multi-tenancy without users/auth. Admins explicitly select a tenant via routes or request parameters. There is one primary (landlord) DB holding the `tenants` table. Each tenant has its own database for business data and its own Tax Info DB connection.

### Landlord: Create Tenants

1) Run landlord migrations (includes `tenants` table):

```
php artisan migrate
```

2) Open Admin UI to create tenants:

- GET `http://localhost/admin/tenants`
- Create tenant with DB credentials and Tax Info DB credentials.

### Provision Tenant Database

Create schema in the tenant's database (idempotent):

```
php artisan tenant:provision {tenantId}
```

This creates tables: `clients`, `invoices`, `invoice_items`, `credit_notes`, `debit_notes` in the tenant DB only.

You can also click the "Provision DB" button on the tenant edit page.

### One-Click Fiscal Batch

Trigger full batch for a tenant (uses tenant DB and tenant Tax Info DB):

```
curl -X POST http://localhost/api/admin/tenants/{tenantId}/fiscal-batch
```

- Creates 2 invoices (USD + ZWG @ `EXCHANGE_RATE=31`)
- Each with 6 items (2x 15.5, 2x 0, 2x null)
- Fiscalizes invoices and 12 notes (CN/DN per bracket per currency)
- Generates PDFs for all 14 documents

### Tenant-Scoped PDFs

- List PDFs: `GET /api/admin/tenants/{tenant}/pdfs`
- Download: `GET /api/admin/tenants/{tenant}/pdfs/{filename}`

Files are stored under `storage/app/fiscal-pdfs/{tenant_id}/`.

### Tenancy Rules

- No users, no auth. No `auth()->user()` anywhere.
- Tenant is resolved by middleware using `{tenant}` route param or `tenant_id` request param.
- Models `Client`, `Invoice`, `InvoiceItem`, `CreditNote`, `DebitNote` use the `tenant` DB connection.
- `TaxInfo` uses the `taxdb` connection and a tenant-defined table name.

### Env

- Global: `ZIMRA_BASE_URL`, `ZIMRA_TOKEN`, `EXCHANGE_RATE=31`
- Tenant DB credentials are stored only in the `tenants` table.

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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
