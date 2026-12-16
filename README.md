# T2 — storefront review preview

T2 is an Egyptian women's casual clothing brand. This project is the **unpublished review preview** of its shop: 12 illustrated demo pieces with sample prices, a demo bag with shipping, discount and payment-preview arithmetic, and the brand's information pages, in **Arabic (default, RTL)** and **English (LTR)**.

Checkout and payments are disabled. No orders are created, and no personal data is collected.

| Layer | Technology |
| --- | --- |
| Back end | PHP 8.2+ (8.4 recommended), Laravel 12, Eloquent, Form Requests, API Resources, a service layer |
| Database | MySQL 8+, with Laravel migrations and seeders |
| Front end | Blade templates and components, Alpine.js, Tailwind CSS 4 (built with Vite), Lucide icons (inlined SVG) |
| Tests | PHPUnit 11 (unit and feature tests on SQLite in memory) |

---

## Run it locally

### Windows: one click

1. Double-click **`setup.bat`** in the project folder. You only need to do this once.
   - The script downloads a private **PHP 8.4** and **MySQL 8.4 LTS** into `.local\`. Nothing is installed system-wide and no admin rights are needed.
     - Windows may ask for permission once, but only if the Microsoft Visual C++ runtime is missing.
   - It installs the Composer packages, then writes `.env` from `.env.example`.
   - It creates the `t2_store` database on **127.0.0.1:3307**, then migrates and seeds it.
   - It runs the test suite.
   - It starts the site and opens **http://127.0.0.1:8000**.
   - A full log is written to `storage\logs\setup.log`.
2. Afterwards, use **`start.bat`** to start the site and **`stop.bat`** to stop the site and MySQL.

The MySQL server listens only on `127.0.0.1:3307`, so it never clashes with another MySQL installation. Its `root` user has no password, which is acceptable for local development only.

### Any OS: manual

You need PHP 8.2+ (with the `intl`, `mbstring`, `pdo_mysql` and `fileinfo` extensions), Composer 2 and MySQL 8+. Node is only needed if you change the CSS or JS.

```bash
composer install
cp .env.example .env              # then set DB_HOST / DB_PORT / DB_USERNAME / DB_PASSWORD
php artisan key:generate

# create the database once (MySQL client)
mysql -u root -p -e "CREATE DATABASE t2_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

php artisan migrate --seed        # 9 categories, 4 colours, 27 governorates, 12 products
php artisan serve                 # http://127.0.0.1:8000
```

The compiled front end is already in `public/build`. To change the CSS or JS:

```bash
npm install
npm run dev      # hot reload while developing (run next to `php artisan serve`)
npm run build    # rebuild public/build
```

### Tests

```bash
php artisan test
```

Tests run on SQLite in memory (see `phpunit.xml`), so they never touch your MySQL data. `tests/Unit/BusinessLogicTest.php` contains every calculation case from section 6 of the specification.

---

## Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Web/          CollectionController, ProductController, CartController,
│   │   │                 PageController, LocaleController, BagController (JSON, session)
│   │   └── Api/          ProductController, CatalogController, CartController (stateless)
│   ├── Middleware/       SetLocale  (?lang= → session → Arabic)
│   ├── Requests/         Form Requests: Api/* and Cart/* validation
│   └── Resources/        API Resources: Product, Category, Color, Governorate,
│                         CartSummary, CartCalculation
├── Models/               Category, Color, Governorate, Product (+ HasLocalizedName)
├── Repositories/         SessionCartRepository  (where the demo bag lives)
├── Services/             ProductService, CatalogService, CartService,
│                         ShippingService, DiscountService, PaymentCalculationService
├── Support/              Money (EGP formatting), ProductFilters, GarmentPalette,
│                         Cart/ (CartLine, CartTotals, PaymentBreakdown, CartSummary)
└── View/Components/      Icon (inline Lucide SVG)
config/t2.php             Locales, Instagram, and business rules (fees, code, deposit)
database/
├── data/catalog.php      The exact catalog: single source for all seeders
├── migrations/           categories, colors, governorates, products (foreign keys + indexes)
└── seeders/              Category/Color/Governorate/ProductSeeder (idempotent)
lang/{ar,en}/t2.php       Every visible string, centralized
resources/
├── css/app.css           Tailwind 4 theme tokens and component classes
├── js/                   Alpine: stores/bag, components/{collection,product-detail,bag}, lib/http
├── svg/icons/            Lucide icons used by <x-icon>
└── views/                layouts, partials (header, service band, footer), components
                          (garment, product-art, breadcrumb, price, info-page),
                          collection, product, cart, pages, errors (404/419/500/503)
routes/web.php            Pages, the language switch and /bag JSON endpoints
routes/api.php            Public REST API
scripts/windows/          setup / start / stop (PowerShell) behind the .bat files
tests/                    Unit (business logic, seed data) and Feature (API, pages, bag)
```

