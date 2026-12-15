# Mavi Jeans — Local Setup Guide

## 1. Requirements

- Git
- Docker Desktop with Docker Compose
- Visual Studio Code (recommended)
- Web browser

No separate installation of XAMPP, Apache, PHP or MySQL
is required.

## 2. Technology Stack

| Technology | Version |
|---|---|
| PHP | 8.4 |
| MySQL Community Server | 8.4.13 (tested) |
| Apache | Included in PHP Docker image |
| Frontend | HTML, CSS, JavaScript |
| Database access | PHP PDO |
| Session management | Native PHP sessions |

## 3. Clone the Repository

Open a terminal in your preferred project directory:

    git clone https://github.com/ismail-baymuradov/ise311-team6-mavi.git
    cd ise311-team6-mavi
    code .

Access to the private GitHub repository is required.

## 4. Start the Application

Start Docker Desktop and execute:

    docker compose up -d --build

Docker automatically builds the web container,
starts MySQL, creates the database and imports
the initial SQL files on the first launch.

Open:

http://localhost:8080/Index.php

## 5. Demo Login

Email: team_six@mavi.com
Password: password

This account is for classroom demonstration only.
Registration is not required.

## 6. Database Configuration

| Setting | Value |
|---|---|
| Host | db |
| Port | 3306 |
| Database | mavi_shop |
| Username | mavi_user |
| Password | mavi_dev_password |

These are local development credentials.

Config.php automatically retrieves the connection
settings from compose.yaml.

MySQL is accessible internally through Docker.

## 7. Database Structure

The database contains four tables:

- users
- products
- product_images
- product_sizes

Initialization files:

1. db/schema.sql
2. db/seed.sql

The complete seed contains 30 products, 60 image rows and 150 demonstration size rows. IDs 1 and 2 are the original Marcus and James sample listings. See data/catalogue-metadata.csv for the new product mapping.

## 8. Access MySQL

    docker compose exec db mysql -u mavi_user -p mavi_shop

Enter the database password when prompted.

Example queries:

    SHOW TABLES;
    SELECT * FROM products;

Exit MySQL:

    exit;

## 9. Stop the Application

    docker compose down

Database contents are preserved.

## 10. Reset the Database

WARNING: This deletes the local database volume
and all changes made directly to that database.

    docker compose down -v
    docker compose up -d --build

The database will be recreated using the SQL files.

Always record permanent database changes in the
repository's SQL files before resetting.

## 11. Receive the Latest Team Updates

Before starting your assigned work:

    git pull origin main

For a fresh clone, Docker initializes all 30 products automatically. For an existing database with exactly the original two products, use the one-time update below (do not run twice):

    docker compose cp data/catalogue-additions.sql db:/tmp/catalogue-additions.sql
    docker compose exec db mysql -u mavi_user -p --default-character-set=utf8mb4 mavi_shop

At the MySQL prompt enter the local development password, then run:

    SELECT COUNT(*) FROM products;
    source /tmp/catalogue-additions.sql
    SELECT COUNT(*) FROM products;
    exit;

Only run source if the initial count is 2 and the original seed is intact. Expect 30 afterwards. If the count is already 30, skip the import. For other counts, inspect the existing data before changing it. A volume reset is an alternative only after preserving required data.

PHP, HTML, CSS, JavaScript and image changes
are available immediately without rebuilding Docker.

## 12. Project Structure

- app/ - Website files
- app/includes/ - Shared PHP components
- app/assets/css/ - Stylesheets
- app/assets/js/ - JavaScript
- app/assets/images/ - Website and product images
- db/ - Database schema and seed data
- data/ - Product source references
- qa/ - Requirements and testing records
- report/ - Project report and evidence
- Dockerfile - PHP and Apache environment
- compose.yaml - Docker service configuration
- HANDOFF.md - Team development agreement
- README.md - Project roadmap
- SETUP.md - Local installation guide

## 13. Troubleshooting

Check container status:

    docker compose ps

Check database logs:

    docker compose logs db

Check web server logs:

    docker compose logs web

If port 8080 is occupied, stop the conflicting
application or change the host port in compose.yaml.

Keep XAMPP services stopped if they are not needed.
