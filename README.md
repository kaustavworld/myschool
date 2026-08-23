# 🏫 My School — Multi-Role School Management & LMS Platform

[![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.0%20%7C%208.1%20%7C%208.2-blue.svg)](https://www.php.net/)
[![Framework](https://img.shields.io/badge/Framework-CodeIgniter%203%20MVC-red.svg)](https://codeigniter.com/)
[![UI Theme](https://img.shields.io/badge/UI%20Theme-Rocker%20Bootstrap%205-purple.svg)](https://getbootstrap.com/)
[![Database](https://img.shields.io/badge/Database-MySQL-orange.svg)](https://www.mysql.com/)
[![Modules](https://img.shields.io/badge/Modules-26%20Complete-brightgreen.svg)](TASKS_PROGRESS_LOG.md)

**My School** is an enterprise-grade, multi-role School Management System and Learning Management System (LMS) engineered with PHP (CodeIgniter 3 MVC), MySQL, and the modern Bootstrap 5 Rocker Dashboard Theme.

---

## 🌟 Key Highlights & Feature Matrix

- **6 Dedicated Role Portals:** Super Admin, School Admin (Principal), Teacher, Student, Parent, and Accountant.
- **Interactive Role Switcher:** Instant 1-click portal switcher in the topbar and sidebar for demonstration and seamless workflow testing.
- **Academic & Student Management:** Multi-stage admission pipelines (`applied` $\rightarrow$ `enrolled`), auto-generated admission IDs (`ADM-2026-XXXX`), and 360° student profiles.
- **Teacher Workspace:** Academic subject-class mapping matrix, daily roll-call attendance registers, monthly calendar matrices, and personal weekly schedule.
- **Learning Management System (LMS):** Course units/chapters, multi-format notes & PDF slides upload, video lectures, homework manager, and teacher grading sheet with feedback.
- **Assessment & Examination Suite:** MCQ question banks with 4 choices, timed live online quiz engine with auto-evaluation, examination marks registers, and official printable Student Progress Report Cards.
- **Fee Management & Finance:** Class fee structures, automated student fee invoicing (`INV-2026-XXXX`), cash/online collections, official print-ready payment receipts (`REC-2026-XXXX`), and overdue dues defaulters tracker.
- **School Facilities:**
  - **Library Management:** Catalog, ISBN/author/rack indexing, book lending, returns & late fine calculator.
  - **Transport Fleet:** Vehicles directory, driver licenses, routes with morning pickup and evening drop timings, and student bus stop allocations.
  - **Hostels & Dormitories:** Boys/girls hostels, room types (Single/Double/Triple), and bed occupancy allocations.
  - **Non-Teaching Staff / HR:** Employee directory (`STF-2026-XXX`), departments, designations, and payroll.
  - **Leave Management:** Staff and student leave requests with Principal approval workflows.
- **Certificates & Reports:** Transfer Certificates (TC), Bonafide Certificates, Character Certificates, executive analytics dashboards, demographic reports, and in-app notification center.

---

## 🔑 Default Demo Login Credentials

All demo accounts come pre-configured with the default password: **`12345678`**

| Role / Portal | Demo Username / Email | Password | Direct Portal URL |
| :--- | :--- | :---: | :--- |
| **Super Admin** | `admin` / `admin@school.com` | `12345678` | [`/admin`](http://localhost/myschool/admin) |
| **School Admin (Principal)** | `principal` / `principal@school.com` | `12345678` | [`/admin/dashboard`](http://localhost/myschool/admin/dashboard) |
| **Teacher** | `amit.roy` / `amit.teacher@school.com` | `12345678` | [`/teacher/dashboard`](http://localhost/myschool/teacher/dashboard) |
| **Student** | `rahul.roy` / `rahul.student@school.com` | `12345678` | [`/student/dashboard`](http://localhost/myschool/student/dashboard) |
| **Parent** | `subhash.roy` / `subhash.parent@school.com` | `12345678` | [`/parent/dashboard`](http://localhost/myschool/parent/dashboard) |
| **Accountant** | `accountant` / `accountant@school.com` | `12345678` | [`/accountant/dashboard`](http://localhost/myschool/accountant/dashboard) |

> **Quick Switch:** You can also switch between any role with one click via the **"Switch Role Portal"** menu in the sidebar or topbar avatar dropdown!

---

## 🚀 Installation & Local Setup Guide

### 1. Prerequisites
- **Web Server:** Apache (via XAMPP, WAMP, LAMP, or MAMP)
- **PHP Version:** PHP 7.4 to PHP 8.2 (with `mysqli`, `curl`, `mbstring`, `openssl` extensions enabled)
- **Database:** MySQL 5.7+ or MariaDB 10.4+

### 2. Setup Steps
1. **Clone or Copy Codebase:**
   Place the project folder inside your web server document root:
   ```bash
   C:\xampp\htdocs\myschool
   ```
2. **Database Setup:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`) or MySQL CLI.
   - Create a database named `myschool`:
     ```sql
     CREATE DATABASE myschool CHARACTER SET utf8 COLLATE utf8_general_ci;
     ```
   - Import the schema or verify database configuration in `application/config/database.php`.
3. **Configure Base URL:**
   Verify `application/config/config.php`:
   ```php
   $config['base_url'] = 'http://localhost/myschool/';
   ```
4. **Access the Application:**
   Open your browser and navigate to:
   ```
   http://localhost/myschool/
   ```

---

## 🏗️ Project Architecture & Structure

```
myschool/
├── application/
│   ├── config/             # CodeIgniter configuration, database, and URI routes
│   │   ├── config.php
│   │   ├── database.php
│   │   └── routes.php
│   ├── controllers/        # Application Controllers (MVC)
│   │   ├── Academic.php
│   │   ├── Accountant.php
│   │   ├── Attendance.php
│   │   ├── Auth.php
│   │   ├── Certificates.php
│   │   ├── Dashboard.php
│   │   ├── Exams.php
│   │   ├── Fees.php
│   │   ├── Hostel.php
│   │   ├── Leaves.php
│   │   ├── Library.php
│   │   ├── Lms.php
│   │   ├── Notices.php
│   │   ├── Notifications.php
│   │   ├── Parent_portal.php
│   │   ├── Quizzes.php
│   │   ├── Reports.php
│   │   ├── Roles.php
│   │   ├── Schools.php
│   │   ├── Staff.php
│   │   ├── Student.php
│   │   ├── Students.php
│   │   ├── Teacher.php
│   │   ├── Teachers.php
│   │   ├── Timetables.php
│   │   └── Transport.php
│   ├── core/               # MY_Controller base controller with auth & role guards
│   ├── models/             # Database Models (Active Record ORM)
│   │   ├── Academic_model.php
│   │   ├── Attendance_model.php
│   │   ├── Certificate_model.php
│   │   ├── Exam_model.php
│   │   ├── Fee_model.php
│   │   ├── Hostel_model.php
│   │   ├── Leave_model.php
│   │   ├── Library_model.php
│   │   ├── Lms_model.php
│   │   ├── Notice_model.php
│   │   ├── Notification_model.php
│   │   ├── Quiz_model.php
│   │   ├── Report_model.php
│   │   ├── Role_model.php
│   │   ├── School_model.php
│   │   ├── Staff_model.php
│   │   ├── Student_model.php
│   │   ├── Teacher_model.php
│   │   ├── Timetable_model.php
│   │   ├── Transport_model.php
│   │   └── User_model.php
│   └── views/              # View Templates (Bootstrap 5 Rocker Theme)
│       ├── layouts/        # Header, Sidebar, Topbar, Footer & Main Layout
│       ├── admin/          # Administrator & Operations Views
│       ├── teacher/        # Teacher Workspace Views
│       ├── student/        # Student Portal Views
│       ├── parent/         # Parent Monitoring Views
│       └── accountant/     # Accountant Finance Views
├── assets/                 # CSS, JavaScript, Fonts, Vendor Plugins & Icons
├── DOCUMENTATION.md        # Comprehensive 360° Developer & Administrator Manual
└── TASKS_PROGRESS_LOG.md   # Master Roadmap Progress Tracker (26 Modules)
```

---

## 📖 Complete Documentation
For the complete technical specification, relational schema diagrams, and detailed workflow guides, please refer to:
👉 **[`DOCUMENTATION.md`](DOCUMENTATION.md)**

---

## 📄 License
This project is built for institutional school management and academic operations. All rights reserved.