### How the pieces fit

- **Pages are rendered on the server with Blade** from the database. Each page sets `<html lang dir>`, a title of the form `<page title> — T2`, and a meta description.
- **Alpine.js** adds the interactivity: filters, colour and view switching, size choice, copying details, and the bag.
- **Business rules exist in one place.** These are the shipping fee, the 10% `T2DEMO` discount, the cart totals and the 150 EGP deposit breakdown.
  - They live in the services and are configured in `config/t2.php`.
  - The browser never calculates or formats money. Every bag change is sent to the server, which returns the whole recalculated bag with amounts already formatted by `App\Support\Money` (`ar_EG`/`en_EG`, EGP, no decimals).
- **The collection uses the API.** Search, category, size, colour, price, availability and sort all call `GET /api/products`, where `ProductService` applies them with AND. The page then shows, hides and reorders the cards Blade already rendered, so the garment SVGs exist only in Blade. Filter choices are kept for the browser session, so they survive navigating away and back.
- **The demo bag is stored in the visitor's session.** It survives page loads in this multi-page app and is lost when the session ends. Nothing is written to the database.
- **Garment illustrations** are inline SVGs (`components/garment.blade.php`). There is one per category, each with a front and a back view.
  - Their colours come from CSS variables, so picking a colour on the product page recolours the drawing instantly.
  - A shared soft drop shadow is defined once in the layout.

### REST API

Add `?lang=en` to any request for English names and formatting. Arabic is the default.

| Method | Endpoint | Notes |
| --- | --- | --- |
| GET | `/api/products` | `q`, `category`, `size`, `color`, `price` (`all`, `under-700`, `700-plus`), `availability` (`all`, `ready`, `preorder`), `sort` (`default`, `price-asc`, `price-desc`), `per_page` (1 to 48, default 12), `page`. Paginated. |
| GET | `/api/products/{id}` | `id` is the product slug, e.g. `relaxed-jacket`. Returns 404 JSON if unknown. |
| GET | `/api/categories` | 9 categories, including `all` |
| GET | `/api/colors` | 4 colours with their fill hex |
| GET | `/api/governorates` | 27 governorates in dropdown order, each with its `shipping_fee` |
| POST | `/api/cart/calculate` | `{lines:[{product_id, size?, color?, quantity}], governorate?, discount_code?}` returns totals and payment breakdown |
| POST | `/api/cart/validate-discount` | `{code}` returns `{valid, percent, message}` |

Errors are always JSON: `{"message": "...", "errors": {...}}`, with status 404, 422 or 429.

The session-bound bag endpoints used by the bag page are `GET /bag`, `POST /bag/items`, `PATCH|DELETE /bag/items/{key}`, `PATCH /bag/preferences`, and `POST|DELETE /bag/discount`. They are protected by the session and CSRF.

### Business logic (spec section 6)

```
shippingFee(gov)   = unknown or empty → 0 · cairo → 100 · any other governorate (Giza included) → 150
subtotal           = Σ price × quantity
saving             = discount ? round(subtotal × 0.10) : 0
shipping           = bag has lines ? shippingFee(gov) : 0
total              = subtotal − saving + shipping
onlineTotal        = max(0, total) ; deposit = min(150, onlineTotal) ; balance = onlineTotal − deposit
```

### Decisions worth knowing

- **Two specifications were combined.** The "rebuild exactly" spec decides every page, text, flow and the look. The "premium" spec adds the API, the services, server-authoritative calculations, accessibility and motion.
  - Where they disagreed, the exact spec won. For example, there is no login or auth, because the preview must have no login or personal-data forms, and there are no extra features such as toasts.
- **The language switch is a small POST form** that stores the choice in the session and reloads the same page. Every server-rendered string therefore changes, and the choice survives navigation.
- **Bag persistence.** The original kept the bag only in memory. A server-rendered multi-page site would lose it on every click, so it lives in the session instead, as the spec allows.
- **Page titles** for `/`, `/cart`, `/setup` and product pages are the bilingual strings from the spec. Info pages use their localized title.

---

No hosting or deployment configuration is included: this project is meant to run locally only.
