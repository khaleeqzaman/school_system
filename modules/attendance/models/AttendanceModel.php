<?php
// modules/attendance/models/AttendanceModel.php

class AttendanceModel extends Model {
    protected string $table = 'student_attendance';

    // ─── STUDENT ATTENDANCE ──────────────────────────────────

    // Get all students in a class for a date (with their attendance if already marked)
    public function getClassForDate(int $classId, int $sessionId, string $date, ?int $sectionId = null): array {
        $sql = "SELECT s.id AS student_id, s.name, s.gr_no,
                    sch.roll_no, sch.section_id,
                    sec.name AS section_name,
                    sa.id AS att_id, sa.status, sa.note
                FROM students s
                JOIN student_class_history sch
                    ON sch.student_id = s.id
                    AND sch.session_id = ?
                    AND sch.class_id = ?
                    AND sch.status = 'active'
                LEFT JOIN sections sec ON sec.id = sch.section_id
                LEFT JOIN student_attendance sa
                    ON sa.student_id = s.id AND sa.date = ?
                WHERE s.deleted_at IS NULL AND s.status = 'active'";
        $params = [$sessionId, $classId, $date];

        if ($sectionId) {
            $sql .= " AND sch.section_id = ?";
            $params[] = $sectionId;
        }
        $sql .= " ORDER BY sch.roll_no, s.name";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Check if attendance already marked for a class on a date
    public function isMarked(int $classId, int $sessionId, string $date): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM student_attendance
             WHERE class_id = ? AND session_id = ? AND date = ?"
        );
        $stmt->execute([$classId, $sessionId, $date]);
        return (int)$stmt->fetchColumn() > 0;
    }

    // Save/update attendance for a whole class
    public function saveClassAttendance(
        array $records, int $classId, int $sessionId, string $date, int $markedBy
    ): array {
        $saved = 0; $updated = 0;
        foreach ($records as $studentId => $data) {
            $status = $data['status'] ?? 'present';
            $note   = $data['note'] ?? '';

            // Upsert
            $this->db->prepare(
                "INSERT INTO student_attendance
                 (student_id, class_id, session_id, date, status, note, marked_by)
                 VALUES (?, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 status = VALUES(status), note = VALUES(note), marked_by = VALUES(marked_by)"
            )->execute([$studentId, $classId, $sessionId, $date, $status, $note, $markedBy]);
            $saved++;
        }
        return ['saved' => $saved];
    }

    // Monthly summary for a student
    public function getStudentMonthly(int $studentId, int $month, int $year): array {
        $stmt = $this->db->prepare(
            "SELECT date, status, note FROM student_attendance
             WHERE student_id = ?
             AND MONTH(date) = ? AND YEAR(date) = ?
             ORDER BY date"
        );
        $stmt->execute([$studentId, $month, $year]);
        return $stmt->fetchAll();
    }

    // Monthly summary per class (count by status)
    public function getClassMonthlySummary(int $classId, int $sessionId, int $month, int $year): array {
        $stmt = $this->db->prepare(
            "SELECT s.id, s.name, s.gr_no, sch.roll_no,
                SUM(sa.status = 'present') AS present_days,
                SUM(sa.status = 'absent')  AS absent_days,
                SUM(sa.status = 'late')    AS late_days,
                SUM(sa.status = 'leave')   AS leave_days,
                COUNT(sa.id)               AS total_marked
             FROM students s
             JOIN student_class_history sch
                ON sch.student_id = s.id AND sch.session_id = ? AND sch.class_id = ?
             LEFT JOIN student_attendance sa
                ON sa.student_id = s.id
                AND MONTH(sa.date) = ? AND YEAR(sa.date) = ?
             WHERE s.deleted_at IS NULL AND s.status = 'active'
             GROUP BY s.id
             ORDER BY sch.roll_no"
        );
        $stmt->execute([$sessionId, $classId, $month, $year]);
        return $stmt->fetchAll();
    }

    // Get working days count in a month (days where at least one record exists)
    public function getWorkingDays(int $classId, int $sessionId, int $month, int $year): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT date) FROM student_attendance
             WHERE class_id = ? AND session_id = ?
             AND MONTH(date) = ? AND YEAR(date) = ?"
        );
        $stmt->execute([$classId, $sessionId, $month, $year]);
        return (int)$stmt->fetchColumn();
    }

    // ─── STAFF ATTENDANCE ────────────────────────────────────

    public function getStaffForDate(string $date): array {
        $stmt = $this->db->prepare(
            "SELECT st.id AS staff_id, st.name, st.employee_code, st.designation,
                    sa.id AS att_id, sa.status, sa.check_in_time, sa.note
             FROM staff st
             LEFT JOIN staff_attendance sa ON sa.staff_id = st.id AND sa.date = ?
             WHERE st.deleted_at IS NULL AND st.status = 'active'
             ORDER BY st.name"
        );
        $stmt->execute([$date]);
        return $stmt->fetchAll();
    }

    public function isStaffMarked(string $date): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM staff_attendance WHERE date = ?"
        );
        $stmt->execute([$date]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function saveStaffAttendance(array $records, string $date, int $markedBy): int {
        $saved = 0;
        foreach ($records as $staffId => $data) {
            $status    = $data['status'] ?? 'present';
            $checkIn   = !empty($data['check_in']) ? $data['check_in'] : null;
            $note      = $data['note'] ?? '';

            $this->db->prepare(
                "INSERT INTO staff_attendance (staff_id, date, status, check_in_time, note, marked_by)
                 VALUES (?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                 status = VALUES(status), check_in_time = VALUES(check_in_time),
                 note = VALUES(note), marked_by = VALUES(marked_by)"
            )->execute([$staffId, $date, $status, $checkIn, $note, $markedBy]);
            $saved++;
        }
        return $saved;
    }

    public function getStaffMonthlySummary(int $month, int $year): array {
        $stmt = $this->db->prepare(
            "SELECT st.id, st.name, st.employee_code, st.designation,
                SUM(sa.status = 'present')  AS present_days,
                SUM(sa.status = 'absent')   AS absent_days,
                SUM(sa.status = 'late')     AS late_days,
                SUM(sa.status = 'leave')    AS leave_days,
                SUM(sa.status = 'half_day') AS half_days,
                COUNT(sa.id)                AS total_marked
             FROM staff st
             LEFT JOIN staff_attendance sa
                ON sa.staff_id = st.id
                AND MONTH(sa.date) = ? AND YEAR(sa.date) = ?
             WHERE st.deleted_at IS NULL AND st.status = 'active'
             GROUP BY st.id
             ORDER BY st.name"
        );
        $stmt->execute([$month, $year]);
        return $stmt->fetchAll();
    }

    // Quick today stats for dashboard
    public function getTodayStats(string $date, int $sessionId): array {
        $stmt = $this->db->prepare(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'present') AS present,
                SUM(status = 'absent')  AS absent,
                SUM(status = 'late')    AS late,
                SUM(status = 'leave')   AS on_leave
             FROM student_attendance
             WHERE date = ? AND session_id = ?"
        );
        $stmt->execute([$date, $sessionId]);
        return $stmt->fetch();
    }
}
