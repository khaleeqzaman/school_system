<?php
// modules/sessions/models/SessionModel.php

class SessionModel extends Model {
    protected string $table = 'sessions';

    public function getActive(): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM sessions WHERE is_current = 1 AND deleted_at IS NULL LIMIT 1"
        );
        $stmt->execute();
        return $stmt->fetch();
    }

    public function setAsCurrent(int $id): bool {
        // Unset all others
        $this->db->exec("UPDATE sessions SET is_current = 0");
        return $this->update($id, ['is_current' => 1, 'status' => 'active']);
    }

    public function close(int $id): bool {
        return $this->update($id, ['status' => 'closed', 'is_current' => 0]);
    }
}
