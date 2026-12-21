# AddSecurity Systems

AddSecurity Systems is the physical and electronic security solutions division of AddSecurity Limited. The website introduces the company's security and automation services, takes assessment requests, and supports security product orders with home delivery.

## Current website capabilities

- Security solutions for CCTV, electric fencing and perimeter security, access control, biometrics, gates, video intercoms, smart locks, lighting automation, intruder alarms, maintenance and support.
- Home and business security imagery and AddSecurity Systems branding.
- Assessment requests stored for authorised administrators at `/admin/security-inquiries`.
- Security product catalogue, cart, customer order tracking, invoice review and driver fulfilment.
- Checkout collects a district and a full home address. New orders wait for staff to confirm the delivery charge and release the invoice for payment.
- Existing school order history and records are retained in the database; school selection is removed from the customer checkout.

## Development setup

This repository is a Laravel application. Install PHP and JavaScript dependencies, copy `.env.example` to `.env`, configure the database, then run:

```powershell
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

The database seeder creates security product categories and unpublished catalogue examples. Set each product's actual price and stock in the admin product area before publishing it for checkout.
