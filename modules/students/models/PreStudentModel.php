<?php
// modules/students/models/PreStudentModel.php

class PreStudentModel extends Model {
    protected string $table = 'pre_students';

    public function getAllInSession(int $sessionId, int $classId = 0, string $search = ''): array {
        $sql = "SELECT ps.*, c.name AS class_name, sec.name AS section_name
                FROM pre_students ps
                JOIN classes c ON c.id = ps.class_id
                LEFT JOIN sections sec ON sec.id = ps.section_id
                WHERE ps.deleted_at IS NULL AND ps.session_id = ?";
        $params = [$sessionId];

        if ($classId) {
            $sql .= " AND ps.class_id = ?";
            $params[] = $classId;
        }
        if ($search) {
            $sql .= " AND (ps.name LIKE ? OR ps.father_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        $sql .= " ORDER BY c.order_sequence ASC, ps.roll_no ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findWithClass(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT ps.*, c.name AS class_name, sec.name AS section_name, ses.name AS session_name
             FROM pre_students ps
             JOIN classes c ON c.id = ps.class_id
             JOIN sessions ses ON ses.id = ps.session_id
             LEFT JOIN sections sec ON sec.id = ps.section_id
             WHERE ps.id = ? AND ps.deleted_at IS NULL"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
