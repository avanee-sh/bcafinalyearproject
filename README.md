# 🏗️ Chief Builders & Planners (CBP) — Construction Management System

A role-based PHP & MySQL web application for managing construction sites, workers, daily progress reports, and site media. Built with a clean amber-and-dark construction-themed UI, responsive across devices.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [User Roles](#user-roles)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Installation & Setup](#installation--setup)
- [Usage](#usage)
- [Tech Stack](#tech-stack)
- [Security Notes](#security-notes)
- [License](#license)

---

## 🎯 Overview

**Chief Builders & Planners (CBP)** is a lightweight construction management portal designed for small-to-medium building firms. It provides three distinct portals:

| Role | Access |
|------|--------|
| **Admin** | Full management — sites, workers, reports, images, task assignment |
| **Worker** | View assigned tasks, mark tasks complete |
| **Client** | View daily reports and site images by site name (no password) |

The app runs on a standard LAMP/XAMPP stack and uses MySQLi prepared statements for database access.

---

## ✨ Features

### 🔑 Admin Panel
- **Dashboard** — Overview stats: active sites, worker count, reports today
- **Site Management** — Add, edit, filter (Active/Halt/Completed), and view construction sites
- **Worker Management** — Register workers (name, phone, email, hashed password), view list, delete workers
- **Work Assignment** — Assign tasks to specific workers with site, due date, and status tracking (pending/completed)
- **Daily Reports** — Submit progress reports per site (date, work description, worker count) and view filtered history (today/yesterday/week/month)
- **Image Upload** — Upload site photos associated with a specific site

### 👷 Worker Portal
- Login with email + password
- View personal dashboard with pending/completed task counts
- See assigned tasks with site name and due date
- Mark tasks as completed

### 👤 Client Portal
- Login by **site name only** (no password required)
- View daily progress reports for the site
- View uploaded site images in a gallery grid

### 🎨 UI/UX
- Responsive design (mobile-friendly)
- Construction-themed color palette (amber, dark, cream)
- Google Fonts (Bebas Neue, Barlow, DM Sans, Inter, Oswald)
- Smooth animations and hover effects
- Role-based redirection after login

---

## 👥 User Roles & Default Credentials

| Role | Username | Password | Notes |
|------|----------|----------|-------|
| Admin | `admin` | `admin` | Seeded in `database.sql` |
| Worker | *(registered by admin)* | *(set by admin)* | Hashed with `password_hash` |
| Client | *(site name)* | *(none)* | Log in via site name only |

> ⚠️ Change the default admin password after first login.

---

## 📁 Project Structure

```
construction/
├── index.php              # Main login portal (role selection: Admin / Worker / Client)
├── login.php              # Legacy login handler
├── logout.php             # Root logout
├── config.php             # Database connection (localhost + InfinityFree production)
├── database.sql           # MySQL schema + seed data
├── README.md
│
├── admin/                 # Admin panel
│   ├── dashboard.php      # Admin dashboard with quick-action cards
│   ├── add_site.php       # Add / edit / filter construction sites
│   ├── add_worker.php     # Register new workers (password hashed)
│   ├── add_report.php     # Submit & view daily reports (filterable)
│   ├── upload_image.php   # Upload site photos
│   ├── view_workers.php   # View workers, assign tasks, delete workers
│   └── logout.php         # Admin logout
│
├── client/                # Client portal
│   └── dashboard.php      # View daily reports & site images
│
└── worker/                # Worker portal
    └── dashboard.php      # View & complete assigned tasks
```

---

## 🗄️ Database Schema

Import `database.sql` into MySQL/MariaDB. It creates the `construction` database with these tables:

| Table | Purpose |
|-------|---------|
| `admin` | Admin accounts (id, username, password) |
| `workers` | Worker accounts (id, name, phone, email, password, role) |
| `clients` | Client accounts (id, name, username, password) |
| `sites` | Construction sites (id, site_name, location, status: Active/Halt/Completed) |
| `daily_reports` | Daily progress reports (id, site_id, report_date, work_done, workers_count) |
| `site_images` | Uploaded site photos (id, site_id, image filename) |
| `work_assignments` | Tasks assigned to workers (id, worker_id, site_id, task, due_date, status) |

### Seed Data
- One admin: `admin` / `admin`

---

## 🚀 Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (or WAMP/LAMP) with Apache, MySQL, PHP
- PHP 7.4+ recommended
- MySQL/MariaDB

### Steps

1. **Clone or copy** this project into your web server root:
   ```bash
   # Example for XAMPP on Windows
   xcopy /E /I construction C:\xampp\htdocs\construction
   ```

2. **Create the database:**
   - Open **phpMyAdmin** (usually `http://localhost/phpmyadmin`)
   - Create a new database named `construction`
   - Import the `database.sql` file:
     ```sql
     -- Or via command line:
     mysql -u root -p construction < database.sql
     ```

3. **Configure the connection** (`config.php`):
   - For local XAMPP: host `localhost`, user `root`, password `` (empty), db `construction` (already configured by default)
   - For production (e.g., InfinityFree): update the `else` branch in `config.php` with your credentials

4. **Run the app:**
   - Start Apache and MySQL in XAMPP Control Panel
   - Open your browser to:
     ```
     http://localhost/construction/index.php
     ```

5. **Login:**
   - **Admin:** role = Admin, email = `admin`, password = `admin`
   - **Worker:** register a worker first via Admin panel, then log in
   - **Client:** role = Client, enter your site name (no password)

---

## 📖 Usage

### For Administrators
1. Log in at `http://localhost/construction/index.php` (select **Admin**)
2. From the dashboard, use quick-action cards to:
   - **Add Site** — create a new construction site (name, location, status)
   - **Add Worker** — register staff with name, phone, email, password
   - **Daily Report** — log daily progress per site
   - **View Workers** — see all staff, assign tasks, delete workers
   - **Upload Image** — attach photos to a site

### For Workers
1. Log in with your registered email and password
2. View your assigned tasks on the dashboard
3. Mark tasks as **Completed** when done

### For Clients
1. Log in by selecting **Client** and entering your **site name** (no password needed)
2. Browse daily progress reports and uploaded site images

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Language | PHP (MySQLi extension) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3 (custom, no framework) |
| Fonts | Google Fonts (Bebas Neue, Barlow, DM Sans, Inter, Oswald) |
| Web Server | Apache (XAMPP) |
| Session | PHP native sessions |

---

## ⚠️ Security Notes

This project is intended as a learning / starter template. Before deploying to production, please:

1. **Change the default admin credentials** (`admin` / `admin`)
2. **Use HTTPS** in production
3. **Review SQL injection protection** — some pages use prepared statements, others use direct variable interpolation
4. **Hash all passwords** consistently (workers use `password_hash`; admin/clients use plain text in the current schema)
5. **Add CSRF tokens** to forms
6. **Validate and sanitize** all file uploads in `upload_image.php` (currently unrestricted)
7. **Add proper access control middleware** to protect admin/client/worker routes
8. **Never commit `config.php` with real production credentials** to a public repository — use environment variables or a `.gitignore`

---

## 📄 License

This project is provided as-is for educational and starter purposes. Feel free to fork, modify, and use it for your own construction management needs.

---

**Chief Builders & Planners** — *Built on trust. Raised with precision.* 🏗️⛑️