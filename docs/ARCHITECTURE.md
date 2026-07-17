# Architecture

WooCommerce Store Suite follows the WordPress principle that themes own presentation and plugins own portable behaviour.

## Theme boundary

`craft-commerce` controls layouts, typography, responsive behaviour, navigation and WooCommerce presentation hooks. Removing the theme does not remove product data or order features.

## Plugin boundary

`store-suite-core` owns product craft metadata, checkout fields, settings, reporting and demo generation. It uses WooCommerce CRUD objects rather than direct database writes, including for order metadata and demo products.

## Data flow

1. Administrators add craft metadata through the standard product editor.
2. WooCommerce saves the product through its CRUD layer.
3. Catalog and product hooks display sanitized metadata.
4. Checkout fields are registered through the Additional Checkout Fields API when available, with a classic-checkout fallback.
5. Order details remain compatible with WooCommerce High-Performance Order Storage.

## Demo lifecycle

The generator identifies every product by SKU. Repeated execution preserves existing products and only creates missing items. Uninstalling the companion plugin removes its configuration options but deliberately preserves products and orders.
