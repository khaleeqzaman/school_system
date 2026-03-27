-- ============================================================
-- SCHOOL MANAGEMENT SYSTEM - DATABASE SCHEMA
-- Version: 1.0
-- Phase: 1 (Core + Sessions + Classes + Subjects + Staff + Users)
-- ============================================================

CREATE DATABASE IF NOT EXISTS school_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_db;

-- ============================================================
-- 1. ROLES
-- ============================================================
CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO roles (name, slug, description) VALUES
('Administrator', 'admin', 'Full system access'),
('Accountant', 'accountant', 'Fee and payroll management'),
('Teacher', 'teacher', 'Attendance and class management'),
('Principal', 'principal', 'Read-only reports and overview');

-- ============================================================
-- 2. PERMISSIONS
-- ============================================================
CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    module VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO permissions (name, slug, module, description) VALUES
('View Sessions', 'sessions.view', 'sessions', 'Can view academic sessions'),
('Create Sessions', 'sessions.create', 'sessions', 'Can create academic sessions'),
('Edit Sessions', 'sessions.edit', 'sessions', 'Can edit academic sessions'),
('Delete Sessions', 'sessions.delete', 'sessions', 'Can delete academic sessions'),
('View Classes', 'classes.view', 'classes', 'Can view classes'),
('Create Classes', 'classes.create', 'classes', 'Can create classes'),
('Edit Classes', 'classes.edit', 'classes', 'Can edit classes'),
('Delete Classes', 'classes.delete', 'classes', 'Can delete classes'),
('View Subjects', 'subjects.view', 'subjects', 'Can view subjects'),
('Create Subjects', 'subjects.create', 'subjects', 'Can create subjects'),
('Edit Subjects', 'subjects.edit', 'subjects', 'Can edit subjects'),
('Delete Subjects', 'subjects.delete', 'subjects', 'Can delete subjects'),
('View Students', 'students.view', 'students', 'Can view students'),
('Create Students', 'students.create', 'students', 'Can admit students'),
('Edit Students', 'students.edit', 'students', 'Can edit student records'),
('Delete Students', 'students.delete', 'students', 'Can delete students'),
('View Staff', 'staff.view', 'staff', 'Can view staff'),
('Create Staff', 'staff.create', 'staff', 'Can add staff'),
('Edit Staff', 'staff.edit', 'staff', 'Can edit staff'),
('Delete Staff', 'staff.delete', 'staff', 'Can delete staff'),
('View Fees', 'fees.view', 'fees', 'Can view fee records'),
('Collect Fees', 'fees.collect', 'fees', 'Can collect fee payments from students'),
('Manage Fees', 'fees.manage', 'fees', 'Can manage fee structure and payments'),
('View Payroll', 'payroll.view', 'payroll', 'Can view payroll'),
('Manage Payroll', 'payroll.manage', 'payroll', 'Can manage payroll'),
('View Attendance', 'attendance.view', 'attendance', 'Can view attendance'),
('Manage Attendance', 'attendance.manage', 'attendance', 'Can mark attendance'),
('View Reports', 'reports.view', 'reports', 'Can view reports'),
('View Users', 'users.view', 'users', 'Can view system users'),
('Manage Users', 'users.manage', 'users', 'Can manage system users'),
('Manage Settings', 'settings.manage', 'settings', 'Can manage system settings');

