# Hospital Management System (PHP)

A simple hospital management system for managing doctors and patients, built with PHP + MySQL.

## Project Structure

```
├── index.php                  # Entry point (redirects to login or dashboard)
├── config/
│   └── db.php                 # Database connection settings
├── includes/
│   ├── init.php               # Session start + auth helper functions
│   ├── header.php             # Shared admin layout (sidebar, nav, security check)
│   └── footer.php             # Shared admin footer
├── assets/
│   └── css/
│       ├── admin.css          # Styles for the admin panel
│       └── auth.css           # Styles for login / signup pages
├── auth/
│   ├── login.php              # User login
│   ├── signup.php             # User registration
│   └── logout.php             # Log out
├── admin/
│   ├── dashboard.php          # Overview (counts + latest registrations)
│   ├── doctors.php            # Doctor CRUD + search
│   ├── patients.php           # Patient CRUD + search
│   └── settings.php           # Account settings (email, password, delete)
├── database/
│   └── hospital_db.sql        # Database schema + default admin account
└── README.md
```

## Setup

1. Start **Apache** and **MySQL** in XAMPP.
2. Import `database/hospital_db.sql` in phpMyAdmin (this creates the `hospital_db` database, tables, and a default admin account).
3. Place this folder inside `C:\xampp\htdocs\`.
4. Open `http://localhost/Hospital-Management-System-4real-main/` in your browser.

## Default Login

| Email           | Password  |
|-----------------|-----------|
| admin@edoc.com  | admin123  |

You can also register a new account from the Sign Up page.

## Features

- Login / Signup / Logout
- Dashboard with doctor & patient counts and latest registrations
- Doctor management (add, edit, delete, search)
- Patient management (add, edit, delete, search)
- Account settings (update email, change password, delete account)
- Prepared statements for database safety
