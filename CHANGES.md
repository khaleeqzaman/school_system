# SCHOOL MANAGEMENT SYSTEM — CHANGES LOG
============================================================
Project: School Management System (PHP + MySQL + TailwindCSS)
Architecture: MVC, Modular
Started: Phase 1
============================================================

---

## ✅ PHASE 1 — COMPLETED
**Core Foundation + Auth + Sessions**

---

### 📁 FOLDER STRUCTURE CREATED

```
school_system/
├── .htaccess                         ✅ URL rewriting + security rules
├── index.php                         ✅ Front controller / router
├── core/
│   ├── config/
│   │   ├── app.php                   ✅ App constants (BASE_URL, paths, timezone)
│   │   └── database.php              ✅ DB credentials (DB_HOST, DB_NAME etc)
│   ├── helpers/
│   │   ├── Database.php              ✅ PDO singleton connection
│   │   ├── Model.php                 ✅ Base model (CRUD, paginate, soft delete)
│   │   ├── Controller.php            ✅ Base controller (view, redirect, json, CSRF)
│   │   └── functions.php             ✅ Global helpers (setting, formatDate, GR gen etc)
│   └── middleware/
│       └── Auth.php                  ✅ Auth checks, permissions, session, activity log
├── database/
│   └── schema.sql                    ✅ Full database schema (27 tables)
├── modules/
│   ├── auth/
│   │   ├── controllers/AuthController.php   ✅ Login / Logout
│   │   ├── models/UserModel.php             ✅ User queries, permissions
│   │   └── views/
│   │       ├── login.php                    ✅ Login page UI
│   │       └── 403.php                      ✅ Forbidden page
│   ├── dashboard/
│   │   ├── controllers/DashboardController.php  ✅ Stats, recent admissions
│   │   └── views/
│   │       ├── layout.php                       ✅ Main layout (sidebar + topbar)
│   │       └── index.php                        ✅ Dashboard cards + quick actions
│   └── sessions/
│       ├── controllers/SessionsController.php   ✅ Full CRUD + activate/close
│       ├── models/SessionModel.php              ✅ Session queries
│       └── views/
│           ├── index.php                        ✅ Sessions list table
│           └── form.php                         ✅ Add/Edit form
├── public/
│   ├── css/                          ✅ (empty - using Tailwind CDN)
│   ├── js/                           ✅ (empty - inline JS for now)
│   └── images/                       ✅ (empty)
└── storage/
    ├── logs/                         ✅ Activity log storage
    └── uploads/                      ✅ File uploads (photos, logo)
```

---

### 🗃️ DATABASE TABLES CREATED (27 tables)

| # | Table | Purpose |
|---|-------|---------|
| 1 | roles | User roles (Admin, Accountant, Teacher, Principal) |
| 2 | permissions | Module-level permissions |
| 3 | role_permissions | Role ↔ Permission mapping |
| 4 | users | System login users |
| 5 | activity_logs | Audit trail |
| 6 | settings | Key-value app settings |
| 7 | sessions | Academic years |
| 8 | classes | Nursery to Class 8 (pre-seeded) |
| 9 | sections | Class sections (A, B, C) |
| 10 | subjects | Subjects per class |
| 11 | staff | Staff/HR records |
| 12 | teacher_assignments | Teacher → class/subject/session |
| 13 | pre_students | Nursery/KG (no GR) |
| 14 | students | Class 1-8 (with GR number) |
| 15 | student_class_history | Class per student per session |
| 16 | general_register | GR book entries |
| 17 | student_attendance | Daily student attendance |
| 18 | staff_attendance | Daily staff attendance |
| 19 | fee_types | Fee types (Monthly, Admission etc) |
| 20 | fee_categories | Free/Half/Full/Custom |
| 21 | fee_structure | Fee amount per class per type |
| 22 | student_fee_category | Student's discount category |
| 23 | fee_ledger | Monthly fee record per student |
| 24 | receipts | Payment receipts |
| 25 | receipt_items | Items in each receipt |
| 26 | salary_components | Staff allowances/deductions |
| 27 | salary_ledger | Monthly salary record |

---

### 🔧 CORE FEATURES IMPLEMENTED

- [x] PDO Database connection (singleton)
- [x] Base Model with CRUD, soft delete, paginate
- [x] Base Controller with view, redirect, JSON, CSRF, input sanitize
- [x] URL Router (module/action/param pattern)
- [x] Auth class (login, logout, permissions, session, activity log)
- [x] CSRF protection on all forms
- [x] Global helper functions
- [x] Sidebar layout with collapsible state (localStorage)
- [x] Flash messages system
- [x] Activity logging
- [x] Soft deletes on all major tables
- [x] Login page with show/hide password
- [x] Sessions CRUD (Add, Edit, Activate, Delete)
- [x] Dashboard with stats cards and quick actions

---

### ⚙️ CONFIGURATION TO DO (by you, before testing)