-- ============================================================
-- 3. ROLE PERMISSIONS
-- ============================================================
CREATE TABLE role_permissions (
    role_id INT UNSIGNED NOT NULL,
    permission_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 4. USERS
-- ============================================================
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- ============================================================
-- 5. ACTIVITY LOGS
-- ============================================================
CREATE TABLE activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED,
    action VARCHAR(100) NOT NULL,
    module VARCHAR(50),
    description TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 6. SETTINGS
-- ============================================================
CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key_name VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    label VARCHAR(150),
    group_name VARCHAR(50) DEFAULT 'general',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (key_name, value, label, group_name) VALUES
('school_name', 'My School', 'School Name', 'general'),
('school_address', '', 'School Address', 'general'),
('school_phone', '', 'School Phone', 'general'),
('school_email', '', 'School Email', 'general'),
('school_logo', '', 'School Logo', 'general'),
('currency_symbol', 'Rs.', 'Currency Symbol', 'general'),
('current_session_id', '', 'Current Active Session', 'session'),
('receipt_prefix', 'RCP', 'Receipt Number Prefix', 'fees'),
('gr_prefix', '', 'GR Number Prefix', 'students'),
('gr_sequence', '0', 'GR Current Sequence', 'students');

-- ============================================================
-- 7. ACADEMIC SESSIONS
-- ============================================================
CREATE TABLE sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('active', 'inactive', 'closed') DEFAULT 'inactive',
    is_current TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- ============================================================
-- 8. CLASSES
-- ============================================================
CREATE TABLE classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    level TINYINT UNSIGNED NOT NULL,
    is_pre_gr TINYINT(1) DEFAULT 0 COMMENT '1 = Nursery/KG - no GR assigned',
    order_sequence TINYINT UNSIGNED DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

INSERT INTO classes (name, level, is_pre_gr, order_sequence) VALUES
('Nursery', 0, 1, 1),
('KG-1',    1, 1, 2),
('KG-2',    2, 1, 3),
('Class 1', 3, 0, 4),
('Class 2', 4, 0, 5),
('Class 3', 5, 0, 6),
('Class 4', 6, 0, 7),
('Class 5', 7, 0, 8),
('Class 6', 8, 0, 9),
('Class 7', 9, 0, 10),
('Class 8', 10, 0, 11);

-- ============================================================
-- 9. SECTIONS
-- ============================================================
CREATE TABLE sections (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_id INT UNSIGNED NOT NULL,
    name VARCHAR(10) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 10. SUBJECTS
-- ============================================================
CREATE TABLE subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20),
    class_id INT UNSIGNED NOT NULL,
    is_optional TINYINT(1) DEFAULT 0,
    order_sequence TINYINT UNSIGNED DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 11. STAFF / HR
-- ============================================================
CREATE TABLE staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    employee_code VARCHAR(30) UNIQUE,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100),
    cnic VARCHAR(20) UNIQUE,
    mobile VARCHAR(20),
    email VARCHAR(150),
    address TEXT,
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    religion VARCHAR(30),
    designation VARCHAR(100),
    department VARCHAR(100),
    qualification VARCHAR(200),
    joining_date DATE,
    leaving_date DATE NULL,
    employment_type ENUM('permanent', 'contract', 'part_time') DEFAULT 'permanent',
    basic_salary DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'terminated', 'resigned') DEFAULT 'active',
    photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 12. TEACHER-CLASS-SUBJECT ASSIGNMENT
-- ============================================================
CREATE TABLE teacher_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    section_id INT UNSIGNED NULL,
    subject_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    is_class_teacher TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_assignment (staff_id, class_id, subject_id, session_id),
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 13. PRE-STUDENTS (Nursery, KG-1, KG-2)
-- ============================================================
CREATE TABLE pre_students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    section_id INT UNSIGNED NULL,
    roll_no SMALLINT UNSIGNED,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    mother_name VARCHAR(100) NULL,
    place_of_birth VARCHAR(100),
    date_of_birth DATE,
    caste VARCHAR(50),
    religion VARCHAR(50),
    b_form_no VARCHAR(20),
    father_cnic VARCHAR(20),
    previous_school VARCHAR(150),
    admission_date DATE NOT NULL,
    status ENUM('active', 'promoted', 'left', 'tc_issued') DEFAULT 'active',
    photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 14. STUDENTS (Class 1 to Class 8)
-- ============================================================
CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gr_no VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    mother_name VARCHAR(100) NULL,
    place_of_birth VARCHAR(100),
    date_of_birth DATE,
    caste VARCHAR(50),
    religion VARCHAR(50),
    b_form_no VARCHAR(20),
    father_cnic VARCHAR(20),
    previous_school VARCHAR(150),
    previous_gr_no VARCHAR(20),
    reason_of_leaving VARCHAR(255),
    admission_date DATE NOT NULL,
    status ENUM('active', 'promoted', 'left', 'tc_issued', 'passed_out') DEFAULT 'active',
    photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

-- ============================================================
-- 15. STUDENT CLASS HISTORY
-- ============================================================
CREATE TABLE student_class_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    section_id INT UNSIGNED NULL,
    roll_no SMALLINT UNSIGNED,
    status ENUM('active', 'promoted', 'left', 'repeated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student_session (student_id, session_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 16. GENERAL REGISTER
-- ============================================================
CREATE TABLE general_register (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    gr_no VARCHAR(20) NOT NULL UNIQUE,
    student_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    admission_date DATE NOT NULL,
    leaving_date DATE NULL,
    leaving_reason VARCHAR(255),
    tc_issued TINYINT(1) DEFAULT 0,
    tc_date DATE NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (session_id) REFERENCES sessions(id)
) ENGINE=InnoDB;

-- ============================================================
-- 17. STUDENT ATTENDANCE
-- ============================================================
CREATE TABLE student_attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'leave', 'late') DEFAULT 'present',
    marked_by INT UNSIGNED,
    note VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_attendance (student_id, date),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 18. STAFF ATTENDANCE
