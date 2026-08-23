# 📚 My School LMS — Complete Technical & Functional Documentation

> **Document Version:** 1.0.0  
> **Platform:** My School Multi-Role School Management System & Learning Management System (LMS)  
> **Backend Framework:** PHP 7.4 - 8.2 &bull; CodeIgniter 3 MVC  
> **Database:** MySQL 5.7+ / MariaDB 10.4+  
> **Frontend Architecture:** HTML5, CSS3, JavaScript (ES6), Bootstrap 5.x, Rocker Admin Dashboard Suite, ApexCharts, DataTables, PerfectScrollbar, MetisMenu  
> **Last Revision:** August 23, 2026

---

## 📑 Table of Contents

1. [System Architecture & Design Philosophy](#1-system-architecture--design-philosophy)
2. [User Roles & Security Access Control](#2-user-roles--security-access-control)
3. [Database Schema & Entity-Relationship Architecture](#3-database-schema--entity-relationship-architecture)
4. [Master Modules Technical Specification (All 26 Modules)](#4-master-modules-technical-specification)
   - [Module 1: User Roles & Multi-Portal Hub](#module-1-user-roles--multi-portal-hub)
   - [Module 2: Executive & Role Dashboards](#module-2-executive--role-dashboards)
   - [Module 5: Academic Hierarchy (Years, Classes, Sections, Subjects)](#module-5-academic-hierarchy)
   - [Module 3: Student Management & Admission Pipeline](#module-3-student-management--admission-pipeline)
   - [Module 4: Teacher Management & Academic Allocations](#module-4-teacher-management--academic-allocations)
   - [Module 6: Daily Attendance Roll-Call & Monthly Matrix](#module-6-daily-attendance-roll-call--monthly-matrix)
   - [Module 7: Timetable & Period Scheduler](#module-7-timetable--period-scheduler)
   - [Module 8: LMS & Multi-Format Study Materials](#module-8-lms--multi-format-study-materials)
   - [Module 9: Assignments, Homework & Teacher Grading Sheet](#module-9-assignments-homework--teacher-grading-sheet)
   - [Module 10: Online MCQ Quiz Engine & Live Timer](#module-10-online-mcq-quiz-engine--live-timer)
   - [Module 11 & 12: Examinations, Marksheets & Printable Report Cards](#module-11--12-examinations-marksheets--printable-report-cards)
   - [Module 13: Fee Structures, Invoicing, Collections & Printable Receipts](#module-13-fee-structures-invoicing-collections--printable-receipts)
   - [Module 14: Parent Portal & Child 360° Monitoring](#module-14-parent-portal--child-360-monitoring)
   - [Module 15: Targeted Notice Board & Communication Hub](#module-15-targeted-notice-board--communication-hub)
   - [Module 16: Library Catalog, Circulation & Overdue Fines](#module-16-library-catalog-circulation--overdue-fines)
   - [Module 17: Transport Fleet, Routes & Bus Stop Allocations](#module-17-transport-fleet-routes--bus-stop-allocations)
   - [Module 18: Hostels, Dormitory Rooms & Bed Resident Allocations](#module-18-hostels-dormitory-rooms--bed-resident-allocations)
   - [Module 19: Non-Teaching Staff & Human Resources (HR)](#module-19-non-teaching-staff--human-resources-hr)
   - [Module 20: Leave Applications & Principal Approval Workflow](#module-20-leave-applications--principal-approval-workflow)
   - [Module 21: Certificate Generation (TC, Bonafide, Character, Achievement)](#module-21-certificate-generation)
   - [Module 22: Executive Analytics & Reporting Suite](#module-22-executive-analytics--reporting-suite)
   - [Module 23: Notification Center & In-App Alerts](#module-23-notification-center--in-app-alerts)
   - [Module 24: Global Institutional Settings](#module-24-global-institutional-settings)
   - [Module 25 & 26: Multi-Tenant Schema & Relational Integrity](#module-25--26-multi-tenant-schema--relational-integrity)
5. [Printable Document Specifications (CSS Paged Media)](#5-printable-document-specifications)
6. [API & Routing Table Reference](#6-api--routing-table-reference)
7. [Installation, Deployment & Production Hardening](#7-installation-deployment--production-hardening)

---

## 1. System Architecture & Design Philosophy

The **My School LMS** platform is built on an enterprise Model-View-Controller (MVC) architectural pattern using the lightweight PHP CodeIgniter 3 engine. The core architectural goals are:

1. **Strict Separation of Concerns:** Controllers handle request validation and workflow coordination; Models encapsulate data access, transactions, and aggregate analytics; Views provide modern, responsive presentation templates using the Rocker Bootstrap 5 theme.
2. **Unified Base Controller (`MY_Controller`):** Centralizes session authentication, multi-tenant school context, dynamic view rendering inside unified wrappers (`application/views/layouts/main.php`), and role-based access control.
3. **Zero Redundant DOM Containers:** Views rendered through `$this->render($view, $data)` hook cleanly into the master template without duplicate `.page-wrapper` containers.
4. **Relational Database Integrity:** Normalized relational schema with foreign key cascading and atomic transactions (`trans_start()` / `trans_complete()`) for multi-step operations like fee payments, book issue/returns, and hostel bed allocations.

```
                                      CLIENT REQUEST (BROWSER / DEVICE)
                                                     │
                                                     ▼
                                        URI ROUTER (`routes.php`)
                                                     │
                                                     ▼
                                           AUTH & ROLE GUARD
                                    (`MY_Controller::require_role()`)
                                                     │
                                                     ▼
                                              CONTROLLER LAYER
                        (Academic, Attendance, Exams, Fees, Lms, Hostel, etc.)
                                         │                       ▲
                                         ▼                       │
                                    MODEL LAYER             DATA PAYLOAD
                              (Active Record / Queries)          │
                                         │                       │
                                         ▼                       │
                                   DATABASE LAYER ───────────────┘
                                   (`myschool` MySQL)
                                         │
                                         ▼
                                   VIEW COMPOSER
                           (`layouts/main.php` + Sub-View)
                                         │
                                         ▼
                                  HTML5 / CSS / JS
```

---

## 2. User Roles & Security Access Control

The platform features a granular 6-tier Role-Based Access Control (RBAC) mechanism.

| Role Slug | Role Name | Primary Responsibility | Home Route |
| :--- | :--- | :--- | :--- |
| `super_admin` | Super Administrator | Full platform control, multi-branch setup, global settings, users, and all academic modules. | `/dashboard` |
| `school_admin` | School Admin / Principal | Day-to-day campus management, student admissions, faculty allocations, exam grading approvals, leaves, and certificates. | `/dashboard` |
| `teacher` | Teaching Faculty | Taking attendance, managing student lists, uploading LMS study notes, assigning homework, grading submissions, creating quizzes, entering exam marks, and applying for leaves. | `/teacher/dashboard` |
| `student` | Enrolled Student | Viewing enrolled subjects, downloading notes, submitting homework, taking timed online quizzes, viewing report card grades, checking fee invoices, tracking borrowed books, and applying for leave. | `/student/dashboard` |
| `parent` | Parent / Guardian | 360° monitoring of child performance, tracking daily attendance rates, homework status, exam results, pending fee dues, and applying for leave on behalf of child. | `/parent/dashboard` |
| `accountant` | Accounts Officer | Real-time financial dashboard, fee structures, generating invoices, collecting payments (Cash/Online/Cheque), printing receipts, and managing defaulters. | `/accountant/dashboard` |

### Role Switching Feature
For rapid development, testing, and executive demonstrations, the topbar and sidebar provide an interactive **Portal Switcher** (`/switch-portal/(:role)`). This securely re-binds the session context to pre-seeded role personas without requiring repeated manual logins.

---

## 3. Database Schema & Entity-Relationship Architecture

The database `myschool` consists of **26 relational tables**:

```
                       ┌────────────────────────────────────────────────────────┐
                       │                     CORE ENTITIES                      │
                       │   schools ── academic_years ── classes ── sections     │
                       └───────────────────┬────────────────────────────────────┘
                                           │
       ┌───────────────────────────────────┼───────────────────────────────────┐
       ▼                                   ▼                                   ▼
┌───────────────┐                  ┌───────────────┐                   ┌───────────────┐
│   STUDENTS    │                  │   TEACHERS    │                   │   ACADEMICS   │
├───────────────┤                  ├───────────────┤                   ├───────────────┤
│ students      │                  │ teachers      │                   │ subjects      │
│ parents       │                  │ teacher_      │                   │ timetables    │
│ admissions    │                  │   subjects    │                   │ attendance    │
└───────┬───────┘                  └───────┬───────┘                   └───────┬───────┘
        │                                  │                                   │
        ├──────────────────────────────────┼───────────────────────────────────┤
        ▼                                  ▼                                   ▼
┌───────────────┐                  ┌───────────────┐                   ┌───────────────┐
│  LMS & EXAMS  │                  │ FEES & FIN.   │                   │  FACILITIES   │
├───────────────┤                  ├───────────────┤                   ├───────────────┤
│ chapters      │                  │ fee_types     │                   │ books         │
│ study_mat.    │                  │ fee_struct.   │                   │ book_issues   │
│ assignments   │                  │ fee_invoices  │                   │ vehicles      │
│ submissions   │                  │ fee_payments  │                   │ routes        │
│ quizzes       │                  └───────────────┘                   │ hostels       │
│ questions     │                                                      │ rooms         │
│ exams         │                                                      │ staff         │
│ exam_marks    │                                                      │ leaves        │
└───────────────┘                                                      └───────────────┘
```

---

## 4. Master Modules Technical Specification

### Module 1: User Roles & Multi-Portal Hub
- **Controllers:** [`Auth.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Auth.php), [`Dashboard.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Dashboard.php)
- **Features:** Password hashing using PHP `password_hash()`, role-based redirection, dynamic navigation rendering according to role slug.

### Module 2: Executive & Role Dashboards
- **Controllers:** [`Dashboard.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Dashboard.php), [`Teacher.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Teacher.php), [`Student.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Student.php), [`Parent_portal.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Parent_portal.php), [`Accountant.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Accountant.php)
- **Features:** Real-time KPI summary widgets, attendance progress rings, recent notice alerts, and quick action buttons.

### Module 3: Student Management & Admission Pipeline
- **Controllers:** [`Students.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Students.php) &bull; **Model:** [`Student_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Student_model.php)
- **Features:**
  - Auto-generated admission numbers (`ADM-2026-XXXX`).
  - Admission pipeline (`applied` $\rightarrow$ `under_review` $\rightarrow$ `approved` $\rightarrow$ `enrolled`).
  - 360° tabbed student profile covering Personal, Academic, Parents/Guardian, Enrolled Subjects, and Emergency Medical records.
  - Automatic student login account provisioning upon enrollment.

### Module 4: Teacher Management & Academic Allocations
- **Controllers:** [`Teachers.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Teachers.php) &bull; **Model:** [`Teacher_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Teacher_model.php)
- **Features:**
  - Auto-generated employee codes (`TCH-2026-XXX`).
  - Academic subject allocation matrix mapping `Teacher → Class → Section → Subject → Academic Year`.
  - Profile tabs for bio, contact details, qualifications, salary, and assigned classes.

### Module 5: Academic Hierarchy
- **Controllers:** [`Academic.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Academic.php) &bull; **Model:** [`Academic_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Academic_model.php)
- **Features:** Academic year sessions, Class levels (Class 1 to 12), Sections (A, B, C) with capacity tracking, and Subject curriculum codes (Theory, Practical).

### Module 6: Daily Attendance Roll-Call & Monthly Matrix
- **Controllers:** [`Attendance.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Attendance.php) &bull; **Model:** [`Attendance_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Attendance_model.php)
- **Features:**
  - Fast roll-call interface with one-click "Mark All Present" & "Mark All Absent".
  - Status options: `Present`, `Absent`, `Late`, `Leave`.
  - Monthly attendance calendar matrix (Days 1 to 31) with real-time percentage computations.
  - Student & Parent individual attendance breakdown with exam eligibility warnings (<75%).

### Module 7: Timetable & Period Scheduler
- **Controllers:** [`Timetables.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Timetables.php) &bull; **Model:** [`Timetable_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Timetable_model.php)
- **Features:** Weekly period routine grid builder (Monday through Saturday), period slot modal (Subject, Faculty, Time Slot, Room Number), and personalized "My Schedule" views for Teachers and Students.

### Module 8: LMS & Multi-Format Study Materials
- **Controllers:** [`Lms.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Lms.php) &bull; **Model:** [`Lms_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Lms_model.php)
- **Features:** Unit/Chapter hierarchy, multi-format file uploads (PDF notes, slides, Word documents), video lecture embeds (YouTube / Vimeo / Direct), and filtered student study material reader.

### Module 9: Assignments, Homework & Teacher Grading Sheet
- **Controllers:** [`Lms.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Lms.php) &bull; **Model:** [`Lms_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Lms_model.php)
- **Features:** Homework publisher with due dates and attachments, student submission portal with file attachments, and teacher evaluation sheet with marks entry and feedback remarks.

### Module 10: Online MCQ Quiz Engine & Live Timer
- **Controllers:** [`Quizzes.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Quizzes.php) &bull; **Model:** [`Quiz_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Quiz_model.php)
- **Features:** MCQ question banks with 4 choices and explanations, interactive student quiz engine with a JavaScript real-time countdown timer, automatic submission upon timer expiry, instant auto-grading, and attempt history logs.

### Module 11 & 12: Examinations, Marksheets & Printable Report Cards
- **Controllers:** [`Exams.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Exams.php) &bull; **Model:** [`Exam_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Exam_model.php)
- **Features:**
  - Exam scheduling across academic sessions.
  - Marksheet entry register with live student lists.
  - Automatic aggregate totals, percentages, letter grade calculation (`A+`, `A`, `B+`, `B`, `C`, `D`, `F`), and pass/fail determination.
  - Official print-ready Student Progress Report Cards with institutional crest, student demographics, subject marks table, grading scale key, and signature blocks.

### Module 13: Fee Structures, Invoicing, Collections & Printable Receipts
- **Controllers:** [`Fees.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Fees.php), [`Accountant.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Accountant.php) &bull; **Model:** [`Fee_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Fee_model.php)
- **Features:**
  - Standard class fee structures (Tuition, Admission, Exam, STEM Lab, Library).
  - Student fee invoicing engine (`INV-2026-XXXX`) with discounts and late fines.
  - Fast payment collection desk (Cash, Online, Card, Cheque, Bank Transfer).
  - Official print-ready Fee Payment Receipt (`REC-2026-XXXX`) with balance breakdown and seal.
  - Defaulters list and overdue dues tracker.

### Module 14: Parent Portal & Child 360° Monitoring
- **Controllers:** [`Parent_portal.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Parent_portal.php)
- **Features:** Multi-child switcher, attendance percentage, average marks, fee dues, homework status, report cards, and leave applications on behalf of children.

### Module 15: Targeted Notice Board & Communication Hub
- **Controllers:** [`Notices.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Notices.php) &bull; **Model:** [`Notice_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Notice_model.php)
- **Features:** Publish announcements with audience targeting (`everyone`, `teachers`, `students`, `parents`) and priority pinned notices.

### Module 16: Library Catalog, Circulation & Overdue Fines
- **Controllers:** [`Library.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Library.php) &bull; **Model:** [`Library_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Library_model.php)
- **Features:** Books catalog with ISBN, author, category, and shelf rack locations (`Rack A-12`), book loan issue registry, and return check-in with automatic overdue fine calculation.

### Module 17: Transport Fleet, Routes & Bus Stop Allocations
- **Controllers:** [`Transport.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Transport.php) &bull; **Model:** [`Transport_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Transport_model.php)
- **Features:** Vehicle fleet directory with driver credentials, routes with morning pickup/evening drop timings and monthly fares, and student bus stop allocations.

### Module 18: Hostels, Dormitory Rooms & Bed Resident Allocations
- **Controllers:** [`Hostel.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Hostel.php) &bull; **Model:** [`Hostel_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Hostel_model.php)
- **Features:** Hostels directory (Boys/Girls/Co-ed), room & bed capacity tracker (Single/Double/Triple sharing), and student resident allocations with 1-click room vacate.

### Module 19: Non-Teaching Staff & Human Resources (HR)
- **Controllers:** [`Staff.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Staff.php) &bull; **Model:** [`Staff_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Staff_model.php)
- **Features:** Non-teaching employee directory (`STF-2026-XXX`), functional departments (Accounts, Library, IT Labs, Security, Transport), staff designations, and salary records.

### Module 20: Leave Applications & Principal Approval Workflow
- **Controllers:** [`Leaves.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Leaves.php) &bull; **Model:** [`Leave_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Leave_model.php)
- **Features:** Leave types (Casual, Sick, Emergency, Annual), employee & student application forms, and Principal review/approval workflow with remarks.

### Module 21: Certificate Generation (TC, Bonafide, Character, Achievement)
- **Controllers:** [`Certificates.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Certificates.php) &bull; **Model:** [`Certificate_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Certificate_model.php)
- **Features:** Auto-generated Certificate Numbers (`CERT-2026-XXXX`), certificate repository, and print-ready double-bordered parchment templates with school crest watermark and signature blocks.

### Module 22: Executive Analytics & Reporting Suite
- **Controllers:** [`Reports.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Reports.php) &bull; **Model:** [`Report_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Report_model.php)
- **Features:** Demographic gender ratios (Boys vs Girls), class enrollment capacities, academic grade distribution (A+, A, B, C), and financial revenue realization metrics.

### Module 23: Notification Center & In-App Alerts
- **Controllers:** [`Notifications.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Notifications.php) &bull; **Model:** [`Notification_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Notification_model.php)
- **Features:** In-app notification feed, unread badge counters, 1-click "Mark All as Read", and administrator broadcast modal.

### Module 24: Global Institutional Settings
- **Controllers:** [`Settings.php`](file:///C:/xampp/htdocs/myschool/application/controllers/Settings.php) &bull; **Model:** [`Setting_model.php`](file:///C:/xampp/htdocs/myschool/application/models/Setting_model.php)
- **Features:** Institutional branding, campus address, contact details, active academic session toggles, and system permissions.

### Module 25 & 26: Multi-Tenant Schema & Relational Integrity
- **Database Schema:** Robust multi-tenant schema with `school_id` isolation, unified foreign key relationships, and automated database seeder scripts.

---

## 5. Printable Document Specifications

The platform includes three high-fidelity, print-ready document templates designed using CSS Paged Media `@media print`:

1. **Student Academic Progress Report Card** ([`/exams/report_card/(:exam)/(:student)`](file:///C:/xampp/htdocs/myschool/application/views/admin/exams/report_card.php))
   - Header with school crest, CBSE affiliation details, student demographics table, subject marksheet table with letter grades, attendance statistics, grading key, and signature blocks.
2. **Official Fee Payment Receipt** ([`/fees/receipt/(:payment_id)`](file:///C:/xampp/htdocs/myschool/application/views/admin/fees/receipt.php))
   - Serialized receipt number (`REC-2026-XXXX`), student demographics, fee breakdown, payment mode, remaining balance, authorized receiver name, and institution seal.
3. **Official Student Certificate / TC** ([`/certificates/view_certificate/(:cert_id)`](file:///C:/xampp/htdocs/myschool/application/views/admin/certificates/print.php))
   - Double-bordered parchment certificate, background watermark, formal certification text, date of birth, Principal signature, and verification stamp.

```css
@media print {
  body * {
    visibility: hidden;
  }
  #reportCardPrintArea, #receiptPrintArea, #certificatePrintArea,
  #reportCardPrintArea *, #receiptPrintArea *, #certificatePrintArea * {
    visibility: visible;
  }
  #reportCardPrintArea, #receiptPrintArea, #certificatePrintArea {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    border: none !important;
    box-shadow: none !important;
  }
  .d-print-none {
    display: none !important;
  }
}
```

---

## 6. API & Routing Table Reference

| HTTP Method | URI Pattern | Controller Method | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `Dashboard::index` | Default entry point (routes by role) |
| `GET` | `/switch-portal/(:role)` | `Auth::switch_role` | Instant demo role switcher |
| `GET` | `/students` | `Students::index` | Student directory & filters |
| `POST` | `/students/store` | `Students::store` | Save new student admission |
| `GET` | `/students/profile/(:id)` | `Students::profile` | 360° Student profile view |
| `GET` | `/teachers` | `Teachers::index` | Teacher directory |
| `GET` | `/attendance` | `Attendance::index` | Daily attendance roll-call |
| `POST` | `/attendance/save` | `Attendance::save` | Record class attendance |
| `GET` | `/timetables` | `Timetables::index` | Weekly timetable routine |
| `GET` | `/lms/materials` | `Lms::materials` | LMS study notes & video lectures |
| `GET` | `/lms/assignments` | `Lms::assignments` | Homework & assignment manager |
| `GET` | `/quizzes` | `Quizzes::index` | Online quiz manager |
| `GET` | `/student/take_quiz/(:id)`| `Student::take_quiz` | Interactive timed online quiz |
| `GET` | `/exams/marks` | `Exams::marks` | Examination marks register |
| `GET` | `/exams/report_card/(:e)/(:s)` | `Exams::report_card` | Printable Student Report Card |
| `GET` | `/fees` | `Fees::index` | Fee invoicing & collections |
| `POST` | `/fees/collect` | `Fees::collect` | Record fee collection |
| `GET` | `/fees/receipt/(:id)` | `Fees::receipt` | Official Printable Fee Receipt |
| `GET` | `/library` | `Library::index` | Books catalog & inventory |
| `GET` | `/transport` | `Transport::index` | Fleet vehicles & drivers |
| `GET` | `/hostel` | `Hostel::index` | Hostels & dormitories hub |
| `GET` | `/staff` | `Staff::index` | Non-teaching HR directory |
| `GET` | `/leaves` | `Leaves::index` | Leave requests & approval desk |
| `GET` | `/certificates` | `Certificates::index` | Certificate archive & generator |
| `GET` | `/reports` | `Reports::index` | Executive analytics dashboard |
| `GET` | `/notifications` | `Notifications::index` | In-app notification center |

---

## 7. Installation, Deployment & Production Hardening

### Production Configuration Checklist
1. **Environment Mode:** Set `define('ENVIRONMENT', 'production');` in `index.php` to disable debug error outputs and stack traces.
2. **Encryption Key:** Generate a 32-character encryption key in `application/config/config.php`:
   ```php
   $config['encryption_key'] = 'your-secure-32-character-key-here';
   ```
3. **Session Cookie Security:** Enable secure HTTP cookies in `application/config/config.php`:
   ```php
   $config['cookie_httponly'] = TRUE;
   $config['cookie_secure']   = TRUE; // Set TRUE if running on HTTPS
   ```
4. **File Permissions:** Ensure write access is granted to upload directories:
   - `uploads/study_materials/`
   - `uploads/assignments/`
   - `application/cache/`
5. **Database Optimization:** Ensure database indexes are intact and run periodic table optimization:
   ```sql
   OPTIMIZE TABLE students, attendance, exam_marks, fee_invoices, fee_payments;
   ```

---

*Documentation compiled and verified for Greenwood International School Management & LMS Platform.*
