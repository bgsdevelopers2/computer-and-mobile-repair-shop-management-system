<?php

require_once __DIR__ . '/../config.php';

class Users extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function save_users(): int
    {
        require_staff_auth(false);

        $currentId = (int) ($this->settings->userdata('id') ?? 0);
        $isAdmin = is_authenticated_admin();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $firstname = trim((string) ($_POST['firstname'] ?? ''));
        $middlename = trim((string) ($_POST['middlename'] ?? ''));
        $lastname = trim((string) ($_POST['lastname'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Only administrators can create users, edit other users, or assign roles
        if ($id === 0 || $id !== $currentId) {
            if (!$isAdmin) {
                http_response_code(403);
                return 2;
            }
        }

        if ($firstname === '' || $lastname === '' || $username === '') {
            return 2;
        }

        // Check duplicate username
        if ($id > 0) {
            $chk = (int) $this->fetchValue('SELECT COUNT(*) FROM users WHERE username = ? AND id != ?', [$username, $id], 0);
        } else {
            $chk = (int) $this->fetchValue('SELECT COUNT(*) FROM users WHERE username = ?', [$username], 0);
        }
        if ($chk > 0) {
            return 3;
        }

        $type = $isAdmin && isset($_POST['type']) && in_array((int) $_POST['type'], [1, 2], true)
            ? (int) $_POST['type']
            : (int) ($this->settings->userdata('type') ?? 2);

        $status = $isAdmin && isset($_POST['status']) && in_array((int) $_POST['status'], [0, 1], true)
            ? (int) $_POST['status']
            : 1;

        if ($id === 0) {
            if ($password === '') {
                return 2;
            }
            $pwHash = password_hash($password, PASSWORD_BCRYPT);
            $newId = $this->insert(
                "INSERT INTO users (firstname, middlename, lastname, username, password, type, status, date_added) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'))",
                [$firstname, $middlename, $lastname, $username, $pwHash, $type, $status]
            );
            if ($newId <= 0) {
                return 2;
            }
            $id = $newId;
            $this->settings->set_flashdata('success', 'User Details successfully saved.');
        } else {
            if ($isAdmin) {
                if ($password !== '') {
                    $pwHash = password_hash($password, PASSWORD_BCRYPT);
                    $ok = $this->execute(
                        "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, password = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                        [$firstname, $middlename, $lastname, $username, $pwHash, $type, $id]
                    );
                } else {
                    $ok = $this->execute(
                        "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                        [$firstname, $middlename, $lastname, $username, $type, $id]
                    );
                }
            } else {
                // Staff editing own profile cannot escalate role/type
                if ($password !== '') {
                    $pwHash = password_hash($password, PASSWORD_BCRYPT);
                    $ok = $this->execute(
                        "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, password = ?, date_updated = datetime('now') WHERE id = ?",
                        [$firstname, $middlename, $lastname, $username, $pwHash, $id]
                    );
                } else {
                    $ok = $this->execute(
                        "UPDATE users SET firstname = ?, middlename = ?, lastname = ?, username = ?, date_updated = datetime('now') WHERE id = ?",
                        [$firstname, $middlename, $lastname, $username, $id]
                    );
                }
            }

            if (!$ok) {
                return 2;
            }

            $this->settings->set_flashdata('success', 'User Details successfully updated.');
            if ($id === $currentId) {
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('middlename', $middlename);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
                if ($isAdmin) {
                    $this->settings->set_userdata('type', $type);
                }
            }
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $check = validate_uploaded_image($_FILES['img']);
            if ($check['ok']) {
                $uploadDir = base_app . 'uploads';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $fname = 'uploads/avatar-' . $id . '.png';
                $dirPath = base_app . $fname;
                if ($this->resizeAvatarPng($_FILES['img']['tmp_name'], $check['mime'], $dirPath)) {
                    $avatarVal = $fname . '?v=' . time();
                    $this->execute("UPDATE users SET avatar = ?, date_updated = datetime('now') WHERE id = ?", [$avatarVal, $id]);
                    if ($id === $currentId) {
                        $this->settings->set_userdata('avatar', $avatarVal);
                    }
                }
            }
        }

        return 1;
    }

    private function resizeAvatarPng(string $tmpPath, string $mime, string $destPath): bool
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
        $tImage = imagecreatetruecolor(200, 200);
        imagealphablending($tImage, false);
        imagesavealpha($tImage, true);
        imagecopyresampled($tImage, $gdImg, 0, 0, 0, 0, 200, 200, $width, $height);
        if (is_file($destPath)) {
            @unlink($destPath);
        }
        $saved = imagepng($tImage, $destPath);
        imagedestroy($gdImg);
        imagedestroy($tImage);
        return (bool) $saved;
    }

    public function delete_users(): string
    {
        require_admin_role(true);

        $id = (int) ($_POST['id'] ?? 0);
        $currentId = (int) ($this->settings->userdata('id') ?? 0);

        if ($id <= 1 || $id === $currentId) {
            return json_encode(['status' => 'failed', 'msg' => 'Cannot delete primary administrator or currently logged-in user.']);
        }

        $row = $this->fetchOne('SELECT avatar FROM users WHERE id = ?', [$id]);
        $ok = $this->execute('DELETE FROM users WHERE id = ?', [$id]);
        if ($ok) {
            if ($row && !empty($row['avatar'])) {
                $avatarPath = explode('?', (string) $row['avatar'])[0];
                if ($avatarPath !== '' && !in_array($avatarPath, ['uploads/avatar-1.png', 'uploads/avatar-2.png'], true) && is_file(base_app . $avatarPath)) {
                    @unlink(base_app . $avatarPath);
                }
            }
            $this->settings->set_flashdata('success', 'User Details successfully deleted.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed']);
    }

    public function verify_user(): string
    {
        require_admin_role(true);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid user ID.']);
        }

        $ok = $this->execute("UPDATE users SET status = 1, date_updated = datetime('now') WHERE id = ?", [$id]);
        if ($ok) {
            $this->settings->set_flashdata('success', 'User Account has been verified successfully.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed']);
    }
}

$users = new Users();
$action = !isset($_GET['f']) ? 'none' : strtolower((string) $_GET['f']);
switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        header('Content-Type: application/json; charset=utf-8');
        echo $users->delete_users();
        break;
    case 'verify_user':
        header('Content-Type: application/json; charset=utf-8');
        echo $users->verify_user();
        break;
    default:
        http_response_code(400);
        echo json_encode(['status' => 'failed', 'msg' => 'Invalid action']);
        break;
}
