# Travel CRM — Laravel Setup & Module Documentation

## Overview
All Travel CRM UI screens from `resources/views/travelcrm/` have been set up as a structured Laravel 12 MVC application using a shared Blade layout, header/footer partials, formatted Blade views, and module-wise controllers.

No original files were removed:
- `resources/views/travelcrm/` — kept intact as original source
- `resources/views/travelcrm_backup/` — kept intact as backup
- `resources/views/welcome.blade.php` — kept accessible at `/welcome`

## Directory Structure

```text
app/Http/Controllers/
├── TravelCrmController.php          # Screen fallback (/screens/{screen}) & legacy redirects
└── Crm/
    ├── BaseCrmController.php        # Shared safe Blade screen renderer
    ├── DashboardController.php      # Dashboard & Workflow Guide
    ├── TripController.php           # Trips, quotes, sales reports, mail, plan requests
    ├── BookingController.php        # Hotel bookings, check-in/outs, operational, visa
    ├── AccountingController.php     # Incoming/outgoing payments, accounts, transactions
    ├── ServiceController.php        # Hotels, transport, activities, prices, data drive, visa
    ├── SupplierController.php       # Package, transport, activity, hotel, visa suppliers
    ├── TaskController.php           # Tasks, notifications, release notes
    └── OrganizationController.php   # Organization & settings

resources/views/
├── layouts/
│   └── travelcrm.blade.php          # Master Blade layout
├── partials/travelcrm/
│   ├── header.blade.php             # Notification banner, dialog & navigation bar
│   └── footer.blade.php             # Footer & static preview modal
└── crm/
    ├── dashboard.blade.php
    ├── guide.blade.php
    └── screens/                     # 139 formatted Blade screen views

public/travelcrm/
├── assets/                          # bootstrap.min.css, sembark.css, screens.css, fonts
├── Dashboard-12-19-2026_04_32_PM.png
└── Travel-CRM-Workflow.pdf

routes/web.php                       # All module routes, screen routes & legacy aliases
```

## Modules & Routes

| Module | Controller | Key Routes |
| --- | --- | --- |
| Dashboard & Guide | `DashboardController` | `/`, `/index.html`, `/guide`, `/guide.html` |
| Trips | `TripController` | `/crm/trips`, `/crm/trips/new`, `/crm/trips/{trip}`, `/crm/trips/sales-reports`, `/crm/trips/plan-requests`, `/crm/trips/mail-messages`, `/crm/trips/check-in-out-reports`, `/crm/trips/quote-bookings-diff` |
| Bookings | `BookingController` | `/crm/bookings/hotels`, `/crm/bookings/check-in-outs`, `/crm/bookings/operational-calendar`, `/crm/bookings/operational`, `/crm/bookings/visa` |
| Accounting | `AccountingController` | `/crm/accounting/incoming-payments`, `/crm/accounting/outgoing-payments`, `/crm/accounting/accounts`, `/crm/accounting/transactions`, `/crm/accounting/credit-consumption` |
| Services | `ServiceController` | `/crm/services/hotels`, `/crm/services/hotel-prices`, `/crm/services/transport`, `/crm/services/transport-prices`, `/crm/services/activities`, `/crm/services/activity-prices`, `/crm/services/data-drive`, `/crm/services/visa` |
| Suppliers | `SupplierController` | `/crm/suppliers/tour-package`, `/crm/suppliers/transport`, `/crm/suppliers/activity`, `/crm/suppliers/hotel`, `/crm/suppliers/visa` |
| Tasks & Updates | `TaskController` | `/crm/tasks`, `/crm/tasks/notifications`, `/crm/tasks/release-notes` |
| Organization | `OrganizationController` | `/crm/organization`, `/crm/organization/settings` |
| All 139 Screens | `TravelCrmController` | `/screens/{screen}` (with or without `.html`) |
| Legacy Shortcuts | `TravelCrmController` | `/{page}` (30 top-level `.html` redirects such as `/accounting.html`, `/leads.html`, `/trips.html`) |

## Running Locally

```bash
php artisan serve
```

Then open `http://127.0.0.1:8000/`.

## Notes
- `resources/views/crm/screens/org-templates.blade.php` escapes literal template tokens (`@{{BRAND_NAME}}`, `@{{CUSTOMER_NAME}}`, `@{{NIGHTS_DAYS}}`, `@{{START_DATE}}`, `@{{TRIP_BRANDED_ID}}`) so Blade renders them literally instead of evaluating them as PHP.
- When running `php artisan migrate:status`, Laravel attempted to connect to MySQL database `jammutravel` even though `.env` sets `DB_CONNECTION=sqlite`. Run `php artisan config:clear` or create the `jammutravel` database in MySQL before running migrations.
