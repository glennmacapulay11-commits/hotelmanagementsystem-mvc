<?php

class Model
{
    protected string $table = "";
    protected array $allowedColumns = [];

    protected function db(): PDO
    {
        return Database::connect();
    }

    protected function filter(array $data): array
    {
        return array_intersect_key($data, array_flip($this->allowedColumns));
    }

    public function all(): array
    {
        $stmt = $this->db()->query("SELECT * FROM {$this->table} ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id): array|false
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function insert(array $data): bool
    {
        $filtered = $this->filter($data);
        if (empty($filtered)) {
            return false;
        }

        $columns = implode(", ", array_keys($filtered));
        $placeholders = implode(", ", array_fill(0, count($filtered), "?"));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute(array_values($filtered));
    }

    public function update($id, array $data): bool
    {
        $filtered = $this->filter($data);
        if (empty($filtered)) {
            return false;
        }

        $setClause = implode(", ", array_map(fn($col) => "{$col} = ?", array_keys($filtered)));
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = ?";
        $stmt = $this->db()->prepare($sql);
        return $stmt->execute([...array_values($filtered), $id]);
    }

    public function delete($id): bool
    {
        $stmt = $this->db()->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}