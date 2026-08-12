# Aftermath Copilot Instructions

## Commands

- Bootstrap the local environment: `composer run setup` (creates `.env` if needed, generates the app key, migrates, installs frontend packages, and builds assets).
- Run the full test suite: `composer test` or `php artisan test`.
- Run one test class: `php artisan test tests/Feature/ExampleTest.php`.
- Run one test method: `php artisan test --filter=test_the_application_returns_a_successful_response`.
- Check PHP formatting without changing files: `./vendor/bin/pint --test`; format PHP: `./vendor/bin/pint`.
- Build frontend assets: `npm run build`; run the Vite dev server: `npm run dev`.
- Run the local development stack: `composer dev` (delegates to `php artisan dev`).
- Provision a tenant, its database, migrations, and domain: `php artisan tenant:provision <domain> --name="Tenant name"`.

Tests use an in-memory SQLite database through `phpunit.xml`, so central and tenant database behavior that depends on physical database creation may require dedicated integration coverage.

## Architecture

- This is a Laravel 13 / PHP 8.3 application with a Vite + Tailwind CSS 4 frontend. Vite inputs are `resources/css/app.css` and `resources/js/app.js`; Blade remains the server-rendered view layer.
- The application is domain-based multi-tenant via `stancl/tenancy`. Central application routes are in `routes/web.php` and are registered for every `tenancy.central_domains` entry (`127.0.0.1`, `localhost`, and `aftermath.test`).
- Tenant routes live in `routes/tenant.php`. They run under `web`, `InitializeTenancyByDomain`, and `PreventAccessFromCentralDomains`; tenant resolution therefore depends on a domain record rather than a route parameter.
- Tenant users authenticate with the standard session guard against the initialized tenant database. Keep tenant login and protected routes inside the tenancy middleware group; `AuthenticatedSessionController` redirects successful logins to `tenant.home`.
- `App\Models\Tenant` is the configured tenant model. It has domains and a dedicated database. Central migrations live in `database/migrations`; schemas that must exist in every tenant database belong in `database/migrations/tenant`.
- `TenancyServiceProvider` loads tenant routes and deletes a tenant database through the tenant deletion lifecycle event. Keep tenant-facing database work inside an initialized tenant context.
- Use `App\Services\ProvisionTenant` for all tenant creation. It creates the central `App\Models\Tenant` record with the configured UUID generator, creates and migrates its dedicated database, then attaches its domain. `TenantSeeder` and `tenant:provision` are the existing callers; do not provision a tenant with a raw `Tenant::create()` call.
- Tenancy bootstraps separate database, cache, filesystem, and queue state. Tenant storage paths and `asset()` calls are tenant-scoped; use the package's global asset helpers when a resource must remain central.
- `DatabaseSeeder` seeds a central user and invokes `TenantSeeder`, which creates the `acme` tenant/domain, explicitly initializes tenancy, seeds a tenant user, then ends tenancy. Preserve that context switch around tenant-scoped seeding.

## Repository Conventions

- PHP files use four spaces, LF endings, UTF-8, and strict types in tenancy-specific files. Run Pint rather than hand-tuning formatting.
- The `User` model uses PHP attributes for fillable and hidden properties, while casts stay in the `casts()` method. Follow that model pattern for new user attributes.
- Tenant metadata is stored in the central `tenants.data` JSON column and accessed through the tenancy model (for example, `tenant('name')` or `data_get(tenant('data'), 'name')`).
- JSON error rendering is configured centrally in `bootstrap/app.php` for `api/*` requests or requests that expect JSON; add API behavior through Laravel's normal request negotiation rather than route-local exception handling.
