# Hangout · Card game storefront

I built Hangout to sell a physical party game. The Laravel application connects a bilingual storefront to an order dashboard, Stripe Checkout and Packeta pickup points.

<p align="center"><img src="resources/assets/imgs/mockups/playing-cards.png" width="640" alt="The Hangout box with the Backlash and Candy Commando cards"></p>

**Retired project.** This is a source snapshot for code review. The shop is offline. Deployment files, production settings, customer records, rulebook PDFs and video files are excluded. The example environment leaves integration credentials blank.

## Follow an order

1. **Delivery** · The [Packeta widget](resources/js/Features/Packeta/index.js) lets a buyer select a pickup point during checkout.
2. **Order creation** · [OrderService](app/Services/Order/OrderService.php) updates order details and product quantities in a database transaction and records the change in the order history.
3. **Payment** · [StripeService](app/Services/Stripe/StripeService.php) builds the checkout session. The [webhook controller](app/Http/Controllers/Api/StripeWebhookController.php) passes the payload and signature to the service, which handles completed and expired sessions as well as refunds.
4. **Fulfilment** · The [admin views](resources/views/pages/admin/orders/) expose order details and invoicing. [Feature tests](tests/Feature/) cover controllers, middleware and order emails.

## Build the frontend locally

Use Node.js and npm from the repository root.

```sh
npm ci --ignore-scripts
npm run prod
```

[Laravel Mix](webpack.mix.js) compiles the storefront and admin JavaScript, builds Sass and copies the original artwork into the public directory. The frontend build runs without payment credentials.

The backend targets PHP 8.2 and Laravel 12. For local experiments use a disposable database, synthetic data and sandbox integrations. The archive is unmaintained and is intended for local review only.
