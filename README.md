# AutoLaunch

A car dealership website built with PHP and MySQL. Customers browse and filter cars, reserve them online and pay at the showroom. Staff manage stock, orders, customers and enquiries from an admin panel.

![AutoLaunch home page](docs/screenshots/home.png)

## Screenshots

| Browse and filter cars | Car details |
|---|---|
| ![Car listing with filters](docs/screenshots/cars.png) | ![Car detail page](docs/screenshots/car-detail.png) |

| Admin dashboard | Admin car management |
|---|---|
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Admin car list](docs/screenshots/admin-cars.png) |

<p align="center"><img src="docs/screenshots/mobile.png" alt="Home page on a phone" width="300"></p>

## Features

**Store**
- Home page with a quick car finder, shop-by-brand tiles, latest arrivals and price drops
- Car listing with filters (make, body type, fuel, gearbox, price, year, new or used), sorting and pagination
- Car pages with photos, price and savings, specifications, stock status and similar cars
- Cart and checkout that reserve cars at database prices and update stock
- Customer accounts: sign up, sign in, edit details, change password, order history
- Contact form and "Book a test drive" requests linked to a car
- Responsive design for phones, tablets and desktops

**Admin panel** (`/admin`)
- Dashboard with reservations, stock and new messages
- Add, edit, hide and delete cars, with photo upload
- Orders, customers (including admin roles) and a message inbox
- Store name, tagline and logo settings

**Security**
- Prepared statements for every query
- Passwords hashed with bcrypt; old plain-text passwords are upgraded on the next login
- CSRF tokens on every form, admin-only access checks, image uploads checked by file type
- Database credentials kept out of the repository

## Requirements

- PHP 8.1 or newer with the `mysqli` and `fileinfo` extensions
- MySQL 8 or MariaDB 10.4+
- Apache (XAMPP, WAMP or Laragon work well) or PHP's built-in server

## Setup

1. Put the project in your web root, for example `C:\xampp\htdocs\AutoLaunch`.
2. Create a database, for example `ecommerce`, and import `database/autolaunch.sql`. This creates the tables and 41 demo cars that use the photos in `admin/upload`.
3. Copy `config.example.php` to `config.local.php` and enter your database name, user and password. `config.local.php` is ignored by git.
4. Open `http://localhost/AutoLaunch/`.

Or run it with PHP's built-in server from the project folder:

```bash
php -S 127.0.0.1:8080
```

### Demo accounts

The demo data includes two accounts. Change their passwords or delete them before going live.

| Role     | Email                    | Password          |
|----------|--------------------------|-------------------|
| Admin    | admin@autolaunch.test    | `AdminDemo#2026`  |
| Customer | driver@autolaunch.test   | `DriverDemo#2026` |

### Upgrading an existing database

If you already have an AutoLaunch database from before the redesign, back it up and run `database/migrations/001_car_details_and_messages.sql` once. It adds the optional car details (mileage, fuel, gearbox, body type, colour) and the messages table. Existing cars, customers and orders are kept.

## Configuration

- Store name, tagline and logo: **Admin > Settings**
- Phone, email, address and opening hours: the `$site` array at the top of `includes/bootstrap.php`
- Brands, body types and fuel types: the constants in `includes/bootstrap.php`

## Project structure

```
index.php, cars.php, viewdetail.php    Store pages
cart.php, checkout.php, manage_cart.php
login.php, signup.php, profile.php, logout.php
about.php, contact.php
includes/bootstrap.php                 Session, settings and shared helpers
includes/layout/                       Header, footer and car card
functions/functions.php                Car queries
admin/                                 Admin panel
css/app.css, css/admin.css             Styles
database/                              Schema, demo data and migrations
```

## Credits

AutoLaunch started from [ShahandFahad/E-Commerce](https://github.com/ShahandFahad/E-Commerce), a PHP e-commerce project by Shah Fahad, and was reworked into a car dealership. Car photos belong to their respective manufacturers and are used for demonstration only.
