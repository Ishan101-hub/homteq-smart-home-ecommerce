# homteq — Smart Home E-Commerce Platform

A full-stack PHP/MySQL e-commerce web application for browsing, purchasing, and managing smart home products. Features a session-based shopping basket, user authentication with role separation, and a dynamic product catalogue — all built without any framework using core PHP and MySQLi.

Built as coursework for the University of Westminster / Informatics Institute of Technology.

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [How to Run Locally](#how-to-run-locally)
- [Page Breakdown](#page-breakdown)
- [Session Management](#session-management)
- [Known Limitations](#known-limitations)
- [Future Improvements](#future-improvements)

---

## Overview

homteq is a highly-specialised online retailer offering smart home devices across three categories — **Smart Security**, **Smart Energy**, and **Smart Speakers**. The application allows customers to browse the product catalogue, add items to a session-based basket, and check out after logging in. Admin users have a separate access level managed through the same authentication system.

---

## Features

- **Product catalogue** — dynamically rendered from a MySQL database with product images, short descriptions, and prices
- **Product detail page** — full description, large image, stock quantity, and quantity selector
- **Session-based shopping basket** — add items, remove individual items, clear entire basket, calculate running total and subtotals
- **User authentication** — login / logout with PHP sessions
- **Role-based access** — Customer and Admin user types stored in the database and exposed via session
- **Login state display** — logged-in user's name and role shown on every page via `detectlogin.php`
- **About page** — static content page describing the brand and product categories

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend language** | PHP 8 (procedural) |
| **Database** | MySQL |
| **Database extension** | MySQLi |
| **Frontend** | HTML5, CSS3 |
| **Session & auth** | PHP `$_SESSION` |
| **Server environment** | Apache via XAMPP / LAMP |
| **Data passing** | `$_POST` (forms), `$_GET` (URL parameters) |
| **Dev tools** | phpMyAdmin, Git, GitHub |

---

## Project Structure

```
Smart-Home-E-Commerce-Web-Application/
│
├── index.php              # Homepage — product catalogue listing
├── prodbuy.php            # Product detail page — full info + add to basket
├── basket.php             # Shopping basket — view, remove, total
├── clearbasket.php        # Clears the entire basket session
├── login.php              # Login form
├── login_process.php      # Login form handler — validates credentials, sets session
├── logout.php             # Destroys session, logs out user
├── aboutus.php            # About homteq page
├── detectlogin.php        # Reusable include — shows logged-in user on every page
│
├── headfile.html          # Shared site header / navigation (included on all pages)
├── footfile.html          # Shared site footer (included on all pages)
├── template.php           # Page template reference
│
├── mystylesheet.css       # Global stylesheet
│
├── db.php                 # ⚠ Database credentials — excluded from version control
├── db.sample.php          # ✅ Credentials template — copy this to db.php
│
├── homteq_db_tables.sql   # SQL script to create and seed the database
├── homteq_logo.png        # Brand logo
├── bgimg.jpg              # Background image
│
└── images/
    ├── hivebig.jpg        # Product image (large)
    ├── hivesmall.jpg      # Product image (small/thumbnail)
    └── loggedinuser.png   # Icon shown next to logged-in user name
```

---

## Database Schema

The SQL setup script is provided in `homteq_db_tables.sql`. It creates and seeds the following tables:

**`Product`**

| Column | Type | Description |
|--------|------|-------------|
| `prodId` | INT (PK) | Unique product identifier |
| `prodName` | VARCHAR | Product name |
| `prodPicNameSmall` | VARCHAR | Filename of thumbnail image |
| `prodPicNameLarge` | VARCHAR | Filename of full-size image |
| `prodDescripShort` | VARCHAR | Short description for catalogue listing |
| `prodDescripLong` | TEXT | Full description for product detail page |
| `prodPrice` | DECIMAL | Product price |
| `prodQuantity` | INT | Stock quantity |

**`Users`**

| Column | Type | Description |
|--------|------|-------------|
| `userId` | INT (PK) | Unique user identifier |
| `userFName` | VARCHAR | First name |
| `userSName` | VARCHAR | Surname |
| `userEmail` | VARCHAR (UNIQUE) | Email address used for login |
| `userPassword` | VARCHAR | Password |
| `userType` | VARCHAR | Role — `Customer` or `Admin` |

---

## How to Run Locally

**Requirements:** XAMPP (or any Apache + MySQL + PHP stack), PHP 8+

```bash
# 1. Clone the repository
git clone https://github.com/<your-username>/homteq-smart-home-ecommerce.git

# 2. Move the project folder into your XAMPP htdocs directory
#    e.g. C:/xampp/htdocs/homteq  (Windows)
#         /Applications/XAMPP/htdocs/homteq  (macOS)

# 3. Set up the database
#    - Open phpMyAdmin (http://localhost/phpmyadmin)
#    - Create a new database (e.g. homteq_db)
#    - Import homteq_db_tables.sql into that database

# 4. Configure your database connection
cp db.sample.php db.php
#    Open db.php and fill in your credentials

# 5. Start Apache and MySQL in XAMPP Control Panel

# 6. Visit the app in your browser
open http://localhost/homteq/index.php
```

---

## Page Breakdown

| Page | File | What it does |
|------|------|--------------|
| Home | `index.php` | Queries all products from DB, renders catalogue table with images, names, short descriptions and prices. Each product links to its detail page via `?u_prod_id=` URL parameter. |
| Product Detail | `prodbuy.php` | Receives product ID via `$_GET`, queries single product, displays full image, long description, stock count, and a quantity dropdown. Submits to basket via POST. |
| Basket | `basket.php` | Receives `h_prodid` and `prod_quantity` via POST, stores in `$_SESSION['basket']` (2D associative array keyed by product ID). Loops through session to display all basket items with subtotals and running total. Handles item removal via `del_prodid` POST. |
| Clear Basket | `clearbasket.php` | Calls `unset($_SESSION['basket'])` to clear the basket session array. |
| Login | `login.php` | Renders login form with email and password fields, submits via POST to `login_process.php`. |
| Login Process | `login_process.php` | Validates form fields, queries Users table by email, compares password, sets session variables (`userid`, `fname`, `sname`, `usertype`) on success, redirects by user type. |
| Logout | `logout.php` | Calls `unset($_SESSION)` and `session_destroy()` to fully clear session. |
| About | `aboutus.php` | Static content page with brand description and product category highlights. |
| Detect Login | `detectlogin.php` | Reusable include: checks `$_SESSION['userid']`, displays logged-in user's name and role at the top right of every page if set. |

---

## Session Management

PHP `$_SESSION` is used across the application for two purposes:

**Basket** — stored as a 2D associative array:
```php
$_SESSION['basket'][$productId] = $quantity;
```

**User authentication** — set on successful login:
```php
$_SESSION['userid']   = $arrayU['userId'];
$_SESSION['fname']    = $arrayU['userFName'];
$_SESSION['sname']    = $arrayU['userSName'];
$_SESSION['usertype'] = $arrayU['userType'];  // 'Customer' or 'Admin'
```

Every page calls `session_start()` at the top. `detectlogin.php` checks for `$_SESSION['userid']` to conditionally display the logged-in user banner.

---

## Known Limitations

These are acknowledged areas from the original build — common in educational PHP projects:

- SQL queries use raw string concatenation instead of prepared statements (SQL injection risk)
- Passwords stored and compared in plain text (no hashing)
- Debug `echo` statements left in `basket.php` and `prodbuy.php` (product ID and quantity output)
- No input sanitisation on `$_GET['u_prod_id']` and `$_POST['prod_quantity']`

---

## Future Improvements

- Replace all raw SQL with prepared statements (`mysqli_prepare` / `bind_param`) to prevent SQL injection
- Implement `password_hash()` / `password_verify()` for secure password storage
- Add input validation and type-casting (`(int)$_GET['u_prod_id']`)
- Remove debug echo statements
- Build out `checkout.php` and `signup.php` (referenced in basket but not yet implemented)
- Add admin dashboard for product and order management
- Integrate a payment gateway (e.g. Stripe)
- Migrate to PDO for database-agnostic queries
