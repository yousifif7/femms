# Femms — Fashion E-Commerce Platform

Femms is a full-stack Laravel e-commerce application for a fashion and lifestyle store. It provides a customer-facing storefront (browse, cart, checkout, payments) and an admin panel for catalog, orders, shipping, and store analytics.

Built in six incremental phases: foundation → catalog → cart/checkout → Stripe payments → shipping/fulfillment → launch polish.

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | Laravel 11, PHP 8.2+ |
| Admin | Filament 3 |
| Auth | Laravel Breeze (Blade) |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite |
| Payments | Stripe Checkout + webhooks |
| Database | SQLite (default) or MySQL |
| Queue | Database driver (emails) |

---

## Project Structure

```
femms-woocommerce/
├── app/
│   ├── Enums/              # OrderStatus, ProductStatus, UserRole, CouponType
│   ├── Filament/
│   │   ├── Resources/      # Admin CRUD (products, categories, orders, shipping, coupons, reviews)
│   │   └── Widgets/        # Dashboard stats, charts, low-stock, top products
│   ├── Http/
│   │   ├── Controllers/    # Storefront + auth + Stripe webhook
│   │   ├── Middleware/     # Admin role check
│   │   └── Requests/       # Form validation (checkout, auth, profile)
│   ├── Mail/               # Order confirmation, payment received, shipped
│   ├── Models/             # Eloquent models
│   ├── Providers/          # App + Filament panel
│   └── Services/           # Business logic (cart, orders, shipping, tax, Stripe, coupons)
├── config/
│   ├── checkout.php        # Currency, tax rate, country list
│   └── store.php           # Low-stock threshold
├── database/
│   ├── migrations/         # Schema (catalog, cart, orders, shipping, coupons, reviews)
│   └── seeders/            # Admin user, sample catalog, shipping zones, coupons
├── resources/
│   ├── views/
│   │   ├── storefront/     # Shop, product, cart, checkout, policies, order tracking
│   │   ├── account/        # Customer order history
│   │   ├── mail/           # Email templates
│   │   └── layouts/        # Storefront + Breeze layouts
│   ├── css/ & js/          # Tailwind + Alpine (Vite)
├── routes/
│   ├── web.php             # All HTTP routes
│   └── auth.php            # Breeze auth routes
└── public/                 # Web root
```

### Key Models

| Model | Purpose |
|-------|---------|
| `User` | Customers and admins (`role`: customer \| admin) |
| `Category` | Nested categories with SEO fields |
| `Product` | Catalog items (images, variants, stock, SEO) |
| `ProductVariant` | Size/color options with own SKU, price, stock |
| `Cart` / `CartItem` | Session cart (guest) or user cart (logged in) |
| `Order` / `OrderItem` | Orders with addresses, totals, Stripe ID, tracking |
| `ShippingZone` / `ShippingRate` | Multi-country zones with flat rates and free-shipping thresholds |
| `Coupon` | Percentage or fixed discounts |
| `ProductReview` | Customer reviews (moderated before display) |

### Services (business logic)

| Service | Responsibility |
|---------|----------------|
| `CartService` | Cart CRUD, guest/user merge on login |
| `CheckoutTotalsService` | Subtotal, coupon discount, shipping, tax, total |
| `ShippingService` | Zone lookup + rate calculation by country |
| `TaxService` | Flat tax rate from config |
| `CouponService` | Apply/remove coupons (session) |
| `OrderService` | Create orders, mark paid, send emails |
| `InventoryService` | Stock validation and deduction on payment |
| `StripeService` | Checkout Session creation + webhook sync |
| `LowStockService` | Products/variants below threshold |

