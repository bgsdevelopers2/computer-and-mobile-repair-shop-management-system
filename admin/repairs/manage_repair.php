<?php
$service_list = [];
$material_list = [];

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $res = $conn->fetchOne('SELECT * FROM repair_list WHERE id = ? LIMIT 1', [(int) $_GET['id']]);
    if ($res) {
        $id = (int) $res['id'];
        $code = (string) $res['code'];
        $client_id = (int) $res['client_id'];
        $remarks = (string) ($res['remarks'] ?? '');
        $total_amount = (float) ($res['total_amount'] ?? 0);
        $payment_status = (int) ($res['payment_status'] ?? 0);
        $status = (int) ($res['status'] ?? 0);

        $service_list = $conn->fetchAll(
            'SELECT rs.*, s.service FROM repair_services rs INNER JOIN service_list s ON rs.service_id = s.id WHERE rs.repair_id = ?',
            [$id]
        );
        $material_list = $conn->fetchAll(
            'SELECT * FROM repair_materials WHERE repair_id = ?',
            [$id]
        );
    }
}
?>
<div class="content py-3">
    <div class="container-fluid">
        <div class="card card-outline card-info rounded-0 shadow">
            <div class="card-header rounded-0">
                <h4 class="card-title"><?= isset($code) ? 'Update Repair Details' : 'Add New Repair' ?></h4>
            </div>
            <div class="card-body rounded-0">
                <div class="container-fluid">
                    <form action="" id="entry-form">
                        <input type="hidden" name="id" value="<?= isset($id) ? (int) $id : '' ?>">
                        <fieldset>
                            <div class="row">
                                <div class="form-group col-md-8">
                                    <select name="client_id" id="client_id" class="form-control form-control-sm form-control-border select2" data-placeholder="Please Select Client Here" required>
                                        <option value="" disabled <?= !isset($client_id) ? 'selected' : '' ?>></option>
                                        <?php
                                        $clients = $conn->fetchAll(
                                            "SELECT *, (lastname || ', ' || firstname || CASE WHEN COALESCE(middlename, '') != '' THEN ' ' || middlename ELSE '' END) AS name "
                                            . 'FROM client_list ORDER BY lastname ASC, firstname ASC'
                                        );
                                        foreach ($clients as $row):
                                            if ((int) $row['delete_flag'] === 1 && (!isset($client_id) || $client_id !== (int) $row['id'])) {
                                                continue;
                                            }
                                        ?>
                                            <option value="<?= (int) $row['id'] ?>" <?= isset($client_id) && $client_id === (int) $row['id'] ? 'selected' : '' ?>><?= e($row['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted px-4">Client Name</small>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <fieldset>
                                        <legend class="text-muted border-bottom">Services</legend>
                                        <div class="row">
                                            <div class="form-group col-md-9">
                                                <select id="service" class="form-control form-control-sm form-control-border select2" data-placeholder="Please Select Service Here">
                                                    <option value="" disabled selected></option>
                                                    <?php
                                                    $service_arr = [];
                                                    $services = $conn->fetchAll('SELECT * FROM service_list ORDER BY service ASC');
                                                    foreach ($services as $row):
                                                        $service_arr[$row['id']] = $row;
                                                        if ((int) $row['delete_flag'] === 1) {
                                                            continue;
                                                        }
                                                    ?>
                                                        <option value="<?= (int) $row['id'] ?>"><?= e($row['service']) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <small class="text-muted px-4">Service</small>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" id="cost" class="form-control form-control-sm form-control-border text-right" value="0.00" disabled>
                                                <small class="text-muted px-4">Fee</small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <button class="btn btn-flat btn-primary btn-sm" type="button" id="add_service"><i class="fa fa-plus"></i> Add to List</button>
                                            </div>
                                        </div>
                                        <table class="table table-stripped table-bordered" data-placeholder="true" id="service_list">
                                            <colgroup>
                                                <col width="10%">
                                                <col width="65%">
                                                <col width="25%">
                                            </colgroup>
                                            <thead>
                                                <tr class="bg-gradient-dark text-light">
                                                    <th class="text-center py-1"></th>
                                                    <th class="text-center py-1">Service</th>
                                                    <th class="text-center py-1">Fee</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </fieldset>
                                </div>
                                <div class="col-md-6">
                                    <fieldset>
                                        <legend class="text-muted border-bottom">Materials</legend>
                                        <div class="row">
                                            <div class="form-group col-md-9">
                                                <input type="text" id="material" class="form-control form-control-sm form-control-border" placeholder="e.g. Replacement Screen">
                                                <small class="text-muted px-4">Material Name</small>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="number" step="any" min="0" id="mcost" class="form-control form-control-sm form-control-border text-right" value="0.00">
                                                <small class="text-muted px-4">Cost</small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <button class="btn btn-flat btn-primary btn-sm" type="button" id="add_material"><i class="fa fa-plus"></i> Add to List</button>
                                            </div>
                                        </div>
                                        <table class="table table-stripped table-bordered" data-placeholder="true" id="material_list">
                                            <colgroup>
                                                <col width="10%">
                                                <col width="65%">
                                                <col width="25%">
                                            </colgroup>
                                            <thead>
                                                <tr class="bg-gradient-dark text-light">
                                                    <th class="text-center py-1"></th>
                                                    <th class="text-center py-1">Material Name</th>
                                                    <th class="text-center py-1">Cost</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="form-group col-md-12">
                                    <input type="hidden" name="total_amount" value="0">
                                    <h3><b>Total Payable Amount: <span id="total_amount" class="pl-3">0.00</span></b></h3>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-12 col-md-8 col-lg-7">
                                    <small class="text-muted px-4">Remarks</small>
                                    <textarea name="remarks" id="remarks" rows="3" class="form-control form-control-sm rounded-0"><?= e($remarks ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <select name="payment_status" id="payment_status" class="form-control form-control-sm form-control-border" required>
                                        <option value="0" <?= isset($payment_status) && $payment_status === 0 ? 'selected' : '' ?>>Unpaid</option>
                                        <option value="1" <?= isset($payment_status) && $payment_status === 1 ? 'selected' : '' ?>>Paid</option>
                                    </select>
                                    <small class="text-muted px-4">Payment Status</small>
                                </div>
                                <div class="form-group col-md-4">
                                    <select name="status" id="status" class="form-control form-control-sm form-control-border" required>
                                        <option value="0" <?= isset($status) && $status === 0 ? 'selected' : '' ?>>Pending</option>
                                        <option value="1" <?= isset($status) && $status === 1 ? 'selected' : '' ?>>Approved</option>
                                        <option value="2" <?= isset($status) && $status === 2 ? 'selected' : '' ?>>In-progress</option>
                                        <option value="3" <?= isset($status) && $status === 3 ? 'selected' : '' ?>>Checking</option>
                                        <option value="4" <?= isset($status) && $status === 4 ? 'selected' : '' ?>>Done</option>
                                        <option value="5" <?= isset($status) && $status === 5 ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                    <small class="text-muted px-4">Status</small>
                                </div>
                            </div>
                        </fieldset>

                        <hr class="bg-navy">
                        <center>
                            <button class="btn btn-sm bg-primary btn-flat mx-2 col-3" type="submit">Save</button>
                            <?php if (isset($id)): ?>
                                <a class="btn btn-sm btn-light border btn-flat mx-2 col-3" href="./?page=repairs/view_details&id=<?= (int) $id ?>">Cancel</a>
                            <?php else: ?>
                                <a class="btn btn-sm btn-light border btn-flat mx-2 col-3" href="./?page=repairs">Cancel</a>
                            <?php endif; ?>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var service_list = <?= json_encode($service_list, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    var material_list = <?= json_encode($material_list, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    var services = <?= json_encode($service_arr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    function submit_entry(){
        var _this = $("#entry-form");
        $('.pop-msg').remove();
        var el = $('<div>');
        el.addClass("pop-msg alert").hide();
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=save_repair",
            data: new FormData($("#entry-form")[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            dataType: 'json',
            error: function(err){
                console.log(err);
                alert_toast("An error occurred", 'error');
                end_loader();
            },
            success: function(resp){
                if (resp.status === 'success') {
                    location.href = "./?page=repairs/view_details&id=" + resp.id;
                } else if (!!resp.msg) {
                    el.addClass("alert-danger").text(resp.msg);
                    _this.prepend(el);
                } else {
                    el.addClass("alert-danger").text("An error occurred due to unknown reason.");
                    _this.prepend(el);
                }
                el.show('slow');
                $('html, body').animate({scrollTop:0}, 'fast');
                end_loader();
            }
        });
    }

    function calc_total(){
        var total = 0;
        $('#service_list tbody tr').each(function(){
            var costText = $(this).find('td:nth-child(3)').text().trim().replace(/,/gi, '');
            var costVal = parseFloat(costText);
            if (!isNaN(costVal)) total += costVal;
        });
        $('#material_list tbody tr').each(function(){
            var costText = $(this).find('td:nth-child(3)').text().trim().replace(/,/gi, '');
            var costVal = parseFloat(costText);
            if (!isNaN(costVal)) total += costVal;
        });
        $('#total_amount').text(parseFloat(total).toLocaleString('en-US', {style: "decimal", maximumFractionDigits: 2, minimumFractionDigits: 2}));
        $('input[name="total_amount"]').val(parseFloat(total).toFixed(2));
    }

    function add_service(id, fee){
        if (!!services[id]) {
            var resolvedFee = (fee === undefined || fee === '') ? parseFloat(services[id].cost) : parseFloat(fee);
            if (isNaN(resolvedFee) || resolvedFee < 0) resolvedFee = 0;

            var tr = $('<tr>').attr('data-id', id);
            var tdAction = $('<td class="px-2 py-1 text-center">');
            tdAction.append($('<input type="hidden" name="service_id[]">').val(id));
            tdAction.append($('<input type="hidden" name="fee[]">').val(resolvedFee));
            var removeBtn = $('<button type="button" class="btn btn-remove btn-rounded btn-sm btn-danger"><i class="fa fa-trash"></i></button>');
            removeBtn.click(function(){
                tr.remove();
                calc_total();
            });
            tdAction.append(removeBtn);

            var tdName = $('<td class="px-2 py-1">').text(services[id].service);
            var tdFee = $('<td class="px-2 py-1 text-right">').text(resolvedFee.toLocaleString('en-US', {style: 'decimal', maximumFractionDigits: 2, minimumFractionDigits: 2}));

            tr.append(tdAction, tdName, tdFee);
            $('#service_list tbody').append(tr);
            $('#service').val('').trigger('change');
            $('#cost').val('0.00');
            calc_total();
        }
    }

    function add_material(material, cost){
        var matName = String(material || '').trim();
        var costVal = parseFloat(cost);
        if (matName === '' || isNaN(costVal) || costVal < 0) return;

        var tr = $('<tr>');
        var tdAction = $('<td class="px-2 py-1 text-center">');
        tdAction.append($('<input type="hidden" name="material[]">').val(matName));
        tdAction.append($('<input type="hidden" name="mcost[]">').val(costVal));
        var removeBtn = $('<button type="button" class="btn btn-remove btn-rounded btn-sm btn-danger"><i class="fa fa-trash"></i></button>');
        removeBtn.click(function(){
            tr.remove();
            calc_total();
        });
        tdAction.append(removeBtn);

        var tdName = $('<td class="px-2 py-1">').text(matName);
        var tdCost = $('<td class="px-2 py-1 text-right">').text(costVal.toLocaleString('en-US', {style: 'decimal', maximumFractionDigits: 2, minimumFractionDigits: 2}));

        tr.append(tdAction, tdName, tdCost);
        $('#material_list tbody').append(tr);
        $('#material').val('');
        $('#mcost').val('0.00');
        $('#material').focus();
        calc_total();
    }

    $(function(){
        if (Array.isArray(service_list) && service_list.length > 0) {
            service_list.forEach(function(item){
                add_service(item.service_id, item.fee);
            });
        }
        if (Array.isArray(material_list) && material_list.length > 0) {
            material_list.forEach(function(item){
                add_material(item.material, item.cost);
            });
        }
        $('#service').change(function(){
            var id = $(this).val();
            if (!!services[id]) {
                $('#cost').val(parseFloat(services[id].cost).toLocaleString('en-US', {style: 'decimal', maximumFractionDigits: 2, minimumFractionDigits: 2}));
            } else {
                $('#cost').val('0.00');
            }
        });
        $('#add_service').click(function(){
            var id = $('#service').val();
            if (!id) {
                alert_toast("Please select a service first.", 'warning');
                return false;
            }
            if ($('#service_list tbody tr[data-id="' + id + '"]').length > 0) {
                alert_toast("Service already listed.", 'warning');
                return false;
            }
            add_service(id);
        });
        $('#add_material').click(function(){
            var material = $('#material').val().trim();
            var cost = $('#mcost').val();
            if (material === '') {
                alert_toast("Please enter a material name.", 'warning');
                return false;
            }
            add_material(material, cost);
        });
        $('.select2').each(function(){
            var _this = $(this);
            _this.select2({
                placeholder: _this.attr('data-placeholder') || 'Please Select Here',
                width: '100%'
            });
        });
        $('#entry-form').submit(function(e){
            e.preventDefault();
            _conf("Please make sure that you have reviewed the form before you continue to save the entry details.", "submit_entry", []);
        });
    });
</script>
