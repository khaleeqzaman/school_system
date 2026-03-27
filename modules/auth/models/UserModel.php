<?php
// ============================================================
// USER MODEL
// modules/auth/models/UserModel.php
// ============================================================

class UserModel extends Model {
    protected string $table = 'users';

    // Find user by username with role info
    public function findByUsername(string $username): array|false {
        $stmt = $this->db->prepare(
            "SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.username = ? AND u.deleted_at IS NULL
             LIMIT 1"
        );
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    // Get all permissions for a role
    public function getPermissions(int $roleId): array {
        $stmt = $this->db->prepare(
            "SELECT p.slug FROM permissions p
             JOIN role_permissions rp ON rp.permission_id = p.id
             WHERE rp.role_id = ?"
        );
        $stmt->execute([$roleId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Get all users with role name
    public function getAllWithRole(): array {
        $stmt = $this->db->prepare(
            "SELECT u.*, r.name AS role_name, r.slug AS role_slug
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.deleted_at IS NULL
             ORDER BY u.name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Create user with hashed password
    public function createUser(array $data): int|false {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->insert($data);
    }

    // Update password
    public function updatePassword(int $id, string $newPassword): bool {
        return $this->update($id, ['password' => password_hash($newPassword, PASSWORD_BCRYPT)]);
    }
}
