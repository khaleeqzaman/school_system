-- ============================================================
-- Phase 13 Migration — Add mother_name to students tables
-- Run this in phpMyAdmin on your school_db
-- ============================================================

-- Add mother_name to students table (after father_name)
ALTER TABLE students
    ADD COLUMN mother_name VARCHAR(100) NULL
    AFTER father_name;

-- Add mother_name to pre_students table (after father_name)
ALTER TABLE pre_students
    ADD COLUMN mother_name VARCHAR(100) NULL
    AFTER father_name;

-- Verify
DESCRIBE students;
DESCRIBE pre_students;
