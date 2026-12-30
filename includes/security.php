<?php

/**
 * Security helpers: proxy-aware HTTPS detection, hardened session cookies,
 * XSS output escaping, strict page allowlisting, role-based authorization,
 * and uploaded image validation.
 */

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $proto = strtolower(trim(explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO'])[0]));
            if ($proto === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }
}

if (!function_exists('init_secure_session')) {
    function init_secure_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        $secure = is_https_request();
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('e')) {
    /**
     * Escapes output safely for HTML context.
     */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('sanitize_rich_html')) {
    /**
     * Strips dangerous scripts, event handlers, and javascript: URIs from admin rich-text HTML.
     */
    function sanitize_rich_html(string $html): string
    {
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html) ?? '';
        $html = preg_replace('#<iframe\b[^>]*>.*?</iframe>#is', '', $html) ?? '';
        $html = preg_replace('#<object\b[^>]*>.*?</object>#is', '', $html) ?? '';
        $html = preg_replace('#<embed\b[^>]*>#is', '', $html) ?? '';
        $html = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? '';
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1=$2#$2', $html) ?? '';
        return $html;
    }
}

if (!function_exists('is_authenticated_staff')) {
    function is_authenticated_staff(): bool
    {
        return isset($_SESSION['userdata']['id'], $_SESSION['userdata']['login_type'])
            && (int) $_SESSION['userdata']['id'] > 0
            && (int) $_SESSION['userdata']['login_type'] === 1
            && in_array((int) ($_SESSION['userdata']['type'] ?? 0), [1, 2], true);
    }
}

if (!function_exists('is_authenticated_admin')) {
    function is_authenticated_admin(): bool
    {
        return is_authenticated_staff() && (int) ($_SESSION['userdata']['type'] ?? 0) === 1;
    }
}

if (!function_exists('require_staff_auth')) {
    /**
     * Enforces authenticated admin/staff session.
     */
    function require_staff_auth(bool $jsonResponse = false): void
    {
        if (is_authenticated_staff()) {
            return;
        }

        if ($jsonResponse) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'failed', 'msg' => 'Unauthorized. Please log in.']);
            exit;
        }

        $loginUrl = defined('base_url') ? base_url . 'admin/login.php' : '/admin/login.php';
        if (!headers_sent()) {
            header('Location: ' . $loginUrl);
        } else {
            echo '<script>location.replace(' . json_encode($loginUrl) . ');</script>';
        }
        exit;
    }
}

if (!function_exists('require_admin_role')) {
    /**
     * Enforces Administrator role (type === 1).
     */
    function require_admin_role(bool $jsonResponse = false): void
    {
        require_staff_auth($jsonResponse);
        if (is_authenticated_admin()) {
            return;
        }

        if ($jsonResponse) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'failed', 'msg' => 'Forbidden. Administrator access required.']);
            exit;
        }

        http_response_code(403);
        echo '<div class="alert alert-danger m-3">Access Denied: Administrator privileges are required.</div>';
        exit;
    }
}

if (!function_exists('resolve_allowed_page')) {
    /**
     * Strictly resolves ?page= against an explicit allowlist to prevent LFI/path traversal.
     */
    function resolve_allowed_page(?string $requested, array $allowlist, string $default = 'home'): ?string
    {
        $page = trim((string) ($requested ?? ''));
        if ($page === '') {
            $page = $default;
        }
        $page = trim($page, '/');
        if (!array_key_exists($page, $allowlist)) {
            return null;
        }
        return $allowlist[$page];
    }
}

if (!function_exists('validate_uploaded_image')) {
    /**
     * Validates an uploaded image file before processing with GD.
     *
     * @return array{ok: bool, mime?: string, error?: string}
     */
    function validate_uploaded_image(array $file, int $maxBytes = 5242880): array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'File upload failed.'];
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'error' => 'Invalid uploaded file.'];
        }
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
            return ['ok' => false, 'error' => 'Image file size must be under 5 MB.'];
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = (string) finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
            }
        } elseif (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($file['tmp_name']);
        }

        $allowed = ['image/png', 'image/jpeg'];
        if (!in_array($mime, $allowed, true)) {
            return ['ok' => false, 'error' => 'Only PNG and JPEG images are allowed.'];
        }

        $imgInfo = @getimagesize($file['tmp_name']);
        if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
        }

        return ['ok' => true, 'mime' => $mime];
    }
}
