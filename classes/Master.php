<?php

require_once __DIR__ . '/../config.php';

class Master extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function save_message(): string
    {
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            require_staff_auth(true);
        }

        $fullname = trim((string) ($_POST['fullname'] ?? ''));
        $contact = trim((string) ($_POST['contact'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($fullname === '' || $contact === '' || $email === '' || $message === '') {
            return json_encode(['status' => 'failed', 'msg' => 'All fields are required.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return json_encode(['status' => 'failed', 'msg' => 'Please enter a valid email address.']);
        }

        if ($id === 0) {
            $newId = $this->insert(
                "INSERT INTO message_list (fullname, contact, email, message, status, date_created) VALUES (?, ?, ?, ?, 0, datetime('now'))",
                [$fullname, $contact, $email, $message]
            );
            if ($newId > 0) {
                $msg = 'Your message has been successfully sent.';
                $this->settings->set_flashdata('pop_msg', $msg);
                return json_encode(['status' => 'success', 'id' => $newId, 'msg' => $msg]);
            }
        } else {
            $status = isset($_POST['status']) && in_array((int) $_POST['status'], [0, 1], true) ? (int) $_POST['status'] : 0;
            $ok = $this->execute(
                'UPDATE message_list SET fullname = ?, contact = ?, email = ?, message = ?, status = ? WHERE id = ?',
                [$fullname, $contact, $email, $message, $status, $id]
            );
            if ($ok) {
                $msg = 'Message details have been updated successfully.';
                $this->settings->set_flashdata('success', $msg);
                return json_encode(['status' => 'success', 'id' => $id, 'msg' => $msg]);
            }
        }

        return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving the message.']);
    }

    public function delete_message(): string
    {
        require_staff_auth(true);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid message ID.']);
        }

        if ($this->execute('DELETE FROM message_list WHERE id = ?', [$id])) {
            $this->settings->set_flashdata('success', 'Message has been deleted successfully.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete message.']);
    }

    public function save_service(): string
    {
        require_admin_role(true);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $service = trim((string) ($_POST['service'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $cost = isset($_POST['cost']) ? (float) $_POST['cost'] : -1;

        if ($service === '' || $description === '' || $cost < 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Please provide valid service details and non-negative cost.']);
        }

        if ($id > 0) {
            $exists = (int) $this->fetchValue(
                'SELECT COUNT(*) FROM service_list WHERE service = ? AND delete_flag = 0 AND id != ?',
                [$service, $id],
                0
            );
        } else {
            $exists = (int) $this->fetchValue(
                'SELECT COUNT(*) FROM service_list WHERE service = ? AND delete_flag = 0',
                [$service],
                0
            );
        }

        if ($exists > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Service already exists.']);
        }

        if ($id === 0) {
            $newId = $this->insert(
                "INSERT INTO service_list (service, description, cost, delete_flag, date_created) VALUES (?, ?, ?, 0, datetime('now'))",
                [$service, $description, $cost]
            );
            if ($newId > 0) {
                $msg = 'Service has been successfully added.';
                $this->settings->set_flashdata('success', $msg);
                return json_encode(['status' => 'success', 'id' => $newId, 'msg' => $msg]);
            }
        } else {
            $ok = $this->execute(
                "UPDATE service_list SET service = ?, description = ?, cost = ?, date_updated = datetime('now') WHERE id = ?",
                [$service, $description, $cost, $id]
            );
            if ($ok) {
                $msg = 'Service has been updated successfully.';
                $this->settings->set_flashdata('success', $msg);
                return json_encode(['status' => 'success', 'id' => $id, 'msg' => $msg]);
            }
        }

        return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving service.']);
    }

    public function delete_service(): string
    {
        require_admin_role(true);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid service ID.']);
        }

        if ($this->execute("UPDATE service_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", [$id])) {
            $this->settings->set_flashdata('success', 'Service has been deleted successfully.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete service.']);
    }

    public function save_client(): string
    {
        require_staff_auth(true);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $firstname = trim((string) ($_POST['firstname'] ?? ''));
        $middlename = trim((string) ($_POST['middlename'] ?? ''));
        $lastname = trim((string) ($_POST['lastname'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $contact = trim((string) ($_POST['contact'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));

        if ($firstname === '' || $lastname === '' || $email === '' || $contact === '' || $address === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Please complete all required client fields.']);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return json_encode(['status' => 'failed', 'msg' => 'Please provide a valid email address.']);
        }

        if ($id > 0) {
            $exists = (int) $this->fetchValue(
                'SELECT COUNT(*) FROM client_list WHERE email = ? AND delete_flag = 0 AND id != ?',
                [$email, $id],
                0
            );
        } else {
            $exists = (int) $this->fetchValue(
                'SELECT COUNT(*) FROM client_list WHERE email = ? AND delete_flag = 0',
                [$email],
                0
            );
        }

        if ($exists > 0) {
            return json_encode(['status' => 'failed', 'msg' => "Client's Email already exists."]);
        }

        if ($id === 0) {
            $newId = $this->insert(
                "INSERT INTO client_list (firstname, middlename, lastname, contact, email, address, delete_flag, date_created) VALUES (?, ?, ?, ?, ?, ?, 0, datetime('now'))",
                [$firstname, $middlename, $lastname, $contact, $email, $address]
            );
            if ($newId > 0) {
                $msg = 'Client has been successfully added.';
                $this->settings->set_flashdata('success', $msg);
                return json_encode(['status' => 'success', 'id' => $newId, 'msg' => $msg]);
            }
        } else {
            $ok = $this->execute(
                "UPDATE client_list SET firstname = ?, middlename = ?, lastname = ?, contact = ?, email = ?, address = ?, date_updated = datetime('now') WHERE id = ?",
                [$firstname, $middlename, $lastname, $contact, $email, $address, $id]
            );
            if ($ok) {
                $msg = 'Client has been updated successfully.';
                $this->settings->set_flashdata('success', $msg);
                return json_encode(['status' => 'success', 'id' => $id, 'msg' => $msg]);
            }
        }

        return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving client.']);
    }

    public function delete_client(): string
    {
        require_staff_auth(true);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid client ID.']);
        }

        if ($this->execute("UPDATE client_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", [$id])) {
            $this->settings->set_flashdata('success', 'Client has been deleted successfully.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete client.']);
    }

    public function save_repair(): string
    {
        require_staff_auth(true);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : 0;
        $clientId = (int) ($_POST['client_id'] ?? 0);
        $remarks = trim((string) ($_POST['remarks'] ?? ''));
        $paymentStatus = isset($_POST['payment_status']) && in_array((int) $_POST['payment_status'], [0, 1], true)
            ? (int) $_POST['payment_status']
            : 0;
        $status = isset($_POST['status']) && in_array((int) $_POST['status'], [0, 1, 2, 3, 4, 5], true)
            ? (int) $_POST['status']
            : 0;

        if ($clientId <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Please select a client.']);
        }

        $clientExists = (int) $this->fetchValue('SELECT COUNT(*) FROM client_list WHERE id = ?', [$clientId], 0);
        if ($clientExists <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Selected client does not exist.']);
        }

        // Parse & validate service and material line items, and compute total server-side
        $serviceIds = isset($_POST['service_id']) && is_array($_POST['service_id']) ? $_POST['service_id'] : [];
        $fees = isset($_POST['fee']) && is_array($_POST['fee']) ? $_POST['fee'] : [];
        $materials = isset($_POST['material']) && is_array($_POST['material']) ? $_POST['material'] : [];
        $mcosts = isset($_POST['mcost']) && is_array($_POST['mcost']) ? $_POST['mcost'] : [];

        $cleanServices = [];
        $computedTotal = 0.0;
        foreach ($serviceIds as $idx => $sidRaw) {
            $sid = (int) $sidRaw;
            if ($sid <= 0) {
                continue;
            }
            $feeVal = max(0.0, (float) ($fees[$idx] ?? 0));
            $cleanServices[] = ['service_id' => $sid, 'fee' => $feeVal];
            $computedTotal += $feeVal;
        }

        $cleanMaterials = [];
        foreach ($materials as $idx => $matRaw) {
            $matName = trim((string) $matRaw);
            if ($matName === '') {
                continue;
            }
            $costVal = max(0.0, (float) ($mcosts[$idx] ?? 0));
            $cleanMaterials[] = ['material' => $matName, 'cost' => $costVal];
            $computedTotal += $costVal;
        }

        $computedTotal = round($computedTotal, 2);

        $isNew = ($id === 0);
        if ($isNew) {
            $prefix = 'RSMS-' . date('Ym');
            $seq = 1;
            $code = '';
            while (true) {
                $candidate = $prefix . sprintf('%04d', $seq);
                $check = (int) $this->fetchValue('SELECT COUNT(*) FROM repair_list WHERE code = ?', [$candidate], 0);
                if ($check <= 0) {
                    $code = $candidate;
                    break;
                }
                $seq++;
            }

            $id = $this->insert(
                "INSERT INTO repair_list (code, client_id, remarks, total_amount, payment_status, status, date_created) VALUES (?, ?, ?, ?, ?, ?, datetime('now'))",
                [$code, $clientId, $remarks, $computedTotal, $paymentStatus, $status]
            );
            if ($id <= 0) {
                return json_encode(['status' => 'failed', 'msg' => 'An error occurred while creating repair entry.']);
            }
        } else {
            $ok = $this->execute(
                "UPDATE repair_list SET client_id = ?, remarks = ?, total_amount = ?, payment_status = ?, status = ?, date_updated = datetime('now') WHERE id = ?",
                [$clientId, $remarks, $computedTotal, $paymentStatus, $status, $id]
            );
            if (!$ok) {
                return json_encode(['status' => 'failed', 'msg' => 'An error occurred while updating repair entry.']);
            }
        }

        $batchStatements = [
            ['sql' => 'DELETE FROM repair_services WHERE repair_id = ?', 'params' => [$id]],
            ['sql' => 'DELETE FROM repair_materials WHERE repair_id = ?', 'params' => [$id]],
        ];

        foreach ($cleanServices as $svc) {
            $batchStatements[] = [
                'sql' => 'INSERT INTO repair_services (repair_id, service_id, fee, status) VALUES (?, ?, ?, 0)',
                'params' => [$id, $svc['service_id'], $svc['fee']],
            ];
        }

        foreach ($cleanMaterials as $mat) {
            $batchStatements[] = [
                'sql' => 'INSERT INTO repair_materials (repair_id, material, cost) VALUES (?, ?, ?)',
                'params' => [$id, $mat['material'], $mat['cost']],
            ];
        }

        if (!$this->batch($batchStatements)) {
            if ($isNew) {
                $this->execute('DELETE FROM repair_list WHERE id = ?', [$id]);
            }
            return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving repair line items.']);
        }

        $msg = $isNew ? 'New Repair Details have been successfully added.' : 'Repair Details have been updated successfully.';
        $this->settings->set_flashdata('success', $msg);

        return json_encode(['status' => 'success', 'id' => $id, 'msg' => $msg]);
    }

    public function delete_repair(): string
    {
        require_staff_auth(true);

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid repair ID.']);
        }

        $ok = $this->batch([
            ['sql' => 'DELETE FROM repair_services WHERE repair_id = ?', 'params' => [$id]],
            ['sql' => 'DELETE FROM repair_materials WHERE repair_id = ?', 'params' => [$id]],
            ['sql' => 'DELETE FROM repair_list WHERE id = ?', 'params' => [$id]],
        ]);

        if ($ok) {
            $this->settings->set_flashdata('success', 'Entry Details have been deleted successfully.');
            return json_encode(['status' => 'success']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete repair entry.']);
    }
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower((string) $_GET['f']);
header('Content-Type: application/json; charset=utf-8');

switch ($action) {
    case 'save_repair':
        echo $Master->save_repair();
        break;
    case 'delete_repair':
        echo $Master->delete_repair();
        break;
    case 'save_message':
        echo $Master->save_message();
        break;
    case 'delete_message':
        echo $Master->delete_message();
        break;
    case 'save_service':
        echo $Master->save_service();
        break;
    case 'delete_service':
        echo $Master->delete_service();
        break;
    case 'save_client':
        echo $Master->save_client();
        break;
    case 'delete_client':
        echo $Master->delete_client();
        break;
    default:
        http_response_code(400);
        echo json_encode(['status' => 'failed', 'msg' => 'Invalid action']);
        break;
}