---

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm
- SQLite (included) **or** MySQL/MariaDB
- [Stripe](https://stripe.com) account (test mode for development)
- [Stripe CLI](https://stripe.com/docs/stripe-cli) (optional, for local webhooks)

---

## Installation & Setup

### 1. Clone and install dependencies

```bash
cd femms-woocommerce
composer install
npm install
```

### 2. Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` as needed:

```env
APP_URL=http://127.0.0.1:8000

# Database (SQLite is default — create the file if missing)
DB_CONNECTION=sqlite

# Checkout
CHECKOUT_TAX_RATE=0          # e.g. 0.08 for 8%
LOW_STOCK_THRESHOLD=10

# Stripe (required for payments)
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# Mail (log driver writes to storage/logs by default)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
```

For SQLite, ensure the database file exists:

```bash
# Windows PowerShell
New-Item -ItemType File -Force database/database.sqlite

# macOS / Linux
touch database/database.sqlite
```

### 3. Migrate and seed

```bash
php artisan migrate
php artisan db:seed
```

This creates:

- **Admin user:** `admin@femms.com` / `password`
- Sample categories and products
- Shipping zones (US, Canada, EU, International)
- Sample coupons: `WELCOME10`, `SAVE20`

### 4. Storage link (product images)

```bash
php artisan storage:link
```

---

## Running the Application

### Option A — All-in-one dev script (recommended)

Starts the web server, queue worker, log tail, and Vite:

```bash
composer dev
```

Then open:

- **Storefront:** http://127.0.0.1:8000
- **Admin panel:** http://127.0.0.1:8000/admin
- **Customer account:** http://127.0.0.1:8000/dashboard (after register/login)

### Option B — Run services separately

Terminal 1 — web server:

```bash
php artisan serve
```

Terminal 2 — queue worker (required for queued emails):

```bash
php artisan queue:work
```

Terminal 3 — frontend assets:

```bash
npm run dev
```

### Stripe webhooks (local)

In a fourth terminal:

```bash
stripe listen --forward-to http://127.0.0.1:8000/stripe/webhook
```

Copy the webhook signing secret into `.env` as `STRIPE_WEBHOOK_SECRET`.

### Production build

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## URLs & Access

| URL | Description |
|-----|-------------|
| `/` | Home |
| `/shop` | Product listing (search, sort, pagination) |
| `/categories/{slug}` | Category page |
| `/products/{slug}` | Product detail + reviews |
| `/cart` | Shopping cart |
| `/checkout` | Checkout + Stripe payment |
| `/orders/track` | Guest order lookup (email + order number) |
| `/dashboard` | Customer account (order history link) |
| `/admin` | Filament admin (admin role only) |
| `/policies/shipping` | Shipping policy |
| `/policies/returns` | Returns policy |
| `/policies/privacy` | Privacy policy |

---

## Workflows

### Customer — Browse to purchase

```mermaid
flowchart LR
    A[Browse shop] --> B[Product page]
    B --> C[Add to cart]
    C --> D[Cart]
    D --> E[Optional: apply coupon]
    E --> F[Checkout]
    F --> G[Enter addresses]
    G --> H[Live shipping quote]
    H --> I[Stripe Checkout]
    I --> J[Webhook: payment succeeded]
    J --> K[Order paid + stock deducted]
    K --> L[Confirmation email]
```

1. Customer browses `/shop` or a category, opens a product, selects variant (if any), adds to cart.
2. Cart persists in **session** (guest) or **database** (logged-in user). Guest cart merges on login/register.
3. At checkout, changing the **shipping country** recalculates shipping, tax, and total via AJAX (`/checkout/shipping-quote`).
4. Submitting checkout creates a **pending** order, clears the cart, and redirects to **Stripe Checkout**.
5. On successful payment, Stripe sends a webhook → order status becomes **paid**, stock is deducted, confirmation emails are queued.
6. Customer sees the confirmation page; guests can look up the order later at `/orders/track`.

**Stripe test card:** `4242 4242 4242 4242` (any future expiry, any CVC).

### Customer — Account & tracking

- **Registered customers:** `/account/orders` — order history and detail.
- **Guests:** `/orders/track` — lookup by email + order number (e.g. `FMS-260607-ABC123`).
- **Reviews:** Submit on product page; visible after admin approval.

### Admin — Catalog

1. Log in at `/admin` with the admin account.
2. **Catalog → Categories** — nested categories, SEO meta.
3. **Catalog → Products** — CRUD, images, variants, stock, publish/draft, SEO.
4. **Catalog → Reviews** — approve or reject customer reviews.

### Admin — Orders & fulfillment

```mermaid
stateDiagram-v2
    [*] --> pending: Checkout created
    pending --> paid: Stripe payment
    paid --> processing: Admin updates
    processing --> shipped: Admin adds tracking
    shipped --> delivered: Admin updates
    pending --> cancelled: Admin cancels
    paid --> refunded: Admin refunds
```

1. **Sales → Orders** — list, view detail, edit status.
2. When marking **Shipped**, enter a **tracking number** (required) → `shipped_at` is set and a **shipped email** is sent.
3. Order detail shows line items, shipping/billing addresses, coupon, Stripe payment ID.

### Admin — Shipping

1. **Shipping → Shipping Zones** — countries per zone (use `*` for Rest of World fallback).
2. On each zone, manage **rates**: flat price, free shipping over $X, estimated delivery days.

### Admin — Coupons & analytics

- **Sales → Coupons** — create percentage or fixed discounts, usage limits, expiry.
- **Dashboard widgets** — revenue, orders chart, top products (30 days), low-stock alert table.

---

## Order Totals Calculation

```
subtotal        = sum of cart line items
discount        = coupon amount (if applied)
discounted      = subtotal - discount
shipping        = zone rate (free if subtotal ≥ free_over_amount)
tax             = discounted × CHECKOUT_TAX_RATE
total           = discounted + shipping + tax
```

Coupons are stored in session until checkout completes, then usage is incremented and the session coupon is cleared.

---

## Email Notifications

All emails are **queued** (`QUEUE_CONNECTION=database`). Run `php artisan queue:work` in development.

| Email | Trigger |
|-------|---------|
| Order confirmation | Payment succeeded |
| Payment received | Payment succeeded |
| Order shipped | Admin sets status to Shipped |

With `MAIL_MAILER=log`, messages are written to the application log instead of being sent.

---

## Feature Summary (by build phase)

| Phase | Features |
|-------|----------|
| **1 — Foundation** | Breeze auth, admin role, Filament panel, migrations, seed data |
| **2 — Catalog** | Categories, products, variants, storefront browse/search |
| **3 — Cart & checkout** | Session/user cart, shipping quotes, tax, pending orders |
| **4 — Stripe & orders** | Stripe Checkout, webhooks, stock deduction, order emails, admin orders, customer history |
| **5 — Shipping** | Admin shipping zones/rates, shipped email, tracking |
| **6 — Polish** | Reviews, coupons, guest order lookup, policies, SEO, dashboard reports, low-stock alerts |

---

## Common Commands

```bash
# Reset database and re-seed
php artisan migrate:fresh --seed

# Seed only shipping or coupons
php artisan db:seed --class=ShippingSeeder
php artisan db:seed --class=CouponSeeder

# Clear caches
php artisan optimize:clear

# Code style
./vendor/bin/pint
```

---

## Troubleshooting

| Issue | Fix |
|-------|-----|
| Payment stays pending | Ensure Stripe webhook is running and `STRIPE_WEBHOOK_SECRET` is set |
| Emails not sent | Run `php artisan queue:work`; check `storage/logs` with `MAIL_MAILER=log` |
| CSS/JS missing | Run `npm run dev` or `npm run build` |
| Admin access denied | User must have `role = admin` (seed admin or update in DB) |
| Coupon not applying | Check min order amount, expiry, max uses, and `is_active` in admin |

---

## License

MIT
