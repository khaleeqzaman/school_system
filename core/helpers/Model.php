<?php
// ============================================================
// BASE MODEL — core/helpers/Model.php
// ============================================================

abstract class Model {
    protected PDO    $db;
    protected string $table;
    protected string $primaryKey = 'id';
    // Set to false in models for tables that have NO deleted_at column
    protected bool   $softDelete = true;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function sd(): string {
        return $this->softDelete ? ' AND deleted_at IS NULL' : '';
    }
    private function sdWhere(): string {
        return $this->softDelete ? ' WHERE deleted_at IS NULL' : ' WHERE 1=1';
    }

    public function find(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?{$this->sd()}"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function all(string $orderBy = 'id', string $dir = 'ASC'): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table}{$this->sdWhere()} ORDER BY {$orderBy} {$dir}"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function where(string $column, mixed $value): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = ?{$this->sd()}"
        );
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public function insert(array $data): int|false {
        $columns      = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})"
        );
        if ($stmt->execute(array_values($data))) {
            return (int)$this->db->lastInsertId();
        }
        return false;
    }

    public function update(int $id, array $data): bool {
        $sets = implode(', ', array_map(fn($col) => "{$col} = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET {$sets} WHERE {$this->primaryKey} = ?"
        );
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete(int $id): bool {
        if (!$this->softDelete) {
            return $this->hardDelete($id);
        }
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET deleted_at = NOW() WHERE {$this->primaryKey} = ?"
        );
        return $stmt->execute([$id]);
    }

    public function hardDelete(int $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?"
        );
        return $stmt->execute([$id]);
    }

    public function count(array $conditions = []): int {
        $sql    = "SELECT COUNT(*) FROM {$this->table}{$this->sdWhere()}";
        $params = [];
        foreach ($conditions as $col => $val) {
            $sql    .= " AND {$col} = ?";
            $params[] = $val;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function paginate(int $page = 1, int $perPage = ITEMS_PER_PAGE, array $conditions = []): array {
        $offset = ($page - 1) * $perPage;
        $total  = $this->count($conditions);

        $sql    = "SELECT * FROM {$this->table}{$this->sdWhere()}";
        $params = [];
        foreach ($conditions as $col => $val) {
            $sql    .= " AND {$col} = ?";
            $params[] = $val;
        }
        $sql .= " ORDER BY {$this->primaryKey} DESC LIMIT {$perPage} OFFSET {$offset}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'data'         => $stmt->fetchAll(),
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => (int)ceil($total / $perPage),
        ];
    }
}
