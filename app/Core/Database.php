<?php
/**
 * Nova Wood - PDO Database Singleton
 *
 * Provides a single PDO connection with prepared statements,
 * query builder helpers, and transaction support.
 */

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;
use PDOException;

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    /** @var array<string, mixed> Query statistics for debugging */
    private array $queryLog = [];
    private bool  $logQueries;

    private function __construct()
    {
        $host    = Config::get('DB_HOST',     '127.0.0.1');
        $port    = Config::get('DB_PORT',     3306);
        $dbName  = Config::get('DB_NAME',     'nova_wood');
        $user    = Config::get('DB_USER',     'root');
        $pass    = Config::get('DB_PASSWORD', '');
        $charset = Config::get('DB_CHARSET',  'utf8mb4');

        $this->logQueries = (bool) Config::get('DB_LOG_QUERIES', false);

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";

        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE utf8mb4_unicode_ci",
            ]);
        } catch (PDOException $e) {
            // Do not expose connection details in production
            $msg = Config::get('APP_DEBUG') ? $e->getMessage() : 'Database connection failed.';
            throw new \RuntimeException($msg);
        }
    }

    /**
     * Get the singleton instance.
     */
    public static function getInstance(): static
    {
        if (static::$instance === null) {
            static::$instance = new static();
        }
        return static::$instance;
    }

    /**
     * Execute a prepared query and return the PDOStatement.
     *
     * @param string $sql    SQL with named/positional placeholders
     * @param array  $params Binding parameters
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $start = microtime(true);

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
        } catch (PDOException $e) {
            throw new \RuntimeException('Query failed: ' . $e->getMessage(), (int) $e->getCode(), $e);
        }

        if ($this->logQueries) {
            $this->queryLog[] = [
                'sql'    => $sql,
                'params' => $params,
                'time'   => round((microtime(true) - $start) * 1000, 2) . ' ms',
            ];
        }

        return $stmt;
    }

    /**
     * Fetch a single row.
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Fetch all rows.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetch a single column value.
     */
    public function fetchColumn(string $sql, array $params = [], int $column = 0): mixed
    {
        return $this->query($sql, $params)->fetchColumn($column);
    }

    /**
     * Execute an INSERT and return the last inserted ID.
     */
    public function insert(string $table, array $data): int|string
    {
        $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    /**
     * Execute an UPDATE and return the number of affected rows.
     */
    public function update(string $table, array $data, array $conditions): int
    {
        $set   = implode(', ', array_map(fn($c) => "`{$c}` = ?", array_keys($data)));
        $where = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($conditions)));
        $sql   = "UPDATE `{$table}` SET {$set} WHERE {$where}";
        $stmt  = $this->query($sql, array_merge(array_values($data), array_values($conditions)));
        return $stmt->rowCount();
    }

    /**
     * Execute a DELETE and return the number of affected rows.
     */
    public function delete(string $table, array $conditions): int
    {
        $where = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($conditions)));
        $sql   = "DELETE FROM `{$table}` WHERE {$where}";
        return $this->query($sql, array_values($conditions))->rowCount();
    }

    /**
     * Begin a transaction.
     */
    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    /**
     * Commit a transaction.
     */
    public function commit(): void
    {
        $this->pdo->commit();
    }

    /**
     * Roll back a transaction.
     */
    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    /**
     * Execute a callable within a transaction.
     * Automatically commits or rolls back.
     *
     * @throws \Throwable
     */
    public function transaction(callable $callback): mixed
    {
        $this->beginTransaction();
        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (\Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * Get the last inserted ID.
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Get query log (only if DB_LOG_QUERIES=true).
     */
    public function getQueryLog(): array
    {
        return $this->queryLog;
    }

    /**
     * Prevent cloning.
     */
    private function __clone() {}

    /**
     * Prevent unserializing.
     */
    public function __wakeup()
    {
        throw new \RuntimeException('Database cannot be unserialized.');
    }
}
