# AddTech

AddTech sells electronics, gadgets and security products across Uganda. AddSecurity Systems is the security and automation division of AddSecurity Limited. The site supports product shopping, quotations, home delivery and security assessment requests.

## Current website capabilities

- Security solutions for CCTV, electric fencing and perimeter security, access control, biometrics, gates, video intercoms, smart locks, lighting automation, intruder alarms, maintenance and support.
- Home and business security imagery and AddSecurity Systems branding.
- Assessment requests stored for authorised administrators at `/admin/security-inquiries`.
- Database-backed product catalogue, featured and new arrivals sections, scheduled banners, cart, customer order tracking, invoice review and driver fulfilment.
- Checkout collects a district and a full home address. New orders wait for staff to confirm the delivery charge and release the invoice for payment.
- Existing school order history and records are retained in the database; school selection is removed from the customer checkout.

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
