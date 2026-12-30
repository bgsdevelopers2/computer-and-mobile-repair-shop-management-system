<?php

require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/security.php';

if (!defined('base_app')) {
    define('base_app', rtrim(str_replace('\\', '/', __DIR__), '/') . '/');
}

if (!defined('base_url')) {
    $configuredBaseUrl = env_get('BASE_URL');
    if (is_string($configuredBaseUrl) && $configuredBaseUrl !== '') {
        define('base_url', rtrim($configuredBaseUrl, '/') . '/');
    } else {
        $scheme = is_https_request() ? 'https' : 'http';
        $host = !empty($_SERVER['HTTP_X_FORWARDED_HOST'])
            ? (string) $_SERVER['HTTP_X_FORWARDED_HOST']
            : (!empty($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost');
        // Take first host if reverse proxy sends comma-separated list
        if (strpos($host, ',') !== false) {
            $host = trim(explode(',', $host)[0]);
        }
        // Sanitize host header characters
        $host = preg_replace('/[^a-zA-Z0-9\.\:\-\[\]]/', '', $host) ?: 'localhost';

        $subPath = '';
        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $docRoot = realpath((string) $_SERVER['DOCUMENT_ROOT']);
            $appRoot = realpath(__DIR__);
            if ($docRoot !== false && $appRoot !== false) {
                $docRootNorm = rtrim(str_replace('\\', '/', $docRoot), '/');
                $appRootNorm = rtrim(str_replace('\\', '/', $appRoot), '/');
                if (stripos($appRootNorm, $docRootNorm) === 0) {
                    $subPath = trim(substr($appRootNorm, strlen($docRootNorm)), '/');
                }
            }
        }
        $prefix = $subPath !== '' ? '/' . $subPath . '/' : '/';
        define('base_url', $scheme . '://' . $host . $prefix);
    }
}
