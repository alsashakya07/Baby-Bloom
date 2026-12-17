# Baby Bloom — ERD
```mermaid
erDiagram
    users ||--o{ addresses : has
    users ||--o{ orders : places
    users ||--o{ reviews : writes
    users ||--o{ wishlists : has
    users ||--o| carts : has
    categories ||--o{ products : contains
    categories ||--o{ categories : parent
    products ||--o{ product_images : has
    products ||--o{ product_variants : has
    products ||--o{ reviews : has
    products ||--o{ order_items : sold_as
    products ||--o{ cart_items : in
    products ||--o{ wishlists : saved_in
    carts ||--o{ cart_items : has
    cart_items }o--|| product_variants : variant
    orders ||--o{ order_items : has
    orders ||--o{ payments : has
    orders }o--o| coupons : uses
    orders }o--o| addresses : ships_to
```
| Table | Key columns | Relations |
|---|---|---|
| users | id, email unique, is_admin | addresses, orders, reviews, wishlists, cart |
| categories | id, slug unique, parent_id → categories | products, children/parent |
| products | id, category_id FK, slug unique, sku unique, price, stock | images, variants, reviews |
| product_images | product_id FK cascade | product |
| product_variants | product_id FK cascade, size, color, stock | product |
| addresses | user_id FK, zone inside/outside_valley | user |
| carts / cart_items | cart_id, product_id, variant_id, qty, price | user/session, product |
| wishlists | user_id + product_id unique | user, product |
| coupons | code unique, type percent/fixed, value, min_order | orders |
| orders | order_number unique, user_id, status, total, payment_method/status | items, payments, coupon, address |
| order_items | order_id FK cascade, product snapshot (name, price) | order, product |
| payments | order_id FK, method cod/esewa/khalti, transaction_id unique | order |
| banners | title, image, is_active, sort_order | — |
| reviews | product_id + user_id unique, rating 1–5 | product, user |
Soft deletes: users, categories, products, orders.
