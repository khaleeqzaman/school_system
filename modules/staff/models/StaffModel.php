<?php
// modules/staff/models/StaffModel.php

class StaffModel extends Model {
    protected string $table = 'staff';

    public function getAllActive(): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM staff WHERE status = 'active' AND deleted_at IS NULL ORDER BY name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllWithUser(): array {
        $stmt = $this->db->prepare(
            "SELECT s.*, u.username AS system_username
             FROM staff s
             LEFT JOIN users u ON u.id = s.user_id
             WHERE s.deleted_at IS NULL
             ORDER BY s.name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function generateEmployeeCode(): string {
        $stmt = $this->db->query("SELECT MAX(CAST(SUBSTRING(employee_code, 4) AS UNSIGNED)) FROM staff WHERE employee_code LIKE 'EMP%'");
        $max  = (int)$stmt->fetchColumn();
        return 'EMP' . str_pad($max + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getAssignments(int $staffId): array {
        $stmt = $this->db->prepare(
            "SELECT ta.*, c.name AS class_name, sub.name AS subject_name,
                    sec.name AS section_name, ses.name AS session_name
             FROM teacher_assignments ta
             JOIN classes c ON c.id = ta.class_id
             JOIN subjects sub ON sub.id = ta.subject_id
             JOIN sessions ses ON ses.id = ta.session_id
             LEFT JOIN sections sec ON sec.id = ta.section_id
             WHERE ta.staff_id = ?
             ORDER BY ses.name DESC, c.order_sequence ASC"
        );
        $stmt->execute([$staffId]);
        return $stmt->fetchAll();
    }
}
