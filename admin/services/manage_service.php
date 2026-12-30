<?php
require_once __DIR__ . '/../../config.php';
require_admin_role(false);

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $res = $conn->fetchOne('SELECT * FROM service_list WHERE id = ? LIMIT 1', [(int) $_GET['id']]);
    if ($res) {
        $id = (int) $res['id'];
        $service = (string) $res['service'];
        $description = (string) $res['description'];
        $cost = (float) $res['cost'];
    }
}
?>
<div class="container-fluid">
    <form action="" id="service-form">
        <input type="hidden" name="id" value="<?= isset($id) ? (int) $id : '' ?>">
        <div class="form-group">
            <label for="service" class="control-label">Service</label>
            <input type="text" name="service" id="service" class="form-control form-control-border" placeholder="Service" value="<?= e($service ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="description" class="control-label">Description</label>
            <textarea rows="3" name="description" id="description" class="form-control form-control-sm rounded-0" placeholder="Write the service description here." required><?= e($description ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="cost" class="control-label">Cost</label>
            <input type="number" step="any" min="0" name="cost" id="cost" class="form-control form-control-border text-right" placeholder="Cost" value="<?= isset($cost) ? e((string) $cost) : '0' ?>" required>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#uni_modal #service-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.pop-msg').remove();
            var el = $('<div>');
                el.addClass("pop-msg alert");
                el.hide();
            start_loader();
            $.ajax({
                url: _base_url_ + "classes/Master.php?f=save_service",
                data: new FormData($(this)[0]),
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
                        location.reload();
                    } else if (!!resp.msg) {
                        el.addClass("alert-danger").text(resp.msg);
                        _this.prepend(el);
                    } else {
                        el.addClass("alert-danger").text("An error occurred due to unknown reason.");
                        _this.prepend(el);
                    }
                    el.show('slow');
                    $('html,body,.modal').animate({scrollTop:0}, 'fast');
                    end_loader();
                }
            });
        });
    });
</script>
