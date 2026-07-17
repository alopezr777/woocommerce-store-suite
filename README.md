# WooCommerce Store Suite

[![WordPress](https://img.shields.io/badge/WordPress-6.8+-21759B?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-10+-96588A?logo=woocommerce&logoColor=white)](https://woocommerce.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Quality](https://github.com/alopezr777/woocommerce-store-suite/actions/workflows/quality.yml/badge.svg)](https://github.com/alopezr777/woocommerce-store-suite/actions/workflows/quality.yml)
[![License](https://img.shields.io/badge/license-MIT-17211c)](LICENSE)

A complete portfolio-grade WooCommerce implementation for a premium handmade store. The repository combines a custom storefront theme, reusable business functionality, demo catalog tooling, local Docker infrastructure and automated WordPress integration checks.

![CraftCommerce storefront preview](docs/storefront-preview.png)

## What this project demonstrates

- Custom WordPress theme architecture without a page-builder dependency
- WooCommerce catalog, product, cart, checkout and customer account presentation
- Responsive navigation, mini-cart count and product search
- Product craft metadata: artisan, lead time and merchandising badge
- Gift notes and delivery instructions stored safely on orders
- HPOS-compatible WooCommerce order handling
- Store performance dashboard for administrators
- Configurable announcement bar and free-shipping threshold
- Idempotent demo data generation through WP-CLI or the admin area
- Docker-based local environment and automated integration validation

## Architecture

| Package | Responsibility |
|---|---|
| `craft-commerce` | Presentation, layouts, responsive design and WooCommerce theme support |
| `store-suite-core` | Product metadata, checkout behaviour, reporting, settings and demo data |
| Docker environment | Reproducible WordPress, MySQL and WP-CLI development workflow |
| GitHub Actions | PHP/JS linting and a real WordPress + WooCommerce activation test |

## Storefront pages

- Editorial home page with hero, collections, featured products and trust section
- Product archive with native WooCommerce ordering and result counts
- Product pages with gallery, price, stock, craft details and related products
- Cart and checkout optimized for clarity and mobile use
- Customer dashboard and order history
- Search, empty states and accessible error pages

## Quick start with Docker

Requirements: Docker Desktop with Docker Compose.

```bash
git clone https://github.com/alopezr777/woocommerce-store-suite.git
cd woocommerce-store-suite
cp .env.example .env
./bin/setup-demo.sh
```

Open `http://localhost:8080`.

```text
Administrator: admin
Password: password
```

## Manual installation

1. Install WordPress and WooCommerce.
2. Copy `craft-commerce` into `wp-content/themes/`.
3. Copy `store-suite-core` into `wp-content/plugins/`.
4. Activate WooCommerce, Store Suite Core and the CraftCommerce theme.
5. Open **Tools → Store Suite Demo** to create the sample catalog.
6. Configure the store under **WooCommerce → Settings → Store Suite**.

## Demo catalog

The generator creates four product collections and eight products with realistic prices, stock, descriptions and craft details. It is idempotent, so running it again will not duplicate existing demo products.

```bash
wp store-suite seed --yes
```

## Security and quality

- Nonces and capability checks protect every administrative mutation.
- Input is sanitized before storage and output is escaped at render time.
- Checkout fields use WooCommerce CRUD APIs and remain compatible with HPOS.
- No credentials, payment keys, WordPress core or WooCommerce core are committed.
- Every push performs syntax checks and installs the packages in a clean WordPress environment.

## Project status

Version `1.0.0` is a complete technical showcase suitable for extension with a real payment provider, shipping service and production product catalog.

## License

Released under the [MIT License](LICENSE).