-- ============================================================
CREATE TABLE staff_attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id INT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'leave', 'late', 'half_day') DEFAULT 'present',
    check_in_time TIME NULL,
    marked_by INT UNSIGNED,
    note VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_staff_attendance (staff_id, date),
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 19. FEE TYPES
-- ============================================================
CREATE TABLE fee_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_monthly TINYINT(1) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
) ENGINE=InnoDB;

INSERT INTO fee_types (name, is_monthly, description) VALUES
('Admission Fee', 0, 'One-time fee at time of admission'),
('Monthly Fee', 1, 'Regular monthly tuition fee'),
('Mid-Term Examination Fee', 0, 'Fee charged for mid-term exams'),
('Annual Examination Fee', 0, 'Fee charged for annual exams'),
('Stationary Fee', 0, 'Annual stationary charges'),
('Sports Fee', 0, 'Annual sports charges');

-- ============================================================
-- 20. FEE CATEGORIES
-- ============================================================
CREATE TABLE fee_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    discount_type ENUM('none', 'percentage', 'fixed') DEFAULT 'none',
    discount_value DECIMAL(10,2) DEFAULT 0,
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO fee_categories (name, discount_type, discount_value, description) VALUES
('Full Fee', 'none', 0, 'Full fee - no discount'),
('Half Fee', 'percentage', 50, '50% discount on fee'),
('Free', 'percentage', 100, '100% fee waiver'),
('Custom', 'fixed', 0, 'Custom fixed amount');

-- ============================================================
-- 21. FEE STRUCTURE
-- ============================================================
CREATE TABLE fee_structure (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    fee_type_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_structure (session_id, class_id, fee_type_id),
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    FOREIGN KEY (fee_type_id) REFERENCES fee_types(id)
) ENGINE=InnoDB;

-- ============================================================
-- 22. STUDENT FEE CATEGORY
-- ============================================================
CREATE TABLE student_fee_category (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    fee_category_id INT UNSIGNED NOT NULL,
    custom_amount DECIMAL(10,2) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student_fee_cat (student_id, session_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id)
) ENGINE=InnoDB;

-- ============================================================
-- 23. FEE LEDGER
-- ============================================================
CREATE TABLE fee_ledger (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    fee_type_id INT UNSIGNED NOT NULL,
    month TINYINT UNSIGNED NULL,
    year YEAR NOT NULL,
    amount_due DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    net_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_ledger (student_id, session_id, fee_type_id, month, year),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (fee_type_id) REFERENCES fee_types(id)
) ENGINE=InnoDB;

-- ============================================================
-- 24. RECEIPTS
-- ============================================================
CREATE TABLE receipts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_no VARCHAR(30) NOT NULL UNIQUE,
    student_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'cheque') DEFAULT 'cash',
    bank_reference VARCHAR(100),
    received_by INT UNSIGNED,
    notes VARCHAR(255),
    is_cancelled TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- 25. RECEIPT ITEMS
-- ============================================================
CREATE TABLE receipt_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    receipt_id INT UNSIGNED NOT NULL,
    fee_ledger_id INT UNSIGNED NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (receipt_id) REFERENCES receipts(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_ledger_id) REFERENCES fee_ledger(id)
) ENGINE=InnoDB;

-- ============================================================
-- 26. SALARY COMPONENTS
-- ============================================================
CREATE TABLE salary_components (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id INT UNSIGNED NOT NULL,
    component_type ENUM('allowance', 'deduction') NOT NULL,
    name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    is_recurring TINYINT(1) DEFAULT 1,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 27. SALARY LEDGER
-- ============================================================
CREATE TABLE salary_ledger (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id INT UNSIGNED NOT NULL,
    session_id INT UNSIGNED NOT NULL,
    month TINYINT UNSIGNED NOT NULL,
    year YEAR NOT NULL,
    basic_salary DECIMAL(10,2) NOT NULL,
    total_allowances DECIMAL(10,2) DEFAULT 0,
    total_deductions DECIMAL(10,2) DEFAULT 0,
    gross_salary DECIMAL(10,2) NOT NULL,
    net_salary DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    payment_date DATE NULL,
    paid_by INT UNSIGNED,
    status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_salary (staff_id, month, year),
    FOREIGN KEY (staff_id) REFERENCES staff(id),
    FOREIGN KEY (session_id) REFERENCES sessions(id),
    FOREIGN KEY (paid_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- DEFAULT ADMIN USER  (password: admin123)
-- Run this AFTER schema import
-- ============================================================
INSERT INTO users (role_id, name, username, email, password, status) VALUES
(1, 'System Administrator', 'admin', 'admin@school.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

-- Grant all permissions to admin role
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- ============================================================
-- PASSWORD RESET TOKENS (Phase 10+)
-- ============================================================
-- ============================================================
-- 28. PASSWORD RESET TOKENS
-- ============================================================
CREATE TABLE IF NOT EXISTS password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


