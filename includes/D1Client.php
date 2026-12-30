<?php

require_once __DIR__ . '/env.php';

/**
 * Lightweight Cloudflare D1 REST API (/query) client with parameterized `?` bindings,
 * atomic batch() support, cURL + TLS file_get_contents stream fallback, and ping().
 */
class D1Client
{
    private string $accountId;
    private string $apiToken;
    private string $databaseId;
    private string $endpoint;
    private int $timeout;

    public function __construct(?string $accountId = null, ?string $apiToken = null, ?string $databaseId = null, int $timeout = 30)
    {
        $cfg = cf_env_config();
        $this->accountId = trim((string) ($accountId ?? $cfg['account_id']));
        $this->apiToken = trim((string) ($apiToken ?? $cfg['api_token']));
        $this->databaseId = trim((string) ($databaseId ?? $cfg['database_id']));
        $this->timeout = $timeout;

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException('Cloudflare D1 credentials are not configured. Set CF_ACCOUNT_ID/CLOUDFLARE_ACCOUNT_ID, CF_API_TOKEN/CLOUDFLARE_API_TOKEN, and CF_D1_DATABASE_ID/CLOUDFLARE_D1_DATABASE_ID.');
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    /**
     * Executes a single parameterized SQL query and returns the first statement payload.
     */
    public function queryRaw(string $sql, array $params = []): array
    {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = array_values($params);
        }

        $response = $this->request($payload);
        $results = $response['result'] ?? [];
        if (!is_array($results) || empty($results)) {
            return ['results' => [], 'meta' => []];
        }
        return $results[0];
    }

    /**
     * Executes a SELECT query and returns all rows as associative arrays.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $res = $this->queryRaw($sql, $params);
        return is_array($res['results'] ?? null) ? $res['results'] : [];
    }

    /**
     * Executes a SELECT query and returns the first row or null.
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $rows = $this->fetchAll($sql, $params);
        return $rows[0] ?? null;
    }

    /**
     * Executes a SELECT query and returns a single scalar value from the first row.
     */
    public function fetchValue(string $sql, array $params = [], $default = null)
    {
        $row = $this->fetchOne($sql, $params);
        if ($row === null || empty($row)) {
            return $default;
        }
        $values = array_values($row);
        return $values[0] ?? $default;
    }

    /**
     * Executes an INSERT/UPDATE/DELETE statement and returns D1 metadata.
     */
    public function execute(string $sql, array $params = []): array
    {
        $res = $this->queryRaw($sql, $params);
        return is_array($res['meta'] ?? null) ? $res['meta'] : [];
    }

    /**
     * Executes an INSERT statement and returns the inserted row ID.
     */
    public function insert(string $sql, array $params = []): int
    {
        $meta = $this->execute($sql, $params);
        return (int) ($meta['last_row_id'] ?? 0);
    }

    /**
     * Executes multiple SQL statements atomically via D1's batch payload.
     *
     * @param array<int, array{sql: string, params?: array}|string> $statements
     * @return array
     */
    public function batch(array $statements): array
    {
        $batch = [];
        foreach ($statements as $stmt) {
            if (is_string($stmt)) {
                $sql = trim($stmt);
                if ($sql !== '') {
                    $batch[] = ['sql' => $sql];
                }
            } elseif (is_array($stmt) && !empty($stmt['sql'])) {
                $item = ['sql' => (string) $stmt['sql']];
                if (!empty($stmt['params']) && is_array($stmt['params'])) {
                    $item['params'] = array_values($stmt['params']);
                }
                $batch[] = $item;
            }
        }

        if (empty($batch)) {
            return [];
        }

        $response = $this->request(['batch' => $batch]);
        return is_array($response['result'] ?? null) ? $response['result'] : [];
    }

    /**
     * Checks live D1 connectivity.
     */
    public function ping(): bool
    {
        $val = $this->fetchValue('SELECT 1 AS ok');
        return (int) $val === 1;
    }

    /**
     * Sends a JSON POST request to the Cloudflare D1 API using cURL or TLS stream fallback.
     */
    private function request(array $payload): array
    {
        $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($jsonBody === false) {
            throw new RuntimeException('Failed to encode D1 request JSON: ' . json_last_error_msg());
        }

        if (function_exists('curl_init')) {
            [$statusCode, $rawBody, $transportErr] = $this->sendViaCurl($jsonBody);
        } else {
            [$statusCode, $rawBody, $transportErr] = $this->sendViaStream($jsonBody);
        }

        if ($rawBody === false || $rawBody === '') {
            throw new RuntimeException('D1 transport error: ' . ($transportErr !== '' ? $transportErr : 'Empty response from Cloudflare D1 API'));
        }

        $decoded = json_decode($rawBody, true);
        if (!is_array($decoded)) {
            throw new RuntimeException("Invalid JSON from Cloudflare D1 API (HTTP {$statusCode})");
        }

        if ($statusCode >= 400 || empty($decoded['success'])) {
            $errors = $decoded['errors'] ?? [];
            $messages = [];
            if (is_array($errors)) {
                foreach ($errors as $err) {
                    if (is_array($err) && isset($err['message'])) {
                        $messages[] = $err['message'];
                    }
                }
            }
            $errText = !empty($messages) ? implode('; ', $messages) : "HTTP {$statusCode}";
            throw new RuntimeException('Cloudflare D1 query error: ' . $errText);
        }

        return $decoded;
    }

    private function sendViaCurl(string $jsonBody): array
    {
        $ch = curl_init($this->endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $jsonBody,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $rawBody = curl_exec($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        return [$statusCode, $rawBody, $err];
    }

    private function sendViaStream(string $jsonBody): array
    {
        $sslOptions = [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ];

        // Allow system CA bundle fallback if PHP ini lacks openssl.cafile
        $caPaths = [
            ini_get('openssl.cafile'),
            ini_get('curl.cainfo'),
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
        ];
        foreach ($caPaths as $ca) {
            if (is_string($ca) && $ca !== '' && is_file($ca)) {
                $sslOptions['cafile'] = $ca;
                break;
            }
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", [
                    'Authorization: Bearer ' . $this->apiToken,
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($jsonBody),
                ]) . "\r\n",
                'content' => $jsonBody,
                'timeout' => $this->timeout,
                'ignore_errors' => true,
            ],
            'ssl' => $sslOptions,
        ]);

        $lastErr = '';
        set_error_handler(static function ($severity, $message) use (&$lastErr) {
            $lastErr = $message;
            return true;
        });
        $rawBody = @file_get_contents($this->endpoint, false, $context);
        restore_error_handler();

        $statusCode = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $hdr, $m)) {
                    $statusCode = (int) $m[1];
                    break;
                }
            }
        }

        return [$statusCode, $rawBody, $lastErr];
    }
}
