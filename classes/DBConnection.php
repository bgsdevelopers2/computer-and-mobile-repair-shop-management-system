<?php

require_once __DIR__ . '/../initialize.php';
require_once __DIR__ . '/../includes/D1Client.php';

/**
 * Database connection wrapper backed by Cloudflare D1Client.
 */
class DBConnection
{
    public D1Client $d1;
    public string $error = '';

    public function __construct()
    {
        $this->d1 = new D1Client();
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        try {
            $this->error = '';
            return $this->d1->fetchAll($sql, $params);
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 fetchAll error: ' . $this->error);
            return [];
        }
    }

    public function fetchOne(string $sql, array $params = []): ?array
    {
        try {
            $this->error = '';
            return $this->d1->fetchOne($sql, $params);
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 fetchOne error: ' . $this->error);
            return null;
        }
    }

    public function fetchValue(string $sql, array $params = [], $default = null)
    {
        try {
            $this->error = '';
            return $this->d1->fetchValue($sql, $params, $default);
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 fetchValue error: ' . $this->error);
            return $default;
        }
    }

    public function execute(string $sql, array $params = []): bool
    {
        try {
            $this->error = '';
            $this->d1->execute($sql, $params);
            return true;
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 execute error: ' . $this->error);
            return false;
        }
    }

    public function insert(string $sql, array $params = []): int
    {
        try {
            $this->error = '';
            return $this->d1->insert($sql, $params);
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 insert error: ' . $this->error);
            return 0;
        }
    }

    public function batch(array $statements): bool
    {
        try {
            $this->error = '';
            $this->d1->batch($statements);
            return true;
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            error_log('D1 batch error: ' . $this->error);
            return false;
        }
    }

    public function ping(): bool
    {
        try {
            return $this->d1->ping();
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
}
