<?php
// modules/classes/models/ClassModel.php

class ClassModel extends Model {
    protected string $table = 'classes';

    public function allActive(): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM classes WHERE status = 'active' AND deleted_at IS NULL ORDER BY order_sequence ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function allWithSectionCount(): array {
        $stmt = $this->db->prepare(
            "SELECT c.*,
                (SELECT COUNT(*) FROM sections s WHERE s.class_id = c.id AND s.deleted_at IS NULL) AS section_count,
                (SELECT COUNT(*) FROM subjects su WHERE su.class_id = c.id AND su.deleted_at IS NULL) AS subject_count
             FROM classes c
             WHERE c.deleted_at IS NULL
             ORDER BY c.order_sequence ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
