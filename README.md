# Aftermath

Aftermath is a Laravel 13 application with domain-based multi-tenancy powered
by `stancl/tenancy`. Each tenant has its own database and is resolved from the
request host.

## Requirements

- PHP 8.3 or later
- Composer
- Node.js and npm

MYSQL is the default local database driver. MariaDB, and PostgreSQL are
also supported for the central and tenant databases through Laravel and the
tenancy configuration.

## Getting started

Clone the repository and create a new database. It is important that you use MYSQL.

Setup the DB in the .env an then run.

```
php artisan migrate
```

To seed the local development data, including the sample tenant, run:

```bash
php artisan db:seed
```

This creates the `acme.aftermath.test` tenant and its tenant database. Its
development login is:

| Field | Value |
| --- | --- |
| URL | `http://acme.aftermath.test/login` |
| Email | `admin@acme.aftermath.test` |
| Password | `password` |

Do not use these credentials outside local development.

## Local domains

Be sure to have valet installed and link it with the repository:

```
valet link && valet secure
```

Use `http://aftermath.test` for the central application and
`http://acme.aftermath.test/login` for the seeded tenant.

## Database and tenancy workflow

Central migrations in `database/migrations` create the central application
schema, including the `tenants` and `domains` tables. Tenant-specific
migrations belong in `database/migrations/tenant`; they are run against every
tenant database.

| Task | Command |
| --- | --- |
| Run pending central migrations | `php artisan migrate` |
| Show central migration status | `php artisan migrate:status` |
| Reset and recreate the central schema | `php artisan migrate:fresh` |
| Reset, recreate, and seed the central schema | `php artisan migrate:fresh --seed` |
| Run pending migrations for every tenant | `php artisan tenants:migrate` |
| Run tenant migrations for selected IDs | `php artisan tenants:migrate --tenants=<tenant-id>` |
| Recreate every tenant schema | `php artisan tenants:migrate-fresh` |
| Seed all tenant databases | `php artisan tenants:seed` |
| List tenants | `php artisan tenants:list` |

`php artisan migrate:fresh` only rebuilds the central database. It does not
delete or rebuild tenant databases. Use `tenants:migrate-fresh` separately
when resetting tenant schemas.

### Creating a tenant

Provision tenants through the application command:

```bash
php artisan tenant:provision example.aftermath.test --name="Example Ltd"
```

It creates the central tenant record, creates and migrates the tenant database,
attaches the domain, and creates an initial user:

```text
Email:    admin@example.aftermath.test
Password: password
```

Add the new domain to `/etc/hosts` for local development:

```text
127.0.0.1 example.aftermath.test
```

The tenant is then available at `http://example.aftermath.test/login`. The
provisioning command is intended for development; change the generated
credentials before exposing a tenant to users.

## Project structure

| Path | Purpose |
| --- | --- |
| `routes/web.php` | Central-domain routes |
| `routes/tenant.php` | Tenant routes, protected by tenancy middleware |
| `database/migrations` | Central database migrations |
| `database/migrations/tenant` | Migrations applied to each tenant database |
| `database/seeders/DatabaseSeeder.php` | Central development seed data |
| `database/seeders/TenantSeeder.php` | Seeded Acme tenant |
| `app/Services/ProvisionTenant.php` | Tenant database, migration, domain, and user provisioning |
| `config/tenancy.php` | Central domains and tenancy bootstrap configuration |

Tenant users authenticate against the initialized tenant database. Keep
tenant-facing routes inside the middleware group in `routes/tenant.php`, and
provision tenants through `ProvisionTenant` or `tenant:provision` rather than
creating tenant models directly.
