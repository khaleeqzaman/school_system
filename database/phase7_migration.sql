-- Phase 7 Migration: Settings & Reports Permissions
-- Run this against your school_db database

INSERT IGNORE INTO permissions (name, slug, module, description) VALUES
('View Reports',    'reports.view',    'reports',  'Can view system reports'),
('Manage Settings', 'settings.manage', 'settings', 'Can edit school settings');

-- Grant to admin (role_id = 1)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions WHERE slug IN ('reports.view', 'settings.manage');

-- Grant reports.view to all staff roles (2 = staff, 3 = teacher if exists)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug = 'reports.view';
