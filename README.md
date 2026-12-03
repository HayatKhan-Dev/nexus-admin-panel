# Nexus Admin Panel

A PHP and MySQL-powered administration panel designed to manage users and monitor application data through a clean, modern dashboard.

Nexus Admin is a learning project built using procedural PHP and MySQLi, with an emphasis on server-side development, database operations, authentication, and CRUD functionality.

## Overview

Nexus Admin provides an administrative interface with session-based authentication, a dashboard, and user management functionality.

The project is being developed incrementally, with additional management modules planned for future updates.

## Features

### Authentication
- Admin registration and login.
- Secure password hashing using PHP's `password_hash()`.
- Password verification using `password_verify()`.
- Session-based authentication.
- Protected administrative pages.
- Session ID regeneration after successful login.

### Dashboard
- Database-driven dashboard statistics.
- Total users overview.
- Product statistics and stock monitoring.
- Recent products overview.

### User Management
- Create new users.
- View registered users.
- Update existing user information.
- Delete users.
- Input validation.
- Duplicate email detection.
- Prepared statements for database queries.
- User account status management.
- Success and error notifications.

## Technologies Used

- **PHP** – Server-side development.
- **MySQL** – Relational database management.
- **MySQLi** – Database connectivity using procedural programming.
- **HTML5** – Page structure.
- **CSS3** – Styling and responsive layouts.
- **JavaScript** – Client-side interactions.
- **Font Awesome** – Interface icons.
- **Apache / XAMPP** – Local development environment.

## Project Structure

```text
admin-panel/
│
├── assets/
│   ├── css/
│   └── js/
│
├── config/
│   └── db.php
│
├── users/
│   ├── add.php
│   ├── edit.php
│   └── delete.php
│
├── products/
│
├── uploads/
│   ├── products/
│   └── users/
│
├── index.php
├── users.php
├── login.php
├── logout.php
└── setup_admin.php
```

## Installation

### Requirements

- PHP 8.0 or later.
- MySQL.
- Apache web server.
- XAMPP or another compatible local development environment.

### Setup Instructions

1. Clone or download this repository.
2. Place the project folder inside your web server's document root.
3. Start Apache and MySQL.
4. Create the project database in phpMyAdmin.
5. Import the database schema provided in the repository.
6. Configure your local database connection.
7. Open the project through your local server.

Example:

```text
http://localhost/admin-panel/
```

**Note:** Database credentials and local configuration files should be configured on your own machine and should not be committed to the repository.

## Current Development Status

| Module | Status |
|---|---|
| Admin Authentication | Completed |
| Dashboard | Implemented |
| User Management CRUD | Completed |
| Product Management | Planned |
| Additional Improvements | Ongoing |

## Learning Objectives

This project is part of my journey toward becoming a Software Engineer.

Through Nexus Admin, I'm working on improving my understanding of:

- PHP procedural programming.
- MySQL database operations.
- CRUD application development.
- Authentication and session management.
- Prepared statements and input validation.
- Backend application structure.
- Connecting frontend interfaces with backend functionality.

## Developer

**Hayat Khan**

GitHub: [HayatKhan-Dev](https://github.com/HayatKhan-Dev)

---

*Built with PHP, MySQL, and a passion for learning software development.*

**Nexus Admin — Development in Progress.**