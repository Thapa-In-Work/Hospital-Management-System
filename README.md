# 🏥 Hospital Management System (PHP & MySQL)

> A lightweight, responsive web application designed for managing medical staff, patient records, and administrator account settings.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

---

## 📌 Project Overview

This project provides a complete administration interface for managing hospital records. Built with native PHP and MySQL, it features a clean layout, authentication mechanisms, dynamic search, and full CRUD capabilities for doctor and patient databases.

---

## ✨ Key Features

### 🔑 Authentication & Security
- **User Authentication:** Secure login, user registration, and session destruction on logout.
- **Data Protection:** Built with Prepared Statements to prevent SQL injection vulnerabilities.
- **Account Controls:** Ability to update credentials (email/password) or delete accounts from the settings page.

### 📊 Admin Dashboard
- **System Counters:** Quick overview cards for total doctors and patients.
- **Activity Log:** Displays the latest user registrations and system updates.

### 👨‍⚕️ Doctor & Patient Management
- **Full CRUD:** Add, view, edit, and delete doctor and patient profiles.
- **Dynamic Search:** Instantly filter records by name, department, or medical parameters.

---

## 🛠️ Tech Stack & Prerequisites

| Layer | Technology |
| :--- | :--- |
| **Backend** | Native PHP 8.x |
| **Database** | MySQL |
| **Frontend** | HTML5, Custom CSS3 |
| **Environment** | XAMPP / WAMP / LAMP (Apache Server) |

---

## 📁 Directory Structure

```text
├── index.php                 # Entry point (Redirects to auth or dashboard)
├── config/
│   └── db.php                # MySQL database connection settings
├── includes/
│   ├── init.php              # Session initialization & authentication helpers
│   ├── header.php            # Shared layout header & navigation sidebar
│   └── footer.php            # Shared layout footer
├── assets/
│   └── css/
│       ├── admin.css         # Stylesheet for administration panel
│       └── auth.css          # Stylesheet for login & registration pages
├── auth/
│   ├── login.php             # User login page & handler
│   ├── signup.php            # User registration page & handler
│   └── logout.php            # Session destroy handler
├── admin/
│   ├── dashboard.php         # Admin metrics & recent activity
│   ├── doctors.php           # Doctor database CRUD & search interface
│   ├── patients.php          # Patient database CRUD & search interface
│   └── settings.php         # Account settings (Profile, Password, Deletion)
└── database/
    └── hospital_db.sql       # Database schema & seed data