1. Open `core/config/database.php`
   - Set `DB_USER` to your MySQL username
   - Set `DB_PASS` to your MySQL password

2. Open `core/config/app.php`
   - Set `BASE_URL` to `http://localhost/school_system`
   (or whatever your local server path is)

3. Import `database/schema.sql` into MySQL

4. Default admin login:
   - Username: `admin`
   - Password: `admin123`

---

### 🧪 TESTING CHECKLIST — PHASE 1

**Setup**
- [ ] Import schema.sql → verify 27 tables created
- [ ] Set DB credentials in database.php
- [ ] Set BASE_URL in app.php
- [ ] Place project in htdocs/www folder
- [ ] Enable mod_rewrite in Apache

**Auth**
- [ ] Go to http://localhost/school_system
- [ ] Should redirect to /auth/login
- [ ] Login with admin / admin123
- [ ] Should redirect to dashboard
- [ ] Wrong password shows error message
- [ ] Logout works and redirects to login

**Dashboard**
- [ ] Stats cards show (zeros are ok at start)
- [ ] Sidebar collapses/expands and remembers state
- [ ] Quick Actions show for admin

**Sessions**
- [ ] Go to Sessions menu item
- [ ] Add a session (e.g. 2025-2026, Jan 2025 - Dec 2025)
- [ ] Edit the session
- [ ] Activate the session → badge shows "Current"
- [ ] Try to delete the active session → should show error
- [ ] Delete inactive session

---

## 🔜 PHASE 2 — NEXT UP
**Classes, Sections, Subjects, Staff/HR**

### TODO — Phase 2
- [ ] Classes: Edit, toggle status (pre-seeded, mostly view/edit only)
- [ ] Sections: Add/Edit/Delete per class
- [ ] Subjects: Add/Edit/Delete per class
- [ ] Staff/HR: Full profile, photo upload, designation
- [ ] Teacher Assignment: Assign teachers to class/subject/session
- [ ] Users: Add/Edit/Delete system users with role assignment

---

## 🔜 PHASE 3 — AFTER PHASE 2
**Student Admissions + GR System**

### TODO — Phase 3
- [ ] Pre-student admission form (Nursery/KG-1/KG-2)
- [ ] Student admission form (Class 1-8 with auto GR)
- [ ] Auto roll number generation per class/session
- [ ] GR Register view and print
- [ ] Student list with filters
- [ ] Student profile view

---

## 🔜 PHASE 4 — FEE MANAGEMENT
- [ ] Fee structure setup per class/session
- [ ] Fee category assignment per student
- [ ] Monthly fee generation (batch)
- [ ] Fee collection / receipt generation
- [ ] Fee ledger per student (full year view)
- [ ] Receipt print view

---

## 🔜 PHASE 5 — PAYROLL
- [ ] Salary components per staff
- [ ] Monthly payroll generation
- [ ] Salary ledger per staff
- [ ] Salary slip print

---

## 🔜 PHASE 6 — ATTENDANCE
- [ ] Daily student attendance marking
- [ ] Daily staff attendance
- [ ] Attendance reports

---

## 🔜 PHASE 7 — REPORTS + SETTINGS
- [ ] Student list report
- [ ] GR register print
- [ ] Fee collection report
- [ ] Unpaid fee report
- [ ] Salary ledger report
- [ ] School settings page (name, logo, address)
- [ ] Session promotion system

---

## 📝 CODE CHANGES LOG

| Date | File | Change |
|------|------|--------|
| Phase 1 | database/schema.sql | Initial 27-table schema |
| Phase 1 | core/config/app.php | App constants and timezone |
| Phase 1 | core/config/database.php | DB credentials config |
| Phase 1 | core/helpers/Database.php | PDO singleton |
| Phase 1 | core/helpers/Model.php | Base model CRUD |
| Phase 1 | core/helpers/Controller.php | Base controller |
| Phase 1 | core/helpers/functions.php | Helper functions |
| Phase 1 | core/middleware/Auth.php | Auth + permissions |
| Phase 1 | index.php | Front controller router |
| Phase 1 | .htaccess | URL rewriting |
| Phase 1 | modules/auth/* | Login/logout + user model |
| Phase 1 | modules/dashboard/* | Dashboard + layout |
| Phase 1 | modules/sessions/* | Sessions CRUD |

---

## 🗒️ NOTES & DECISIONS

- GR numbers are sequential (0001, 0002...) with optional prefix set in settings
- Nursery/KG students stored in `pre_students` table (no GR assigned)
- All deletes are soft deletes (deleted_at timestamp) — nothing is permanently removed
- CSRF protection on every form using session tokens
- Password hashing uses PHP bcrypt (PASSWORD_BCRYPT)
- Sidebar state (collapsed/expanded) stored in browser localStorage
- TailwindCSS loaded from CDN for now (can switch to compiled in production)
- Timezone set to Asia/Karachi in app.php
