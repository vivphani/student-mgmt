# Student Management System

A web technology prototype built for academic demonstration. Covers five core areas: **HTML5**, **CSS**, **JavaScript**, **PHP**, and **Authentication** — using a student management system as the domain.

Built with plain PHP + MySQL (XAMPP), vanilla JS, and no frontend frameworks.

---

## Features

| Area | What is demonstrated |
|---|---|
| HTML5 | Semantic structure, tables (`thead/tbody/tfoot/scope`), forms (`fieldset/legend/input types`), `figure/figcaption` |
| CSS | CSS variables, sticky nav, float layout, media queries, `backdrop-filter`, `scroll-behavior` |
| JavaScript | DOM manipulation, live table search, client-side form validation, scroll events |
| PHP | `$_POST`, `$_GET`, `$_SERVER`, `$_FILES`, file I/O, mysqli prepared statements, sessions |
| Authentication | Single-factor login, bcrypt password hashing, session management, login attempt logging |

---

## Pages

| File | Purpose |
|---|---|
| `index.html` | Public landing page — HTML5 showcase, JSSSTU course catalogue, enquiry form |
| `login.php` | Admin login (session-based auth) |
| `dashboard.php` | Summary stats, recently added students |
| `students.php` | Full student table with live JS search |
| `add_student.php` | Add student with photo upload (`$_FILES`) |
| `edit_student.php` | Edit student record (pre-filled via `$_GET`) |
| `delete_student.php` | POST-only delete handler |
| `view_student.php` | Student profile with floated photo |

---

## Setup

### Requirements
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 8.x)

### Steps

**1. Place project in htdocs**
```
C:\xampp\htdocs\student-mgmt\
```

**2. Start XAMPP**  
Open XAMPP Control Panel → Start **Apache** and **MySQL**.

**3. Create the database**  
Open `http://localhost/phpmyadmin` → SQL tab → paste and run `setup.sql`.

**4. Seed the admin account**  
Visit `http://localhost/student-mgmt/seed.php` once.  
Output: `Admin created. Username: admin | Password: admin123`  
Delete `seed.php` afterwards.

**5. Open the app**

| URL | Page |
|---|---|
| `http://localhost/student-mgmt/index.html` | Public landing page |
| `http://localhost/student-mgmt/login.php` | Admin login |

---

## Project Structure

```
student-mgmt/
├── config/
│   └── db.php             # mysqli connection
├── includes/
│   ├── auth.php           # Session helpers, login logger
│   ├── header.php         # Shared HTML header + nav
│   └── footer.php         # Shared footer
├── css/
│   └── style.css          # Blue/orange/white theme (Nunito font)
├── js/
│   └── main.js            # DOM events, table search, form validation
├── uploads/               # Student profile photos (writable)
├── logs/                  # Auth attempt log
├── index.html             # Public landing (pure HTML5)
├── login.php / logout.php
├── dashboard.php
├── students.php
├── add_student.php
├── edit_student.php
├── delete_student.php
├── view_student.php
├── app.php                # Entry redirect
└── setup.sql              # DB schema
```

---

## Default Credentials

| Username | Password |
|---|---|
| admin | admin123 |

> Change these before any public deployment.

---

## Notes

- Login attempts (success and failure) are logged to `logs/auth.log`.
- Photo uploads are stored in `uploads/` and served via Apache.
- All DB queries use mysqli prepared statements to prevent SQL injection.
- HTTPS is noted in code comments but not enforced locally — enable it in production via an SSL certificate on Apache.
- Course data on the landing page is based on JSS Science and Technology University (JSSSTU), Mysuru.
