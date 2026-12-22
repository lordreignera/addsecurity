# AddSecurity Systems application flow

AddSecurity Systems is the physical and electronic security division of AddSecurity Limited. The Laravel application supports its public product catalogue, customer orders and security assessment requests, with staff workspaces for administration, finance, supply and delivery.

## Public website

- `/` displays database-backed products, categories, banners, featured products, latest products, security solutions and the assessment contact form.
- `/products` filters and sorts active products. Header suggestions use the same product matching rules as the catalogue.
- `/cart` accepts priced products with available display or approved supplier stock. Checkout creates a payable invoice directly; the customer can continue to the configured payment provider without waiting for a staff quotation.
- `/track-order` lets customers follow orders using their reference and verified contact details.
- `/login` is shared by customers and staff. The signed-in account is sent to the workspace selected by its role.

## Staff workspaces

- Super administrators and administrators use `/admin` for products, categories, inventory, banners, orders, assessment requests, users, permissions and reports.
- Finance administrators use `/finance` for profit and delivery-fee reporting.
- Suppliers use `/supplier` for offers, stock and earnings.
- Delivery staff use `/driver` for availability and assigned deliveries.
- Customers use `/customer` for their orders.

## Product and inventory pricing

`products.cost_price` stores private wholesale or supplier cost. `products.price` stores the customer selling price. Supplier offers have separate supplier and customer prices. Product cards, search suggestions, cart totals and invoices use the customer price. Warehouse stock becomes available to the website after staff move it into display stock; approved supplier stock follows the offer's availability and price.

Product images are read from `public/images/products` when available. Catalogue seed data sets an initial customer price at 30% above supplier cost, rounded to the nearest UGX 1,000. Products with an unconfirmed supplier cost stay hidden until priced. Normal deployment seeding does not create opening stock.

## Orders and legacy records

New orders use home delivery and produce a payable invoice after checkout. AddSecurity delivery rates are not configured yet, so the current AddSecurity delivery fee is UGX 0; approved supplier delivery fees are added separately. Historical order records and their school references remain available to administrators where they were saved, while school selection and school delivery workflows are removed from active website routes.

The database uses the historical `shopping_lists` table for customer orders and uploaded-list records. New public uploads are directed to the security assessment form; new orders are created through the cart.

## Fresh deployment

Configure a valid bootstrap administrator email and password with at least eight characters as private deployment environment variables. Then run:

```powershell
php artisan migrate --force
php artisan db:seed --force
npm ci
npm run build
php artisan optimize
```

The initial administrator is created once and marked to change the password at first sign-in. Re-seeding preserves an existing administrator's changed password and product edits. See [Laravel Cloud production security](laravel-cloud-security.md) for deployment settings.

The catalogue seeder assigns a temporary customer price from known supplier cost and creates 10 warehouse plus 10 display units once for priced catalogue items that have no inventory history. Rerunning it does not replenish stock that has already been sold or edited. For a local no-charge checkout dry run, set `ADDSECURITY_PAYMENT_MODE=demo` in `.env`. Demo payments never call the payment gateway. Do not enable demo payment mode for a public production deployment.
