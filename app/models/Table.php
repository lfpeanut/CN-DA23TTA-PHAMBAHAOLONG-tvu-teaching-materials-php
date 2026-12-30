<?php
declare(strict_types=1);

/** Lớp CRUD dùng chung cho các bảng danh mục đơn giản. Tên bảng/cột chỉ lấy từ cấu hình trong mã, không lấy từ người dùng. */
class Table
{
    public function __construct(
        private string $table,
        private string $pk,
        private array $cols,        // các cột có thể ghi (không gồm khóa tự tăng)
        private string $orderBy,
        private bool $autoPk = true,
        private string $select = '*',
        private string $from = ''
    ) {
        $this->from = $from ?: $table;
    }

    public function all(): array
    {
        return Db::all("SELECT {$this->select} FROM {$this->from} ORDER BY {$this->orderBy}");
    }

    public function find(string|int $id): ?array
    {
        return Db::one("SELECT * FROM {$this->table} WHERE {$this->pk} = ?", [$id]);
    }

    public function insert(array $data): void
    {
        $cols = $this->cols;
        if (!$this->autoPk) {
            array_unshift($cols, $this->pk);
        }
        $ph = implode(',', array_fill(0, count($cols), '?'));
        Db::run("INSERT INTO {$this->table} (" . implode(',', $cols) . ") VALUES ($ph)",
            array_map(fn($c) => $data[$c], $cols));
    }

    public function update(string|int $id, array $data): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", $this->cols));
        Db::run("UPDATE {$this->table} SET $set WHERE {$this->pk} = ?",
            [...array_map(fn($c) => $data[$c], $this->cols), $id]);
    }

    public function delete(string|int $id): void
    {
        Db::run("DELETE FROM {$this->table} WHERE {$this->pk} = ?", [$id]);
    }
}
