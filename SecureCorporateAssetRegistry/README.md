# Secure Corporate Asset Registry

**Course:** CCS6344 - Database & Cloud Security
**Assignment:** 1 - Database Security Implementation

## 🛠️ Technology Stack & Rationale
We selected the traditional **LAMP Stack** (Linux, Apache, MySQL/MariaDB, PHP) for this project. This choice directly aligns with the assignment requirement to use a "traditional database system" and demonstrates how to secure standard industry technologies.

| Component | Technology | Why we chose it |
| :--- | :--- | :--- |
| **Backend** | **PHP 8.x** | Native support for SQL databases and **PDO (PHP Data Objects)** allowed us to implement robust SQL Injection protection mechanisms required for Task 5. |
| **Database** | **MariaDB** | An open-source, commercially supported fork of MySQL. It provides the strict **SQL compliance** and **Role-Based Access Control (RBAC)** needed to secure the data. |
| **Server** | **Apache** | The industry-standard web server for Linux environments. It allows for easy configuration of **`.htaccess`** and directory permissions. |
| **Frontend** | **Bootstrap 5** | Provides a responsive, professional user interface (UI) out-of-the-box, allowing us to focus on backend security rather than CSS styling. |

---

## Project Overview
The **Secure Corporate Asset Registry** is a PHP-based web application designed to demonstrate secure database interactions ("CRUD" operations) within a corporate environment. The system allows an organization to track high-value assets while enforcing strict security protocols to prevent unauthorized data manipulation.

This project was developed to address **Task 1** and **Task 2** of the assignment. It places a heavy emphasis on **Task 5 (Security Measures Implementation)**, mitigating common web vulnerabilities such as SQL Injection (SQLi), Cross-Site Scripting (XSS), and Cross-Site Request Forgery (CSRF).

---

## Security Features Implemented
This application implements a "Defense in Depth" strategy to protect data integrity and confidentiality:

### 1. Role-Based Access Control (RBAC)
* **Admins:** Have full privileges, including the ability to **Delete** assets.
* **Employees:** Can View and Add assets but are explicitly **restricted** from deleting records. This prevents internal privilege escalation attacks.

### 2. SQL Injection Protection
* **Mechanism:** All database queries utilize **PDO (PHP Data Objects) Prepared Statements**.
* **Defense:** By separating SQL logic from user input, the application effectively neutralizes SQL injection attempts.

### 3. Session & Request Security
* **CSRF Protection:** Anti-CSRF tokens are cryptographically generated per session and validated on every `POST` request to prevent cross-site request forgery.
* **Session Hardening:** Session IDs are regenerated upon successful login to prevent Session Fixation and Hijacking.

### 4. Data Integrity & Encryption
* **Password Hashing:** User passwords are secured using `Bcrypt` (via PHP's `password_hash()` function). No plain-text passwords are stored in the database.
* **Input Sanitization:** All user-generated output is escaped using `htmlspecialchars()` to prevent Cross-Site Scripting (XSS).

### 5. Password Complexity Policy
* **Enforcement:** The registration system uses Regular Expressions (Regex) to enforce strong credentials.
* **Requirements:** Passwords must be at least 8 characters long and include:
    * One Uppercase Letter (A-Z)
    * One Lowercase Letter (a-z)
    * One Number (0-9)
    * One Special Character (!@#$)

---

## Installation Guide

### Option 1: Linux (Arch Linux / Production)
*Recommended for this assignment environment.*

**1. Install Dependencies**
```bash
sudo pacman -S apache mariadb php php-apache
