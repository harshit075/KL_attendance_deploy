# Kadel Labs Employee Attendance Management System

A production-ready, highly secure, and lightweight Employee Attendance Management System built with **PHP 8+**, **MySQL**, and **Bootstrap 5**.

## Features

- **Role-Based Access Control (RBAC):** Distinct dashboards for Admin and Employees.
- **Attendance Tracking:**
  - Real-time Clock In / Clock Out for employees.
  - Automatic status calculation (Present, Half Day, Absent) based on customizable office hours.
- **Correction Workflows:** Employees can request attendance corrections; Admins can approve/reject them.
- **Admin Management:**
  - Manage Departments and Employees (CRUD).
  - View organization-wide attendance records and edit them manually.
- **Reporting:** Generate attendance reports filtered by date range and export them to **CSV**.
- **Security First:**
  - Complete protection against **SQL Injection** (using PDO prepared statements).
  - Complete protection against **Cross-Site Scripting (XSS)** (custom escape functions).
  - Protection against **Cross-Site Request Forgery (CSRF)** (tokens on all POST forms).
  - Safe password hashing (`password_hash()`).
  - Strict routing via `.htaccess` to prevent direct directory access.

## Tech Stack

- **Backend:** Plain PHP 8.x (Custom MVC Architecture, NO heavy frameworks)
- **Database:** MySQL / MariaDB (via PDO)
- **Frontend:** HTML5, Vanilla JavaScript, CSS3
- **Styling:** Bootstrap 5 (CDN), Bootstrap Icons

---

## Installation Guide (For XAMPP / WAMP / LAMP)

### 1. Download and Extract
Clone or extract the project folder into your server's root directory:
- **XAMPP:** `C:\xampp\htdocs\attendance-system`
- **WAMP:** `C:\wamp64\www\attendance-system`
- **Linux:** `/var/www/html/attendance-system`

### 2. Database Setup
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `attendance_system`.
3. Import the `database/schema.sql` file into the newly created database.
   *(This automatically creates the required tables and the default Admin account).*

### 3. Environment Configuration
1. Rename the `.env.example` file in the root directory to `.env`.
2. Open `.env` in a text editor and update the database credentials if necessary:
   ```env
   DB_HOST=127.0.0.1
   DB_NAME=attendance_system
   DB_USER=root
   DB_PASS=
   ```
3. Update the `APP_URL` to match your local setup. Example:
   ```env
   APP_URL=http://localhost/attendance-system/public
   ```

### 4. Run the Application
You can run this application via your standard Apache server (XAMPP/WAMP) or using PHP's built-in development server.

**Option A (XAMPP / Apache):**
Open your browser and navigate to: `http://localhost/attendance-system/public`
*(Note: `.htaccess` is configured to route all traffic through `public/index.php`).*

**Option B (PHP Built-in Server):**
Open your terminal in the project root directory and run:
```bash
php -S localhost:8000 -t public
```
Then visit: `http://localhost:8000`

---

## Default Login Credentials

**Administrator Account:**
- **Email:** `admin@kadellabs.com`
- **Password:** `admin123`

*Important: Please make sure to update this password after logging in for the first time.*

---

## Folder Structure Summary
- `app/` - Contains Controllers, Models, Middleware, and core classes (Router).
- `config/` - Database connection and configuration files.
- `database/` - SQL schema.
- `public/` - The web root. Contains `index.php`, CSS, JS, and image assets.
- `routes/` - `web.php` for defining application routes.
- `storage/` - Logs or temporary generated files.
- `views/` - HTML templates divided by roles (admin, employee, auth).

Developed for **Kadel Labs**.
