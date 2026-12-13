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

Initial product records:

- ID 1: Marcus Jeans
- ID 2: James Jeans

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

If the SQL initialization files have changed,
reset the local database after preserving any
required local data.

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
