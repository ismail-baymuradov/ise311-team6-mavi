# ISE311 — Team 6 — Mavi Jeans

## 1. Project Overview

A database-driven jeans shopping website developed
using PHP, HTML, CSS, JavaScript and MySQL.

Presentation: 15–16 December 2026.

Grading:
- Website code: 70%
- Project report: 20%
- Website presentation: 10%

## 2. Getting Started

Follow SETUP.md to install and run the project.

Website:
http://localhost:8080/Index.php

Demo login:
- Email: team_six@mavi.com
- Password: password

Docker provides Apache, PHP and MySQL.
XAMPP is not required.

## 3. Team Workflow

Development order:

Ismayil → Yunus → Hakkı Emre → Tolga

Everyone works on the main branch sequentially.
Only the current owner edits the shared report.

Before starting:

    git pull origin main

After completing your responsibilities:

    git add .
    git commit -m "Describe completed functionality"
    git push origin main

Notify the next student after pushing.

Do not start editing shared files before the
previous student finishes their handover.

## 4. Task Distribution

### Student 1 — Ismayil Baymiradov

Database and application foundation.

Responsibilities:
- Docker environment.
- MySQL database schema and seed data.
- Config.php.
- Index.php.
- Login, logout and session initialization.
- Shared CSS.
- Shared authentication and navigation components.
- Two initial products with images and sizes.
- Setup documentation.

Report responsibilities:
- Cover and available contact details.
- Section 1.
- Section 3: environment, architecture and login.
- Appendix A: login screenshots.
- Appendix B: ER diagram and database schema.
- Relevant testing records.
- Section 4: handover information.

### Student 2 — Yunus Kanat

Product catalogue, search and classification.

Main file:
app/Products.php

Responsibilities:
- Expand the database to exactly 30 products.
- Update db/seed.sql with all product data.
- Store images in app/assets/images/.
- Provide at least two images per product.
- Record product and image sources in data/sources.csv.
- Display product information and cover images.
- Implement text search.
- Implement fit and color filters.
- Support combined filters and clearing filters.
- Handle empty search results.
- Preserve search and filter values in the session.
- Link products to Shopping.php?id=PRODUCT_ID.
- Reuse shared authentication, header and back button.

Report responsibilities:
- Section 2: background and sources.
- Section 3: catalogue implementation.
- Section 4: catalogue results.
- Appendix A: catalogue screenshots.
- Appendix B: representative SQL queries.
- Relevant testing records and references.

Handover requirements:
- Exactly 30 products in the database.
- Working search and both filters.
- Working product images.
- One known product ID, price, sizes and image paths.
- Updated report and testing records.

### Student 3 — Hakkı Emre Şamlıoğlu

Product details and shopping basket.

Main file:
app/Shopping.php

Responsibilities:
- Receive the selected product ID.
- Retrieve product information from MySQL.
- Display description, price, fit and color.
- Display available sizes.
- Display multiple product images.
- Implement image switching using plain JavaScript.
- Implement Add to Basket.
- Validate product IDs and selected sizes.
- Store basket information in PHP sessions.
- Increase quantity when the same product and size
  are added again.
- Keep different sizes as separate basket entries.
- Redirect after successful POST requests.
- Handle invalid product IDs.
- Restore catalogue filters when returning.
- Reuse shared authentication and navigation.

Report responsibilities:
- Section 3: product details and basket method.
- Section 4: product details and basket results.
- Appendix A: product details and gallery screenshots.
- Appendix C: class/domain model diagram.
- Relevant testing records.

Handover requirements:
- Working product details and image gallery.
- Working size selection.
- Working session-based basket.
- Exact instructions to reproduce a sample basket.
- Updated report and testing records.

### Student 4 — Tolga Karabulut

Basket summary and final integration.

Main file:
app/Summary.php

Responsibilities:
- Read basket information from the session.
- Retrieve current product prices from MySQL.
- Display product, image, size, quantity and price.
- Display individual subtotals.
- Implement quantity increment.
- Implement quantity decrement.
- Remove the line when decrementing quantity 1.
- Implement product deletion.
- Calculate and display the grand total.
- Handle an empty basket.
- Return to the previous valid shopping page.
- Perform complete system testing.

Report responsibilities:
- Section 3: basket totals and calculation.
- Section 4: management, prototype, testing
  and limitations.
- Sections 5 and 6.
- Abstract.
- Appendix A: basket summary screenshots.
- Appendix D: consolidated test log.
- Final formatting and reference verification.
- Export the completed Word report to PDF.

Final handover:
- Complete working website.
- Complete report.
- All requirements checked.
- All test results recorded.
- Final GitHub commit.

## 5. Shared Development Rules

Read HANDOFF.md before writing code.

- Use PHP, HTML, CSS and plain JavaScript.
- Do not use jQuery or other programming languages.
- Use the existing MySQL database structure.
- Use prepared SQL statements.
- Use the shared authentication component.
- Use the shared navigation components.
- Extend the shared CSS when necessary.
- Keep database changes in SQL files.
- Commit all required images.
- Do not commit personal credentials.
- Do not introduce unnecessary dependencies.

## 6. Report and Testing

Shared report:
report/Project_Report.docx

Screenshots:
report/evidence/

Requirement checklist:
qa/requirements.csv

Testing records:
qa/test-log.csv

Product and image sources:
data/sources.csv

Each student completes their assigned report
sections and records actual test results before
handing the project to the next student.

## 7. Presentation

Ismayil:
- Environment and database.
- Login demonstration.

Yunus:
- Product catalogue.
- Search and filtering.

Hakkı Emre:
- Product details and image gallery.
- Adding products to the basket.

Tolga:
- Basket summary.
- Quantity changes, deletion and totals.

## 8. References

- ISE311 Fall 2026–2027 Term Project Brief.
- https://www.mavi.com/
- https://www.mavi.com/tum-urunler/jean/c/0
