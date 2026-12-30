<?php

/**
 * Loads environment variables from a .env file without overwriting
 * existing environment variables (e.g., Render / Docker env vars).
 */
if (!function_exists('load_env')) {
    function load_env(string $path): void
    {
        if (!is_file($path)) {
            return;
        }

        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            if (str_starts_with($trimmed, 'export ')) {
                $trimmed = trim(substr($trimmed, 7));
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $name = trim(substr($trimmed, 0, $eqPos));
            $value = trim(substr($trimmed, $eqPos + 1));

            if ($name === '') {
                continue;
            }

            // Strip matching surrounding quotes
            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                } else {
                    // Remove inline comment for unquoted values
                    $commentPos = strpos($value, ' #');
                    if ($commentPos !== false) {
                        $value = trim(substr($value, 0, $commentPos));
                    }
                }
            }

            // Do not overwrite already-defined environment variables (Render / OS / container)
            $existing = getenv($name);
            if ($existing !== false && $existing !== '') {
                continue;
            }
            if (isset($_ENV[$name]) && $_ENV[$name] !== '') {
                continue;
            }
            if (isset($_SERVER[$name]) && $_SERVER[$name] !== '') {
                continue;
            }

            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

if (!function_exists('env_get')) {
    /**
     * Retrieves the first non-empty environment variable among candidate keys.
     *
     * @param string|array $keys
     * @param mixed $default
     * @return mixed
     */
    function env_get($keys, $default = null)
    {
        $candidates = is_array($keys) ? $keys : [$keys];
        foreach ($candidates as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return $_SERVER[$key];
            }
        }
        return $default;
    }
}

if (!function_exists('cf_env_config')) {
    /**
     * Returns Cloudflare D1 configuration supporting both CF_* and CLOUDFLARE_* names.
     */
    function cf_env_config(): array
    {
        return [
            'account_id' => (string) env_get(['CF_ACCOUNT_ID', 'CLOUDFLARE_ACCOUNT_ID'], ''),
            'api_token' => (string) env_get(['CF_API_TOKEN', 'CLOUDFLARE_API_TOKEN'], ''),
            'database_id' => (string) env_get(['CF_D1_DATABASE_ID', 'CLOUDFLARE_D1_DATABASE_ID'], ''),
        ];
    }
}

// Auto-load project root .env once
load_env(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');
