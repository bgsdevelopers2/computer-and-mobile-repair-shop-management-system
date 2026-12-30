<?php

if (!class_exists('DBConnection')) {
    require_once __DIR__ . '/../config.php';
}

class SystemSettings extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_connection(): bool
    {
        return $this->ping();
    }

    public function load_system_info(): void
    {
        $rows = $this->fetchAll('SELECT meta_field, meta_value FROM system_info');
        foreach ($rows as $row) {
            $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
        }
    }

    public function update_system_info(): bool
    {
        $rows = $this->fetchAll('SELECT meta_field, meta_value FROM system_info');
        $_SESSION['system_info'] = [];
        foreach ($rows as $row) {
            $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
        }
        return true;
    }

    private function upsertMeta(string $field, string $value): bool
    {
        return $this->execute(
            'INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) '
            . 'ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value',
            [$field, $value]
        );
    }

    public function update_settings_info()
    {
        require_admin_role(true);

        $allowedFields = ['name', 'short_name', 'email', 'contact', 'from_time', 'to_time', 'address'];
        foreach ($_POST as $key => $value) {
            if (in_array($key, $allowedFields, true) && !is_array($value)) {
                $this->upsertMeta($key, trim((string) $value));
            }
        }

        if (isset($_POST['content']) && is_array($_POST['content'])) {
            $allowedContent = ['welcome', 'about_us'];
            foreach ($_POST['content'] as $k => $v) {
                if (in_array($k, $allowedContent, true) && is_string($v)) {
                    $cleanHtml = sanitize_rich_html($v);
                    $this->upsertMeta('content_' . $k, $cleanHtml);
                    @file_put_contents(base_app . $k . '.html', $cleanHtml);
                }
            }
        }

        $uploadDir = base_app . 'uploads';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $check = validate_uploaded_image($_FILES['img']);
            if ($check['ok']) {
                $fname = 'uploads/logo-' . time() . '.png';
                $dirPath = base_app . $fname;
                if ($this->resizeAndSavePng($_FILES['img']['tmp_name'], $check['mime'], $dirPath, 200, 200)) {
                    $oldLogo = (string) ($this->info('logo') ?: '');
                    $this->upsertMeta('logo', $fname);
                    if ($oldLogo !== '' && $oldLogo !== 'uploads/logo-default.png' && is_file(base_app . $oldLogo)) {
                        @unlink(base_app . $oldLogo);
                    }
                }
            }
        }

        if (isset($_FILES['cover']) && !empty($_FILES['cover']['tmp_name'])) {
            $check = validate_uploaded_image($_FILES['cover']);
            if ($check['ok']) {
                $fname = 'uploads/cover-' . time() . '.png';
                $dirPath = base_app . $fname;
                if ($this->resizeAndSavePng($_FILES['cover']['tmp_name'], $check['mime'], $dirPath, 1280, 720)) {
                    $oldCover = (string) ($this->info('cover') ?: '');
                    $this->upsertMeta('cover', $fname);
                    if ($oldCover !== '' && $oldCover !== 'uploads/cover-default.png' && is_file(base_app . $oldCover)) {
                        @unlink(base_app . $oldCover);
                    }
                }
            }
        }

        $update = $this->update_system_info();
        $flash = $this->set_flashdata('success', 'System Info Successfully Updated.');
        return ($update && $flash) ? 1 : 0;
    }

    private function resizeAndSavePng(string $tmpPath, string $mime, string $destPath, int $newWidth, int $newHeight): bool
    {
        if (!function_exists('imagecreatetruecolor')) {
            return @move_uploaded_file($tmpPath, $destPath);
        }

        $size = @getimagesize($tmpPath);
        if ($size === false) {
            return false;
        }
        [$width, $height] = $size;

        $gdImg = ($mime === 'image/png') ? @imagecreatefrompng($tmpPath) : @imagecreatefromjpeg($tmpPath);
        if (!$gdImg) {
            return false;
        }

        $tImage = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($tImage, false);
        imagesavealpha($tImage, true);
        imagecopyresampled($tImage, $gdImg, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        if (is_file($destPath)) {
            @unlink($destPath);
        }
        $saved = imagepng($tImage, $destPath);
        imagedestroy($gdImg);
        imagedestroy($tImage);
        return (bool) $saved;
    }

    public function set_userdata($field = '', $value = ''): void
    {
        if ($field !== '' && $value !== null) {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    public function userdata($field = '')
    {
        if (!empty($field) && is_string($field)) {
            return $_SESSION['userdata'][$field] ?? null;
        }
        return false;
    }

    public function set_flashdata($flash = '', $value = ''): bool
    {
        if (!empty($flash) && !empty($value)) {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    public function chk_flashdata($flash = ''): bool
    {
        return isset($_SESSION['flashdata'][$flash]);
    }

    public function flashdata($flash = '')
    {
        if (!empty($flash) && isset($_SESSION['flashdata'][$flash])) {
            $tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $tmp;
        }
        return false;
    }

    public function sess_des(): bool
    {
        if (isset($_SESSION['userdata'])) {
            unset($_SESSION['userdata']);
        }
        return true;
    }

    public function info($field = '')
    {
        if (!empty($field) && is_string($field)) {
            return $_SESSION['system_info'][$field] ?? false;
        }
        return false;
    }

    public function set_info($field = '', $value = ''): void
    {
        if (!empty($field) && $value !== null) {
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'SystemSettings.php') {
    $action = !isset($_GET['f']) ? 'none' : strtolower((string) $_GET['f']);
    switch ($action) {
        case 'update_settings':
            echo $_settings->update_settings_info();
            break;
        default:
            http_response_code(400);
            echo json_encode(['status' => 'failed', 'msg' => 'Invalid action']);
            break;
    }
}
