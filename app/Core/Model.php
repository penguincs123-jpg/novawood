<?php
/**
 * Nova Wood - Base Model
 *
 * Active-Record inspired base model with CRUD helpers,
 * soft deletes, timestamps, and query building.
 */

declare(strict_types=1);

namespace App\Core;

abstract class Model
{
    /** @var string The database table name */
    protected string $table = '';

    /** @var string Primary key column */
    protected string $primaryKey = 'id';

    /** @var bool Whether the table has created_at / updated_at */
    protected bool $timestamps = true;

    /** @var bool Whether the table supports soft deletes (deleted_at) */
    protected bool $softDelete = false;

    /** @var array<string> Columns allowed for mass assignment */
    protected array $fillable = [];

    /** @var array<string> Columns excluded from results */
    protected array $hidden = ['password'];

    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // -------------------------------------------------------
    // Read
    // -------------------------------------------------------

    public function find(int|string $id): ?array
    {
        $where = $this->softDelete ? 'AND `deleted_at` IS NULL' : '';
        $row = $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? {$where} LIMIT 1",
            [$id]
        );
        return $row ? $this->hide($row) : null;
    }

    public function findOrFail(int|string $id): array
    {
        $record = $this->find($id);
        if ($record === null) {
            throw new \RuntimeException("{$this->table} [{$id}] not found.");
        }
        return $record;
    }

    public function findBy(string $column, mixed $value): ?array
    {
        $where = $this->softDelete ? 'AND `deleted_at` IS NULL' : '';
        $row = $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$column}` = ? {$where} LIMIT 1",
            [$value]
        );
        return $row ? $this->hide($row) : null;
    }

    public function all(string $orderBy = '', string $direction = 'ASC'): array
    {
        $where = $this->softDelete ? 'WHERE `deleted_at` IS NULL' : '';
        $order = $orderBy ? "ORDER BY `{$orderBy}` {$direction}" : '';
        $rows  = $this->db->fetchAll("SELECT * FROM `{$this->table}` {$where} {$order}");
        return array_map([$this, 'hide'], $rows);
    }

    public function where(array $conditions, string $orderBy = '', int $limit = 0): array
    {
        $clauses = [];
        $values  = [];

        foreach ($conditions as $col => $val) {
            $clauses[] = "`{$col}` = ?";
            $values[]  = $val;
        }

        $where = $this->softDelete
            ? 'WHERE `deleted_at` IS NULL AND ' . implode(' AND ', $clauses)
            : 'WHERE ' . implode(' AND ', $clauses);

        $order = $orderBy ? "ORDER BY {$orderBy}" : '';
        $lmt   = $limit   ? "LIMIT {$limit}"       : '';

        $rows = $this->db->fetchAll("SELECT * FROM `{$this->table}` {$where} {$order} {$lmt}", $values);
        return array_map([$this, 'hide'], $rows);
    }

    public function count(array $conditions = []): int
    {
        if (empty($conditions)) {
            $where  = $this->softDelete ? 'WHERE `deleted_at` IS NULL' : '';
            $values = [];
        } else {
            $clauses = [];
            $values  = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "`{$col}` = ?";
                $values[]  = $val;
            }
            $base  = $this->softDelete ? '`deleted_at` IS NULL AND ' : '';
            $where = 'WHERE ' . $base . implode(' AND ', $clauses);
        }

        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM `{$this->table}` {$where}", $values);
    }

    public function paginate(int $page = 1, int $perPage = 20, array $conditions = [], string $orderBy = 'id DESC'): array
    {
        $offset = ($page - 1) * $perPage;
        $total  = $this->count($conditions);

        if (empty($conditions)) {
            $where  = $this->softDelete ? 'WHERE `deleted_at` IS NULL' : '';
            $values = [];
        } else {
            $clauses = [];
            $values  = [];
            foreach ($conditions as $col => $val) {
                $clauses[] = "`{$col}` = ?";
                $values[]  = $val;
            }
            $base  = $this->softDelete ? '`deleted_at` IS NULL AND ' : '';
            $where = 'WHERE ' . $base . implode(' AND ', $clauses);
        }

        $rows = $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` {$where} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}",
            $values
        );

        return [
            'data'        => array_map([$this, 'hide'], $rows),
            'total'       => $total,
            'per_page'    => $perPage,
            'current'     => $page,
            'last_page'   => (int) ceil($total / $perPage),
            'has_next'    => $page < ceil($total / $perPage),
            'has_prev'    => $page > 1,
        ];
    }

    // -------------------------------------------------------
    // Write
    // -------------------------------------------------------

    public function create(array $data): int|string
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert($this->table, $data);
    }

    public function update(int|string $id, array $data): int
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->update($this->table, $data, [$this->primaryKey => $id]);
    }

    public function delete(int|string $id): int
    {
        if ($this->softDelete) {
            return $this->db->update(
                $this->table,
                ['deleted_at' => date('Y-m-d H:i:s')],
                [$this->primaryKey => $id]
            );
        }
        return $this->db->delete($this->table, [$this->primaryKey => $id]);
    }

    public function restore(int|string $id): int
    {
        if (!$this->softDelete) {
            return 0;
        }
        return $this->db->update(
            $this->table,
            ['deleted_at' => null],
            [$this->primaryKey => $id]
        );
    }

    public function forceDelete(int|string $id): int
    {
        return $this->db->delete($this->table, [$this->primaryKey => $id]);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /**
     * Remove hidden fields from a row.
     */
    protected function hide(array $row): array
    {
        foreach ($this->hidden as $field) {
            unset($row[$field]);
        }
        return $row;
    }

    /**
     * Filter data to only fillable columns.
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Raw query proxy for complex queries.
     */
    protected function raw(string $sql, array $params = []): array
    {
        return $this->db->fetchAll($sql, $params);
    }

    protected function rawOne(string $sql, array $params = []): ?array
    {
        return $this->db->fetchOne($sql, $params);
    }
}
