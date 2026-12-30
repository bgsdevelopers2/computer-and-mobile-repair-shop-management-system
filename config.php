<?php

ob_start();

require_once __DIR__ . '/initialize.php';

$tz = (string) env_get('APP_TIMEZONE', 'Asia/Manila');
ini_set('date.timezone', $tz);
date_default_timezone_set($tz);

init_secure_session();

require_once __DIR__ . '/classes/DBConnection.php';
require_once __DIR__ . '/classes/SystemSettings.php';

$db = new DBConnection();
$conn = $db;

if (!function_exists('redirect')) {
    function redirect(string $url = ''): void
    {
        if ($url === '') {
            return;
        }
        $target = (preg_match('#^https?://#i', $url)) ? $url : base_url . ltrim($url, '/');
        if (!headers_sent()) {
            header('Location: ' . $target);
        } else {
            echo '<script>location.href=' . json_encode($target) . ';</script>';
        }
        exit;
    }
}

if (!function_exists('validate_image')) {
    function validate_image(?string $file): string
    {
        if (!empty($file)) {
            $ex = explode('?', $file, 2);
            $relPath = ltrim(str_replace('\\', '/', $ex[0]), '/');
            $param = isset($ex[1]) ? '?' . preg_replace('/[^a-zA-Z0-9_\-=&]/', '', $ex[1]) : '';
            if (strpos($relPath, '..') === false && is_file(base_app . $relPath)) {
                return base_url . $relPath . $param;
            }
        }
        return base_url . 'dist/img/no-image-available.png';
    }
}

if (!function_exists('isMobileDevice')) {
    function isMobileDevice(): bool
    {
        $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
        $aMobileUA = [
            '/iphone/i',
            '/ipod/i',
            '/ipad/i',
            '/android/i',
            '/blackberry/i',
            '/webos/i',
        ];
        foreach ($aMobileUA as $pattern) {
            if (preg_match($pattern, $ua)) {
                return true;
            }
        }
        return false;
    }
}
