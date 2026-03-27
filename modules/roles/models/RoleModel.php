<?php
// modules/roles/models/RoleModel.php

class RoleModel extends Model {
    protected string $table      = 'roles';
    protected bool   $softDelete = false;

    public function getAllWithUserCount(): array {
        $stmt = $this->db->query(
            "SELECT r.*, COUNT(u.id) AS user_count
             FROM roles r
             LEFT JOIN users u ON u.role_id = r.id AND u.deleted_at IS NULL
             GROUP BY r.id
             ORDER BY r.name"
        );
        return $stmt->fetchAll();
    }

    public function getAllPermissions(): array {
        $stmt = $this->db->query(
            "SELECT * FROM permissions ORDER BY module, name"
        );
        return $stmt->fetchAll();
    }

    public function getPermissionsByModule(): array {
        $perms = $this->getAllPermissions();
        $grouped = [];
        foreach ($perms as $p) {
            $grouped[$p['module']][] = $p;
        }
        return $grouped;
    }

    public function getRolePermissions(int $roleId): array {
        $stmt = $this->db->prepare(
            "SELECT permission_id FROM role_permissions WHERE role_id = ?"
        );
        $stmt->execute([$roleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function createRole(string $name, string $slug, string $description): int {
        $this->db->prepare(
            "INSERT INTO roles (name, slug, description) VALUES (?, ?, ?)"
        )->execute([$name, $slug, $description]);
        return (int)$this->db->lastInsertId();
    }

    public function updateRole(int $id, string $name, string $description): void {
        $this->db->prepare(
            "UPDATE roles SET name=?, description=? WHERE id=?"
        )->execute([$name, $description, $id]);
    }

    public function syncPermissions(int $roleId, array $permissionIds): void {
        // Delete all existing
        $this->db->prepare("DELETE FROM role_permissions WHERE role_id=?")->execute([$roleId]);
        // Insert new
        if (!empty($permissionIds)) {
            $placeholders = implode(',', array_fill(0, count($permissionIds), '(?,?)'));
            $values = [];
            foreach ($permissionIds as $pid) {
                $values[] = $roleId;
                $values[] = (int)$pid;
            }
            $this->db->prepare(
                "INSERT INTO role_permissions (role_id, permission_id) VALUES {$placeholders}"
            )->execute($values);
        }
    }

    public function deleteRole(int $id): bool {
        // Check if any users assigned
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM users WHERE role_id=? AND deleted_at IS NULL"
        );
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) return false;
        $this->db->prepare("DELETE FROM roles WHERE id=?")->execute([$id]);
        return true;
    }

    public function slugExists(string $slug, int $excludeId = 0): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM roles WHERE slug=? AND id!=?");
        $stmt->execute([$slug, $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
