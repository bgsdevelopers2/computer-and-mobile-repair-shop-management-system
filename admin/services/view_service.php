<?php
require_once __DIR__ . '/../../config.php';
require_admin_role(false);

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $res = $conn->fetchOne('SELECT * FROM service_list WHERE id = ? LIMIT 1', [(int) $_GET['id']]);
    if ($res) {
        $service = (string) $res['service'];
        $description = (string) $res['description'];
        $cost = (float) $res['cost'];
    }
}
?>
<style>
    #uni_modal .modal-footer{
        display:none !important;
    }
</style>
<div class="container-fluid">
    <dl>
        <dt class="text-muted">Service</dt>
        <dd class="pl-4 fs-4 fw-bold"><?= e($service ?? '') ?></dd>
        <dt class="text-muted">Description</dt>
        <dd class="pl-4">
            <p class=""><small><?= nl2br(e($description ?? '')) ?></small></p>
        </dd>
        <dt class="text-muted">Fee</dt>
        <dd class="pl-4 fs-4 fw-bold"><?= isset($cost) ? number_format($cost, 2) : '0.00' ?></dd>
    </dl>
    <div class="col-12 text-right">
        <button class="btn btn-flat btn-sm btn-dark" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
</div>
