-- Phase 6 Migration: Attendance Permissions
-- Run this against your school_db database

INSERT IGNORE INTO permissions (name, slug, module, description) VALUES
('View Attendance',   'attendance.view',   'attendance', 'Can view attendance records and reports'),
('Manage Attendance', 'attendance.manage', 'attendance', 'Can mark and edit attendance');

-- Grant both to admin (role_id = 1)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions WHERE slug IN ('attendance.view', 'attendance.manage');

-- Grant view to teacher role if it exists (role_id = 3)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug = 'attendance.view';
