# Hangout · From storefront to fulfilment

<p><img src="./docs/stack/php.svg" alt="PHP" height="32"> <img src="./docs/stack/laravel.svg" alt="Laravel" height="32"> <img src="./docs/stack/mysql.svg" alt="MySQL" height="32"> <img src="./docs/stack/javascript.svg" alt="JavaScript" height="32"> <img src="./docs/stack/sass.svg" alt="Sass" height="32"> <img src="./docs/stack/stripe.svg" alt="Stripe" height="32"></p>

I built the online store for Hangout, a physical party card game. Customers could order in English or Slovak and choose a Packeta pickup point or home delivery. The same Laravel application gave me an order queue, payment records and invoices.

**[Mobile checkout](#mobile-checkout)** · [Order management](#order-management) · [Follow an order](#follow-an-order) · [Build the frontend](#build-the-frontend-locally)

![Hangout storefront with an illustrated cast of party animals and a Buy Now button](screenshots/storefront.jpg)

**Retired store.** I captured these screens from the Laravel application running locally with a temporary SQLite database. All customer details and orders are fictional. The shop is offline.

## Mobile checkout

The buyer chooses a quantity, enters delivery details and selects a payment and shipping method. Open any screen to see it at full size.

| Storefront | Order details | Payment and shipping |
|:---:|:---:|:---:|
| [![Mobile storefront](screenshots/mobile.jpg)](screenshots/mobile.jpg) | [![Quantity controls and customer details](screenshots/checkout.jpg)](screenshots/checkout.jpg) | [![Card payment, pickup and delivery options](screenshots/delivery.jpg)](screenshots/delivery.jpg) |

<details>
<summary><strong>See the desktop product page</strong> · Card artwork, pricing and purchase button</summary>

![Desktop product section with the game box, cards and discounted price](screenshots/product.jpg)

</details>

[Checkout controller](app/Http/Controllers/Order/OrderController.php) · [Packeta widget](resources/js/Features/Packeta/index.js)

## Order management

The admin can find an order by number, name, email or status. In the example below, order **1048** has shipped. Opening it shows two games at €20 each, €2.50 shipping and a €42.50 total.

[![Admin order queue with status filters, payment methods and sample orders](screenshots/orders.jpg)](screenshots/orders.jpg)

<details>
<summary><strong>Open order 1048</strong> · Items, delivery, billing and invoice action</summary>

![Shipped order with two games, a delivery charge and fictional customer data](screenshots/order-detail.jpg)

[Order list](resources/views/pages/admin/orders/index.blade.php) · [Order detail](resources/views/pages/admin/orders/show.blade.php) · [Invoice template](resources/views/pages/admin/orders/invoice.blade.php)
</details>

## Follow an order

```mermaid
flowchart LR
    Form[Checkout] --> Order[Order service]
    Order --> DB[(Orders and items)]
    Order --> Stripe[Stripe Checkout]
    Stripe -->|Signed event| Hook[Webhook controller]
    Hook --> Payments[Stripe service]
    Payments --> DB
    DB --> Admin[Order dashboard]
```

1. **Save the order.** [OrderService](app/Services/Order/OrderService.php) updates the items, delivery details and order history in a database transaction.
2. **Handle payment events.** [StripeService](app/Services/Stripe/StripeService.php) creates the checkout session. The [webhook controller](app/Http/Controllers/Api/StripeWebhookController.php) passes the payload and signature to the service, which processes completed sessions, expirations and refunds.
3. **Review the result.** The [admin screens](resources/views/pages/admin/orders/) expose the order and invoice. The [feature tests](tests/Feature/) cover controllers, middleware and order emails.

## Build the frontend locally

Use Node.js and npm from the repository root.

```sh
npm ci --ignore-scripts
npm run prod
```

[Laravel Mix](webpack.mix.js) compiles the storefront and admin JavaScript, builds Sass and copies artwork to the public directory. Building these assets requires no integration credentials.

The backend targets PHP 8.2 and Laravel 12. This unmaintained snapshot excludes deployment settings, customer records, rulebook PDFs and video files. Use a disposable database, synthetic data and sandbox integrations for local experiments.
