<?php
require_once __DIR__ . '/../../config.php';
require_staff_auth(false);

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $res = $conn->fetchOne('SELECT * FROM message_list WHERE id = ? LIMIT 1', [(int) $_GET['id']]);
    if ($res) {
        $id = (int) $res['id'];
        $fullname = (string) $res['fullname'];
        $email = (string) $res['email'];
        $contact = (string) $res['contact'];
        $message = (string) $res['message'];
        $status = (int) $res['status'];
        if ($status !== 1) {
            $conn->execute('UPDATE message_list SET status = 1 WHERE id = ?', [$id]);
        }
    }
}
?>
<style>
    #uni_modal .modal-footer{
        display:none !important;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <dl>
                <dt class="text-primary">Inquirer</dt>
                <dd class="pl-4"><?= e($fullname ?? '') ?></dd>
                <dt class="text-primary">Email</dt>
                <dd class="pl-4"><?= e($email ?? '') ?></dd>
                <dt class="text-primary">Contact #</dt>
                <dd class="pl-4"><?= e($contact ?? '') ?></dd>
                <dt class="text-primary">Message</dt>
                <dd class="pl-4"><?= nl2br(e($message ?? '')) ?></dd>
            </dl>
        </div>
    </div>
    <div class="row">
        <div class="col-12 text-right">
            <button class="btn btn-flat btn-sm btn-dark" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
        </div>
    </div>
</div>
