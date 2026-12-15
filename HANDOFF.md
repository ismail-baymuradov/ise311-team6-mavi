# Team 6 — Technical Handover Agreement

## 1. Application Structure

All website files are located inside app/.

Database scripts are located inside db/.

Docker configuration is located in the repository root.

Read SETUP.md for installation and execution.

## 2. Shared Database Connection

File:
app/Config.php

Provides:
- PHP session initialization.
- PDO database connection named $pdo.
- Database credentials from Docker environment.

Do not create a separate database connection.

## 3. Authentication

All internal shopping pages must begin with:

    <?php
    require_once 'includes/auth.php';
    ?>

This automatically loads Config.php and checks
whether the user is authenticated.

Unauthenticated users are redirected to Index.php.

Session fields:

    $_SESSION['user_id']
    $_SESSION['email']
    $_SESSION['basket']

## 4. Shared Navigation

Inside the HTML body, include:

    <?php require 'includes/header.php'; ?>

This provides Home, Products, Basket and Logout.

Do not duplicate the navigation code.

## 5. Shared Back Button

Example:

    <?php
    $backUrl = 'Products.php';
    require 'includes/back.php';
    ?>

Set $backUrl according to the page.

Products.php:
Return to Index.php.

Shopping.php:
Return to Products.php and restore filters.

Summary.php:
Return to the previous valid catalogue or detail
page. Default to Products.php for direct visits.

Use only validated internal destinations.

## 6. Shared CSS

Include this in the HTML head:

    <link rel="stylesheet" href="assets/css/style.css">

Available classes:

- site-header
- logo
- container
- primary-button
- back-button
- product-grid
- product-card
- product-info
- price
- error-message

Extend the stylesheet when necessary without
breaking existing pages.

## 7. Database Agreement

Database:
mavi_shop

Tables:

users
- id
- email
- password_hash

products
- id
- name
- description
- price
- fit
- color

product_images
- id
- product_id
- image_path
- sort_order

product_sizes
- id
- product_id
- size

Prices are stored in TRY using DECIMAL(10,2).

Each product represents one style/color listing.

Image sort_order 1 is the catalogue cover.

Example image path:

    assets/images/marcus-1.jpg

The actual image must exist under:

    app/assets/images/marcus-1.jpg

## 8. Catalogue to Product Details

Use the product ID in the URL.

Example:

    Shopping.php?id=1

Retrieve the selected product using a prepared
SQL statement.

Products.php stores the state in the session as:

    $_SESSION['catalogue'] = ['q' => ..., 'fit' => ..., 'color' => ...];

Set Shopping.php Back to Products.php (no clear parameter) so the catalogue restores these values. Products.php?clear=1 resets all three. The complete seed contains IDs 1–30. The final ID mapping is in data/catalogue-metadata.csv, not the provisional collection order. See SETUP.md for the one-time update to existing two-product databases.

## 9. Basket Session Agreement

The basket must use this exact structure:

    $_SESSION['basket'][product_id][size] = quantity;

Example:

    $_SESSION['basket'][1]['32'] = 2;
    $_SESSION['basket'][1]['34'] = 1;
    $_SESSION['basket'][2]['30'] = 1;

Meaning:

- Product 1, size 32, quantity 2.
- Product 1, size 34, quantity 1.
- Product 2, size 30, quantity 1.

The same product with different sizes must
remain in separate basket entries.

PHP may convert numeric string keys to integers.
Handle these consistently.

Do not store product prices in the session.
Retrieve current prices from the database.

## 10. Basket Actions

Use POST requests with:

- product_id
- size
- action

Supported Summary.php actions:

- increment
- decrement
- delete

Quantities must remain positive integers.

Decrementing quantity 1 removes the entry.

Calculate totals using integer kurus or
accurate decimal arithmetic.

Validate product IDs, sizes and actions.

## 11. Initial Test Data

Demo login:
team_six@mavi.com
password

Product ID 1:
Marcus Jeans
1499.90 TRY
Regular / Blue

Product ID 2:
James Jeans
1699.90 TRY
Slim / Black

Available sizes for both:
28, 30, 32, 34, 36

These are initial sample product records.
Verify product information against its source
when completing the final catalogue.

## 12. Database Changes

All permanent database changes must be recorded
in db/schema.sql or db/seed.sql.

MySQL initialization scripts run only when a
new database volume is created.

To recreate the database after SQL changes:

    docker compose down -v
    docker compose up -d --build

WARNING:
This deletes the existing local database contents.
Preserve required data before resetting.

## 13. GitHub Handover

Work sequentially on main.

Before starting:

    git pull origin main

After completing code, report and tests:

    git add .
    git commit -m "Describe completed work"
    git push origin main

## 14. Handover Message

From:
To:
GitHub commit:
Completed functionality:
New or modified files:
Database changes:
How to reproduce the result:
Data needed by the next student:
Report sections completed:
Tests passed:
Known issues:
Next student's first task:

## 15. Important

GitHub transfers source code, SQL scripts,
images, documentation and testing records.

It does not transfer the running database
volume or browser sessions.

The database is recreated from SQL files.
The basket is recreated by using the website.

## 16. Handover: Hakkı Emre to Tolga

From: Hakkı Emre Şamlıoğlu
To: Tolga Karabulut
GitHub commit: 64d373f

Completed functionality: product details, photo
gallery, size selection, Add to Basket, return to
the filtered catalogue.

New files:

- app/Shopping.php
- app/assets/css/shopping.css
- app/assets/js/shopping.js

Database changes: none.

How to reproduce the basket:

1. Sign in with the demo account.
2. Open http://localhost:8080/Shopping.php?id=1
3. Add size 32 twice and refresh.
4. Add size 34 once.

Observed result:

    $_SESSION['basket'][1][32] = 2;
    $_SESSION['basket'][1][34] = 1;

PHP stores these numeric size keys as integers.
Cast them to string before comparing or printing.

Unit price in MySQL: 1499.90 TRY.
Expected total: 3 x 1499.90 = 4499.70 TRY.

Tests passed: T6, T7, T8. All 30 catalogue cards
opened the correct product (30/30).

Evidence for T12, which Tolga has since recorded as
passed: after opening
product 23 from Regular + Blue, Back restored both
filters and the same five products. A signed-out
request for Shopping.php?id=1 went to Index.php.

Known issues:

- The two photos of product 1 show different jeans
  (black, then blue). Product 2 has the same problem.
  The image files need replacing.

Resolved: the Basket and View Basket links no longer
return 404. Tolga added app/Summary.php in 4b4fffb.

Report: Hakkı Emre's sections, Figures A6-A8 and the
class diagram (Appendix C) are in
report/Project_Report.docx since 5de3fbe. Hakkı Emre
will still revise the wording of these sections.
Agree on who edits the Word file first, because Git
cannot merge two versions of it.

Status on 15 December 2026: all four work packages are
on main, and qa/test-log.csv records T1-T13 as passed.

Next student's first task: complete the report parts
still marked [Tolga] in report/Project_Report.docx:
abstract, basket totals, management results, final
test results, limitations, Sections 5 and 6, basket
screenshots and the Appendix D test log. Then check
the remaining bracketed notes and export the PDF.
