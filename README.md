# AddSecurity Limited

AddSecurity Limited operates two specialist divisions. **AddTech** is the consumer technology and electronics division, focused on convenient shopping for devices, appliances and accessories. **AddSecurity Systems** designs, supplies, installs and maintains physical and electronic security and automation systems for homes, businesses and institutions.

The website keeps the divisions distinct in their company information, support and security assessment flows. Customers can browse both divisions' products in one shared catalogue, cart, checkout, order tracking and delivery flow.

## Current website capabilities

- AddTech products include phones, tablets, computers, audio, home entertainment, appliances, smart home devices, power solutions and accessories.
- AddSecurity Systems solutions include CCTV, electric fencing and perimeter security, access control, biometrics, gates, video intercoms, smart locks, lighting automation, intruder alarms, maintenance and support.
- AddTech and AddSecurity Systems have separate descriptions and support paths. Security assessment requests are stored for authorised administrators at `/admin/security-inquiries`.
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
- Pricing settings let authorised administrators set a customer markup percentage (12% by default) and apply it to all catalogue and supplier wholesale prices. Product rows also have quick wholesale/customer price editing; warehouse and display quantities remain managed through audited inventory actions.
- The admin dashboard presents AddTech commerce and AddSecurity Systems assessment work as separate division areas. Product catalogue, inventory, banners, customer orders and delivery remain shared AddSecurity Limited marketplace tools.
- The home page reads products and banners from the database; product prices and availability are not hardcoded into the storefront.
- AddTech product advice and after-sales help are available through the AddTech support link. Customers use the separate AddSecurity Systems assessment form for CCTV, access control, perimeter, gate, alarm, automation, maintenance and other security project enquiries.
- Suppliers manage submitted offers and stock through their supplier workspace; authorised AddSecurity Limited staff approve offers before they can appear for sale. Drivers use their dedicated delivery workspace.

### Inventory quantities and profit

- **Received quantity** is the sum of opening stock and later intake batches. Transfers and sales never increase or overwrite this received total.
- On product creation, **warehouse** and **display** are two separate starting allocations. Entering warehouse `10` and display `5` records **15 units received**. For **10 total**, with 5 initially on display, enter warehouse `5` and display `5`.
- **Active on website** controls catalogue visibility. It does not transfer warehouse units. Initial display quantities are allocated directly to display; later use **Move to display** only on **Inventory → Warehouse**. The overview and display pages link to the product in the warehouse. An empty warehouse disables transfers, and the server rechecks current warehouse stock inside a transaction before every transfer, including submissions from stale forms.
- Each transfer subtracts from warehouse and adds the same quantity to display. Receiving 10 into warehouse, transferring 5 twice, then selling 3 leaves **10 received, 0 warehouse, 7 display**. A third transfer fails when warehouse is empty. Transfer value is the value of existing goods being relocated, not a second acquisition expense or sales revenue.
- `InventoryService` owns stock mutations, transactions, row locks, batch allocation and payment retry protection. `Product::withInventoryBalances()` supplies the shared balance queries used by inventory pages. `MoneyCalculator` supplies monetary multiplication and signed margins to owned sales, supplier sales, packing adjustments and product margin displays.
- Paid sales consume the oldest available display batches first (FIFO). Gross profit is the actual item revenue less the acquisition cost of those batches. Current catalogue cost and markup are indicative; changing them does not recalculate previous sale profit. Delivery charges, supplier settlement and driver payouts are recorded separately from item margin. Gross profit is not net business profit after operating expenses.
- Received quantities and acquisition cost cannot be rewritten after a batch is transferred or sold. Unused receipts remain editable; notes can still be corrected. Reverse eligible unused transfers first when correcting a receipt, or record a new intake. Packing write-offs split the original paid deduction and do not deduct stock twice. Retained acquisition losses remain in profit reports after an unavailable order is fully refunded.
- Admin money fields preserve numeric values when displaying separators, including database values such as `280000.00`. Selling prices and payment amounts use whole UGX, matching checkout totals; fractional selling prices are rejected instead of silently truncated. Acquisition cost snapshots retain two decimal places.

After deployment, run this **read-only** check against the live database, preferably while staff are not changing stock:

```bash
php artisan addsecurity:audit-inventory
```

The command compares product warehouse/display balances with costed batches and movement totals, checks each batch's received and remaining quantities, and checks recorded sale/write-off margins. It reports discrepancies and exits with code 1 when found; it never resets quantities, rewrites prices or infers missing receipts. Staff must reconcile reported discrepancies with actual supplier invoices and physical stock. These checks cannot establish whether a manually entered supplier price or opening count was correct.

Run the relevant stock-flow and money-format regressions with:

```bash
php artisan test --filter='InventoryIntegrityTest|AdminProductManagementTest|InventorySectionsTest|SupplierMarketplaceFlowTest|ReportingIntegrityTest|OrderFulfilmentWorkflowTest'
node --test tests/js/admin-money-inputs.test.cjs
npm run build
```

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

### Transactional email

The local default uses Laravel's `log` mailer and does not deliver messages to inboxes. For live delivery, configure the sending mailbox in deployment secrets; never commit the mailbox password:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=your-provider-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-sending-mailbox
MAIL_PASSWORD=your-mailbox-app-password
MAIL_FROM_ADDRESS=your-verified-sending-address
MAIL_FROM_NAME="AddTech / AddSecurity Limited"
```

Use the host, port and encryption required by the email provider, then run `php artisan config:clear` (or rebuild the production config cache). A quotation request sends the customer a receipt and emails active invoice reviewers, while retaining the existing admin notification and push alert. Releasing a quote sends the customer one email with the final total, payment option and a secure quote link. Guest quote links expire after 14 days. The admin order page's **Confirm payment received** action records an externally verified Mobile Money payment or cash collection, stores its reference, allocates inventory and sends the existing payment confirmation email. The app does not mark a payment received just because a customer says they paid.

## First production deployment

Configure a valid, deliverable email address and a unique password of at least 8 characters as private deployment secrets:

```dotenv
ADDSECURITY_BOOTSTRAP_ADMIN_EMAIL=owner@example.com
ADDSECURITY_BOOTSTRAP_ADMIN_PASSWORD=your-unique-long-password
ADDSECURITY_SEED_DEMO_ACCOUNTS=false
```

Run `php artisan migrate --force` and `php artisan db:seed --force`. The seeder creates one verified super administrator with a required password change at first sign in. Repeating the seed does not reset its password or overwrite edited products. If the account already exists with another role, seeding stops instead of promoting it. After successful bootstrap, remove the two bootstrap secrets from the deployment environment and rebuild the Laravel config cache. Keep demo accounts disabled online. The admin signs in at `/login` and reaches `/admin`.
