# Secure Corporate Asset Registry

A secure, database-driven web application for managing and tracking corporate assets. The project demonstrates practical database security using a defense-in-depth approach, role-based access control, secure authentication, and protection against common web attacks.

## Features

- User registration and login
- Secure password hashing with Bcrypt
- Role-Based Access Control for `admin` and `employee` users
- Create, view, and manage corporate assets
- Admin-only asset deletion
- PDO prepared statements to prevent SQL injection
- XSS protection using output encoding
- CSRF protection for state-changing requests
- Secure session handling
- Responsive interface built with Bootstrap 5
- STRIDE and DREAD threat modelling
- Alignment with Malaysia's PDPA 2010 principles

## Technology Stack

- **Operating System:** Linux
- **Web Server:** Apache 2.4
- **Database:** MariaDB 10.x / MySQL
- **Backend:** PHP 8.x
- **Frontend:** HTML, CSS, Bootstrap 5
- **Database Access:** PHP Data Objects (PDO)

## Database Structure

The application uses two main tables:

- `users` — stores usernames, password hashes, roles, and account creation timestamps.
- `assets` — stores asset names, serial numbers, values, assigned users, and creation timestamps.

## Security Controls

The project implements:

- Prepared SQL statements
- Bcrypt password hashing
- Role-based authorization
- CSRF tokens
- Input validation and output encoding
- Session ID regeneration after login
- Server-side permission checks

Security testing covered SQL injection, XSS, unauthorized access, and role-restricted operations.

## Installation

1. Clone the repository:

```bash
git clone <repository-url>
cd <repository-folder>
```

2. Install and start Apache, PHP, and MariaDB/MySQL.

3. Create the database and import the schema:

```bash
mysql -u root -p < database.sql
```

4. Update the application's database connection settings with your database name, username, password, and host.

5. Place the project folder inside your Apache web directory.

6. Open the application in your browser:

```text
http://localhost/<project-folder>/
```

## Main Files

- `register.php` — user registration
- `login.php` — authentication
- `index.php` — asset dashboard and asset creation
- `delete.php` — admin-only asset deletion
- `database.sql` — database schema

## User Roles

| Role | Permissions |
|---|---|
| Admin | View, add, update, and delete assets |
| Employee | View and add assets; deletion is restricted |

## Future Improvements

- Add account lockout and login rate limiting
- Implement a complete audit trail
- Add automated data-retention controls
- Improve monitoring and security event logging
- Add stronger deployment and server hardening
