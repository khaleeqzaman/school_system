<?php
// modules/subjects/models/SubjectModel.php

class SubjectModel extends Model {
    protected string $table = 'subjects';

    public function getByClass(int $classId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM subjects WHERE class_id = ? AND deleted_at IS NULL ORDER BY order_sequence ASC, name ASC"
        );
        $stmt->execute([$classId]);
        return $stmt->fetchAll();
    }

    public function getAllWithClass(): array {
        $stmt = $this->db->prepare(
            "SELECT s.*, c.name AS class_name, c.order_sequence AS class_order
             FROM subjects s
             JOIN classes c ON c.id = s.class_id
             WHERE s.deleted_at IS NULL
             ORDER BY c.order_sequence ASC, s.order_sequence ASC, s.name ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
