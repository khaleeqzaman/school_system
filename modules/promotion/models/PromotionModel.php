<?php
// modules/promotion/models/PromotionModel.php

class PromotionModel extends Model {
    protected string $table      = 'student_class_history';
    protected bool   $softDelete = false;

    public function getStudentsForPromotion(int $sessionId, int $classId = 0): array {
        $sql = "SELECT s.id AS student_id, s.name, s.gr_no, s.status AS student_status,
                       sch.id AS history_id, sch.class_id, sch.section_id,
                       sch.roll_no, sch.status AS history_status,
                       c.name AS class_name, c.order_sequence, c.is_pre_gr,
                       sec.name AS section_name
                FROM students s
                JOIN student_class_history sch ON sch.student_id = s.id AND sch.session_id = ?
                JOIN classes c ON c.id = sch.class_id
                LEFT JOIN sections sec ON sec.id = sch.section_id
                WHERE s.deleted_at IS NULL AND sch.status = 'active'";
        $params = [$sessionId];
        if ($classId) { $sql .= " AND sch.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY c.order_sequence, sch.roll_no, s.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getNextClass(int $currentClassId): array|false {
        $stmt = $this->db->prepare(
            "SELECT c2.* FROM classes c1
             JOIN classes c2 ON c2.order_sequence = c1.order_sequence + 1
             WHERE c1.id = ? AND c2.status = 'active' AND c2.deleted_at IS NULL
             LIMIT 1"
        );
        $stmt->execute([$currentClassId]);
        return $stmt->fetch();
    }

    public function isAlreadyPromoted(int $studentId, int $targetSessionId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM student_class_history WHERE student_id = ? AND session_id = ?"
        );
        $stmt->execute([$studentId, $targetSessionId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getNextRoll(int $classId, int $sessionId, ?int $sectionId): int {
        $sql = "SELECT COALESCE(MAX(roll_no), 0) + 1 FROM student_class_history WHERE class_id = ? AND session_id = ?";
        $params = [$classId, $sessionId];
        if ($sectionId) { $sql .= " AND section_id = ?"; $params[] = $sectionId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function getAllClasses(): array {
        $stmt = $this->db->query(
            "SELECT * FROM classes WHERE status='active' AND deleted_at IS NULL ORDER BY order_sequence"
        );
        return $stmt->fetchAll();
    }

    public function promote(int $fromSessionId, int $toSessionId, array $decisions): array {
        $promoted = 0; $repeated = 0; $left = 0; $skipped = 0; $errors = [];

        foreach ($decisions as $studentId => $d) {
            $action = $d['action'] ?? 'promote';
            if ($this->isAlreadyPromoted((int)$studentId, $toSessionId)) { $skipped++; continue; }

            try {
                $historyStatus = match($action) {
                    'repeat' => 'repeated',
                    'leave'  => 'left',
                    default  => 'promoted',
                };
                $this->db->prepare(
                    "UPDATE student_class_history SET status = ? WHERE student_id = ? AND session_id = ?"
                )->execute([$historyStatus, $studentId, $fromSessionId]);

                if ($action === 'leave') {
                    $this->db->prepare("UPDATE students SET status='left' WHERE id=?")->execute([$studentId]);
                    $left++;
                    continue;
                }

                $targetClassId   = (int)($d['class_id'] ?? 0);
                $targetSectionId = !empty($d['section_id']) ? (int)$d['section_id'] : null;
                if (!$targetClassId) { $errors[] = "Student #{$studentId}: no target class."; continue; }

                $roll = $this->getNextRoll($targetClassId, $toSessionId, $targetSectionId);
                $this->db->prepare(
                    "INSERT INTO student_class_history (student_id, session_id, class_id, section_id, roll_no, status)
                     VALUES (?, ?, ?, ?, ?, 'active')"
                )->execute([$studentId, $toSessionId, $targetClassId, $targetSectionId, $roll]);

                if ($action === 'repeat') $repeated++; else $promoted++;
            } catch (Exception $e) {
                $errors[] = "Student #{$studentId}: " . $e->getMessage();
            }
        }
        return ['promoted' => $promoted, 'repeated' => $repeated, 'left' => $left, 'skipped' => $skipped, 'errors' => $errors];
    }

    public function getPreStudents(int $sessionId, int $classId = 0): array {
        $sql = "SELECT ps.*, c.name AS class_name, c.order_sequence
                FROM pre_students ps
                JOIN classes c ON c.id = ps.class_id
                WHERE ps.session_id = ? AND ps.deleted_at IS NULL AND ps.status = 'active'";
        $params = [$sessionId];
        if ($classId) { $sql .= " AND ps.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY c.order_sequence, ps.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function promotePreStudents(int $fromSessionId, int $toSessionId, array $decisions): array {
        $promoted = 0; $left = 0; $skipped = 0;

        foreach ($decisions as $preStudentId => $d) {
            $action = $d['action'] ?? 'promote';
            $preStudentId = (int)$preStudentId;

            try {
                if ($action === 'leave') {
                    $this->db->prepare("UPDATE pre_students SET status='left' WHERE id=?")->execute([$preStudentId]);
                    $left++;
                    continue;
                }

                $stmt = $this->db->prepare("SELECT * FROM pre_students WHERE id=?");
                $stmt->execute([$preStudentId]);
                $ps = $stmt->fetch();
                if (!$ps) { $skipped++; continue; }

                $targetClassId = (int)($d['class_id'] ?? $ps['class_id']);
                $classStmt = $this->db->prepare("SELECT * FROM classes WHERE id=?");
                $classStmt->execute([$targetClassId]);
                $targetClass = $classStmt->fetch();

                if ($targetClass && !$targetClass['is_pre_gr']) {
                    // Graduate to GR student
                    $grNo = generateGrNumber();
                    $this->db->prepare(
                        "INSERT INTO students (name, father_name, mother_name, date_of_birth, gender, mobile, address, gr_no, admission_date, status)
                         VALUES (?,?,?,?,?,?,?,?,?,'active')"
                    )->execute([
                        $ps['name'], $ps['father_name'], $ps['mother_name'] ?? '',
                        $ps['date_of_birth'], $ps['gender'] ?? 'male', $ps['mobile'] ?? '',
                        $ps['address'] ?? '', $grNo, date('Y-m-d'),
                    ]);
                    $newStudentId = (int)$this->db->lastInsertId();
                    $this->db->prepare(
                        "INSERT INTO general_register (student_id, gr_no, admission_date, class_id, session_id) VALUES (?,?,?,?,?)"
                    )->execute([$newStudentId, $grNo, date('Y-m-d'), $targetClassId, $toSessionId]);
                    $roll = $this->getNextRoll($targetClassId, $toSessionId, null);
                    $this->db->prepare(
                        "INSERT INTO student_class_history (student_id, session_id, class_id, roll_no, status) VALUES (?,?,?,?,'active')"
                    )->execute([$newStudentId, $toSessionId, $targetClassId, $roll]);
                    $this->db->prepare("UPDATE pre_students SET status='left' WHERE id=?")->execute([$preStudentId]);
                } else {
                    // Stay in pre-school next session
                    $check = $this->db->prepare("SELECT COUNT(*) FROM pre_students WHERE name=? AND father_name=? AND session_id=?");
                    $check->execute([$ps['name'], $ps['father_name'], $toSessionId]);
                    if ((int)$check->fetchColumn() > 0) { $skipped++; continue; }

                    $this->db->prepare(
                        "INSERT INTO pre_students (name, father_name, mother_name, date_of_birth, gender, mobile, address, class_id, session_id, status)
                         VALUES (?,?,?,?,?,?,?,?,?,'active')"
                    )->execute([
                        $ps['name'], $ps['father_name'], $ps['mother_name'] ?? '',
                        $ps['date_of_birth'], $ps['gender'] ?? '', $ps['mobile'] ?? '',
                        $ps['address'] ?? '', $targetClassId, $toSessionId,
                    ]);
                    $this->db->prepare("UPDATE pre_students SET status='left' WHERE id=?")->execute([$preStudentId]);
                }
                $promoted++;
            } catch (Exception $e) {
                // continue
            }
        }
        return ['promoted' => $promoted, 'left' => $left, 'skipped' => $skipped];
    }
}
