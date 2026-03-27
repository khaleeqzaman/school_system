-- ============================================================
-- Phase 4 Migration — Run this on your existing database
-- ============================================================

-- Add fees.collect permission (if not already present)
INSERT IGNORE INTO permissions (name, slug, module, description)
VALUES ('Collect Fees', 'fees.collect', 'fees', 'Can collect fee payments and issue receipts');

-- Grant fees.collect to admin role (role_id = 1)
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions WHERE slug = 'fees.collect';

-- Grant fees.collect to any other roles that already have fees.manage
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT rp.role_id, p.id
FROM role_permissions rp
JOIN permissions p ON p.slug = 'fees.collect'
JOIN permissions pm ON pm.slug = 'fees.manage' AND rp.permission_id = pm.id;
