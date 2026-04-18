# Goofy Cafe Web App

This project was developed as a coursework project for the **Developing Modern Web** module part of the **Diploma in Software Engineering**.

A PHP-based web application for managing cafe orders and product inventory. 

## Features

- **User Authentication**: Secure register and login functionality using PHP sessions and password hashing.
- **Dynamic Product Catalog**: Products dynamically fetched and displayed from a MySQL database.
- **Cart Management**: Add, update amounts, and remove products securely, tracked per user in the database.
- **Checkout Process**: Checkout simulation for order placements.
- **Secure Configuration**: Uses PDO with prepared statements to prevent SQL Injection.
- **Organized Structure**: MVC-inspired folder layout for ease of management and scalability (`/includes`, `/assets`, `/config`).

## Folder Structure

```
cafe/
|-- assets/               # Static assets (css, images)
|   |-- css/
|   |-- images/
|-- config/               # Configuration files
|   |-- database.php
|-- includes/             # Reusable PHP templates (header, footer)
|-- index.php             # Main entry redirection
|-- cart.php              # Shopping cart logic
|-- checkout.php          # Real checkout UI
|-- login.php             # User Authentication
|-- register.php          # User Registration
|-- logout.php            # Session termination
|-- shop.php              # Main shop products page
|-- thanks.php            # Order confirmation
|-- README.md             # Project documentation
|-- .gitignore            # Git exclusion definitions
```

## Setup & Installation

1. Clone the repository into your XAMPP `htdocs` directory (or your preferred local web server public directory).
2. Start up your Apache and MySQL servers.
3. Update the `config/database.php` credentials if your local database uses a different user/password format:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'shp');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
4. Access the project in your browser: `http://localhost/cafe`
5. The system will automatically create the `shp` database and required tables on the first run, as well as insert default products into the library!

## Security Enhancements

This project has been updated to meet professional production standards:
- Eradicated duplicate logic (e.g. redundant HTML and PHP files).
- Standardized the database logic. Upgraded from deprecated or mixed connections (e.g. `mysqli`) to robust `PDO` and Prepared Statements against SQL injection.
- Re-architected front-end headers and footers structurally into reusable template include files.
- Added strict parameter binding, sanitization logic, and secure password hashing with `PASSWORD_BCRYPT`.

## Built With
- Core: PHP, HTML, CSS
- Database: MySQL
- Server: Apache (via XAMPP)
