# AddTech

AddTech sells electronics, gadgets and security products across Uganda. AddSecurity Systems is the security and automation division of AddSecurity Limited. The site supports product shopping, quotations, home delivery and security assessment requests.

## Current website capabilities

- Security solutions for CCTV, electric fencing and perimeter security, access control, biometrics, gates, video intercoms, smart locks, lighting automation, intruder alarms, maintenance and support.
- Home and business security imagery and AddSecurity Systems branding.
- Assessment requests stored for authorised administrators at `/admin/security-inquiries`.
- Database-backed product catalogue, featured and new arrivals sections, scheduled banners, cart, customer order tracking, invoice review and driver fulfilment.
- Checkout collects a district and a full home address and offers Mobile Money, Cash on Delivery, or a quotation request.
- Existing school order history and records are retained in the database; school selection is removed from the customer checkout.

## Application flows

### Customer storefront and account

1. Visitors land on the product-led home page, browse dynamic categories and products, use live product suggestions, and add in-stock products to the cart.
2. Cart quantities are checked against AddSecurity display inventory or an approved supplier offer. Checkout asks for name, contact phone, email, district, delivery location, notes, and a fulfilment/payment choice.
3. Checkout can be completed as a guest. Customers can register or sign in to access eligible orders from their account. Private order links are protected by invoice access checks.
4. The order page shows products, quantities, prices, delivery charge, payment state, and delivery progress. Customers can track orders, receive delivery updates, and confirm receipt when prompted.

### Payment and quotation choices

- **Mobile Money:** the order is created unpaid and the order page displays the amount and MTN MoMo merchant code `226850` or Airtel Money number `0702682187`. Customers send the payment with the order reference and share the transaction reference with support on WhatsApp at `+256 780 735606`. An administrator must verify funds and record the transaction reference in the order before the system treats it as paid or allocates stock for delivery.
- **Cash on Delivery:** the order is created unpaid. Staff check and pack the order, then assign a driver without marking it paid. The driver starts the trip and, after arriving, records the collection reference only after receiving the full amount. That confirmation records payment and inventory before the customer confirms receipt.
- **Request a Quotation:** the order enters the staff review queue in `Pending`. Staff review items and delivery charges, then move it through `Reviewing` to `Ready for Payment` (or reject/cancel it). The customer sees that no payment is due while review is pending. After staff releases the quote, the customer and staff agree the payment method and complete fulfilment through the verified payment process.
- **Configured online gateway:** existing Flutterwave/demo payment routes remain available when enabled by deployment configuration. Gateway callbacks must verify the provider transaction before payment is recorded. Demo mode is for dry runs only and collects no funds.

Payment is never inferred from a customer selecting a method or sending a message. Paid status, inventory consumption, supplier sale recording, and driver fulfilment are only triggered by a verified gateway result or an authorised staff confirmation of an external payment.

### Staff order and delivery workflow

1. Staff sign in through the shared `/login` page and are routed to their authorised workspace. Public pages do not expose a separate staff dashboard link.
2. Staff use **Admin → Orders** to review quotation requests, confirm or edit delivery charges, update quote status, and inspect payment method and transaction details.
3. For Mobile Money, staff verify the external receipt and use **Confirm payment received**, entering the transaction reference. For COD, staff check and pack the order and assign an approved driver while the order remains unpaid; the driver records cash collection after arrival. Both paths process inventory only after payment confirmation.
4. Drivers update the journey through transit and arrival; the customer can confirm receipt. Exceptions and manual refunds are recorded through the corresponding order tools.
5. Inventory tools cover product records, warehouse intake, transfers to display, adjustments, supplier stock, and sales/profit reporting. Only available display or approved supplier quantities can be ordered.

### Catalogue, promotions, and security enquiries

- Administrators manage products, categories, prices, stock, featured/new-arrival flags, and scheduled desktop/mobile storefront banners.
- The home page reads products and banners from the database; product prices and availability are not hardcoded into the storefront.
- Customers use the security assessment form for integrated CCTV, access control, perimeter, gate, alarm, automation, maintenance, and other project enquiries. Authorised administrators manage these requests in the security inquiry workspace.
- Suppliers manage submitted offers and stock through their supplier workspace; AddSecurity staff approve offers before they can appear for sale. Drivers use their dedicated delivery workspace.

### WhatsApp support

The public footer and order pages link to [WhatsApp +256 780 735606](https://wa.me/256780735606). Checkout choice and order reference are included in contextual links where useful. WhatsApp messages are customer-initiated; the application does not claim a payment is verified because a message was sent.

## Development setup

This repository is a Laravel application. Install PHP and JavaScript dependencies, copy `.env.example` to `.env`, configure the database, then run:

```powershell
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
npm run build
php artisan serve
```

The seeders are repeatable: they preserve edited product prices, stock and descriptions. Set each product's actual selling price and move stock to the display inventory in the admin area before it can be ordered.

## First production deployment

Configure a valid, deliverable email address and a unique password of at least 8 characters as private deployment secrets:

```dotenv
ADDSECURITY_BOOTSTRAP_ADMIN_EMAIL=owner@example.com
ADDSECURITY_BOOTSTRAP_ADMIN_PASSWORD=your-unique-long-password
ADDSECURITY_SEED_DEMO_ACCOUNTS=false
```

Run `php artisan migrate --force` and `php artisan db:seed --force`. The seeder creates one verified super administrator with a required password change at first sign in. Repeating the seed does not reset its password or overwrite edited products. If the account already exists with another role, seeding stops instead of promoting it. After successful bootstrap, remove the two bootstrap secrets from the deployment environment and rebuild the Laravel config cache. Keep demo accounts disabled online. The admin signs in at `/login` and reaches `/admin`.
