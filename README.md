# MarketHub — Laravel multi-vendor marketplace

A beginner-friendly Laravel 12 starter marketplace with customer and seller registration, shop/product management, inventory-aware multi-seller checkout, order tracking, an admin workspace, and JSON API endpoints protected by Laravel Sanctum.

## Requirements

- PHP 8.2+ with the extensions required by Laravel (including PDO SQLite or PDO MySQL and Fileinfo)
- Composer 2
- A web browser

The default local setup uses SQLite and does not require installing a database server. MySQL 8+ (or compatible MySQL/MariaDB) is also supported by switching `DB_CONNECTION` and the connection settings in `.env`. This project uses Bootstrap 5 via CDN and no frontend build step.

## Installation

From the project directory, with PHP and Composer available on your PATH:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

```powershell
New-Item -ItemType Directory -Force database | Out-Null
New-Item -ItemType File -Force database\database.sqlite | Out-Null
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`. Product images are validated (JPG, PNG, WebP, up to 4 MB) and stored on Laravel's public disk.

To use MySQL instead, create a database and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` before running migrations.

### Windows quick start (project-local PHP)

If PHP is not installed system-wide, the project-local PHP runtime used for development in this workspace is under `.tools\php`. After dependencies are installed, run:

```powershell
New-Item -ItemType File -Force database\database.sqlite | Out-Null
Copy-Item .env.example .env
.\.tools\php\php.exe artisan key:generate
.\.tools\php\php.exe artisan migrate --seed
.\.tools\php\php.exe artisan storage:link
.\.tools\php\php.exe artisan serve
```

For a fresh checkout, install Composer dependencies first using Composer with PHP 8.2+.

Alternatively, double-click `start.bat` from File Explorer. It installs dependencies when needed, prepares the local SQLite database, runs migrations and sample seeders, then starts the server.

## Deploy to the internet

This project includes a production Docker setup for platforms such as Render and Railway.

### Render

1. Push this project to GitHub.
2. In Render, choose **New > Blueprint** and select the repository.
3. Render reads `render.yaml`, builds the Docker image, and mounts persistent SQLite storage at `database/`.
4. Open the HTTPS URL assigned by Render.

On Render, keep the SQLite disk mounted and do not switch to ephemeral storage. The application key is generated and stored in `.app_key` on that disk.

### Railway

1. Push this project to GitHub.
2. In Railway, choose **New Project > Deploy from GitHub repo** and select the repository.
3. Add a volume mounted at `/var/www/html/database`.
4. Set `PORT` only if Railway does not provide it automatically.
5. Add an HTTPS domain from Railway's networking settings.

The Docker image starts Apache on the platform-provided `$PORT`, runs migrations and seeders, caches Laravel configuration/routes, and serves `public/`.

## Sample accounts

The seeder creates these local demonstration users. Change/remove these credentials before deploying anywhere:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `Password123!` |
| Seller | `seller@example.com` | `Password123!` |
| Customer | `customer@example.com` | `Password123!` |

The seller account has a sample shop and products. Customer registration and seller registration (including initial shop creation) are available from the UI. Admin accounts must be provisioned by an administrator or through the seeder; public signup cannot create admins.

## Features

- Hashed passwords, session regeneration, CSRF protection, throttled sign-in/registration, role middleware, and seller ownership checks.
- Public product discovery with search, category filtering, sorting, product detail pages, and responsive Bootstrap layouts.
- Seller shop profile, product create/edit/delete, validated image uploads, inventory, order-item fulfillment, and sales totals.
- Customer cart with stock checks and totals. Checkout creates one order spanning multiple sellers, snapshots product names/prices, decrements inventory under row locks, and empties the cart atomically.
- Customer order history/tracking; admin overview, sales summary, shop suspension, product visibility, and order status controls.
- Sanctum bearer-token API for registration/login/logout, product listing/details and seller CRUD, cart operations, checkout, and order tracking.

## Project map

- `app/Models/` — Eloquent users, shops, categories, products, carts, and orders.
- `app/Http/Controllers/` — web authentication, catalog, cart, checkout, dashboards, profile, and admin actions.
- `app/Http/Controllers/Seller/` — seller shop, product, and order workflows.
- `app/Http/Controllers/Api/MarketplaceController.php` — versioned JSON API endpoints.
- `app/Services/` — shared cart operations and transactional checkout logic.
- `app/Http/Middleware/EnsureUserHasRole.php` — role authorization middleware.
- `database/migrations/` — MySQL schema, foreign keys, and Sanctum token storage.
- `database/seeders/DatabaseSeeder.php` — categories, sample products, shop, and local demo accounts.
- `resources/views/` — responsive Blade storefront, authentication, and dashboards.
- `public/css/app.css`, `public/js/app.js` — no-build-step frontend assets.
- `routes/web.php`, `routes/api.php` — named web routes and `/api/v1` routes.
- `tests/Feature/MarketplaceTest.php` — core access-control and checkout feature tests.

## REST API quick start

All routes use the `/api/v1` prefix. Public:

```http
POST /api/v1/register
POST /api/v1/login
GET  /api/v1/products?q=mug&sort=price_low
GET  /api/v1/products/{product-id}
```

Registration JSON:

```json
{
  "name": "Taylor Customer",
  "email": "taylor@example.test",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "role": "customer"
}
```

For seller signup include `"role": "seller"` and `"shop_name": "Taylor's Shop"`. Login/register return a plaintext token once; send it with subsequent requests as `Authorization: Bearer YOUR_TOKEN` and `Accept: application/json`.

Authenticated API endpoints:

```text
POST   /api/v1/logout
POST   /api/v1/seller/products
PUT    /api/v1/seller/products/{id}
DELETE /api/v1/seller/products/{id}
GET    /api/v1/cart
POST   /api/v1/cart/{product-id}             {"quantity": 2}
PATCH  /api/v1/cart/items/{cart-item-id}     {"quantity": 1}
DELETE /api/v1/cart/items/{cart-item-id}
POST   /api/v1/checkout                      {"shipping_address": "10 Main St"}
GET    /api/v1/orders
GET    /api/v1/orders/{order-id}
GET    /api/v1/seller/orders
PATCH  /api/v1/seller/orders/{order-item-id}  {"status": "processing"}
```

Seller product API accepts `name`, `description`, `category_id`, `price`, `stock`, and optional multipart `image`. Use multipart form-data when uploading an image.

### Postman

1. Create a collection variable named `baseUrl` with `http://127.0.0.1:8000/api/v1`.
2. Register or log in, then copy `token` from the JSON response.
3. Set collection Authorization to **Bearer Token** and use that token for cart/order/seller endpoints.
4. Create two demo seller listings if testing a cross-seller checkout; use category IDs from `GET /api/v1/products` or the database.
5. Add products with quantities, post an address to `/checkout`, then check the generated order in `/orders`.
6. To test permissions, attempt seller routes using a customer token and another seller's product ID; these requests are rejected.

See `php artisan route:list` for all web and API route names.

## Database & relationships

Migrations create users, shops, categories, products, carts, cart items, orders, order items, sessions, password reset tokens, and Sanctum personal access tokens. Foreign keys and unique constraints protect ownership and cart uniqueness. Relationships include user/shop one-to-one, shop/product one-to-many, cart/product many-to-many through `cart_items`, and order/product or shop/order many-to-many through `order_items`.

## Tests

```powershell
php artisan test
```

The feature tests cover product discovery, role restriction, seller product ownership, hashed customer signup, and checkout across multiple sellers. Tests use in-memory SQLite; install/enable `pdo_sqlite` in the PHP runtime.

## Notes before production

Configure HTTPS, a real mail transport, backups, monitoring and rate limits; replace sample credentials; add a production payment provider and its webhook verification before accepting online payments. This starter uses payment-on-delivery and does not store payment card data. Add a moderation/review workflow, email verification, password reset UI, and jurisdiction-specific taxes/shipping as your business requires.
