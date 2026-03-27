<?php
// modules/students/models/StudentModel.php

class StudentModel extends Model {
    protected string $table = 'students';

    // Get student with current class info
    public function findWithClass(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT s.*,
                sch.roll_no, sch.status AS class_status,
                c.name AS class_name, c.id AS class_id, c.is_pre_gr,
                sec.name AS section_name, sec.id AS section_id,
                ses.name AS session_name, ses.id AS session_id
             FROM students s
             LEFT JOIN student_class_history sch ON sch.student_id = s.id
             LEFT JOIN classes c ON c.id = sch.class_id
             LEFT JOIN sections sec ON sec.id = sch.section_id
             LEFT JOIN sessions ses ON ses.id = sch.session_id
             WHERE s.id = ? AND s.deleted_at IS NULL
             ORDER BY sch.id DESC LIMIT 1"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Get all students in a session with class info
    public function getAllInSession(int $sessionId, int $classId = 0, string $search = ''): array {
        $sql = "SELECT s.*, sch.roll_no,
                    c.name AS class_name, sec.name AS section_name
                FROM students s
                JOIN student_class_history sch ON sch.student_id = s.id AND sch.session_id = ?
                JOIN classes c ON c.id = sch.class_id
                LEFT JOIN sections sec ON sec.id = sch.section_id
                WHERE s.deleted_at IS NULL";
        $params = [$sessionId];

        if ($classId) {
            $sql .= " AND sch.class_id = ?";
            $params[] = $classId;
        }
        if ($search) {
            $sql .= " AND (s.name LIKE ? OR s.gr_no LIKE ? OR s.father_name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        $sql .= " ORDER BY c.order_sequence ASC, sch.roll_no ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Get class history for a student
    public function getClassHistory(int $studentId): array {
        $stmt = $this->db->prepare(
            "SELECT sch.*, c.name AS class_name, sec.name AS section_name, ses.name AS session_name
             FROM student_class_history sch
             JOIN classes c ON c.id = sch.class_id
             JOIN sessions ses ON ses.id = sch.session_id
             LEFT JOIN sections sec ON sec.id = sch.section_id
             WHERE sch.student_id = ?
             ORDER BY ses.start_date DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    // Get GR register entries
    public function getGRRegister(int $sessionId = 0, int $classId = 0): array {
        $sql = "SELECT s.gr_no, s.id AS student_id, s.name, s.father_name, s.mother_name,
                       s.place_of_birth, s.date_of_birth, s.caste, s.religion,
                       s.previous_school, s.previous_gr_no, s.reason_of_leaving,
                       s.b_form_no, s.father_cnic, s.admission_date, s.status,
                       c.name AS class_name, sec.name AS section_name,
                       sch.roll_no, ses.name AS session_name,
                       gr.tc_issued, gr.tc_date, gr.leaving_date, gr.leaving_reason
                FROM general_register gr
                JOIN students s   ON s.id   = gr.student_id
                JOIN classes c    ON c.id   = gr.class_id
                JOIN sessions ses ON ses.id = gr.session_id
                LEFT JOIN student_class_history sch ON sch.student_id = s.id AND sch.session_id = gr.session_id
                LEFT JOIN sections sec ON sec.id = sch.section_id
                WHERE s.deleted_at IS NULL";
        $params = [];
        if ($sessionId) {
            $sql .= " AND gr.session_id = ?";
            $params[] = $sessionId;
        }
        if ($classId) {
            $sql .= " AND gr.class_id = ?";
            $params[] = $classId;
        }
        $sql .= " ORDER BY CAST(s.gr_no AS UNSIGNED) ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Check if GR number exists
    public function grExists(string $grNo): bool {
        $stmt = $this->db->prepare("SELECT id FROM students WHERE gr_no = ?");
        $stmt->execute([$grNo]);
        return (bool)$stmt->fetch();
    }
}
