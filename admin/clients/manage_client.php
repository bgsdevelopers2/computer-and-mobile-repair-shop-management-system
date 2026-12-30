<?php
require_once __DIR__ . '/../../config.php';
require_staff_auth(false);

if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $res = $conn->fetchOne('SELECT * FROM client_list WHERE id = ? LIMIT 1', [(int) $_GET['id']]);
    if ($res) {
        $id = (int) $res['id'];
        $firstname = (string) $res['firstname'];
        $middlename = (string) ($res['middlename'] ?? '');
        $lastname = (string) $res['lastname'];
        $email = (string) $res['email'];
        $contact = (string) $res['contact'];
        $address = (string) $res['address'];
    }
}
?>
<style>
    #cimg{
        object-fit:scale-down;
        object-position:center center;
        height:200px;
        width:200px;
    }
</style>
<div class="container-fluid">
    <form action="" id="client-form">
        <input type="hidden" name="id" value="<?= isset($id) ? (int) $id : '' ?>">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="firstname" class="control-label">First Name</label>
                <input type="text" name="firstname" id="firstname" class="form-control form-control-border" placeholder="First Name" value="<?= e($firstname ?? '') ?>" required>
            </div>
            <div class="form-group col-md-6">
                <label for="middlename" class="control-label">Middle Name <em>(optional)</em></label>
                <input type="text" name="middlename" id="middlename" class="form-control form-control-border" placeholder="Middle Name (optional)" value="<?= e($middlename ?? '') ?>">
            </div>
            <div class="form-group col-md-6">
                <label for="lastname" class="control-label">Last Name</label>
                <input type="text" name="lastname" id="lastname" class="form-control form-control-border" placeholder="Last Name" value="<?= e($lastname ?? '') ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-6">
                <label for="email" class="control-label">Email</label>
                <input type="email" name="email" id="email" class="form-control form-control-border" placeholder="Email" value="<?= e($email ?? '') ?>" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contact" class="control-label">Contact #</label>
                <input type="text" name="contact" id="contact" class="form-control form-control-border" placeholder="Contact #" value="<?= e($contact ?? '') ?>" required>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-12">
                <label for="address" class="control-label">Address</label>
                <textarea rows="3" name="address" id="address" class="form-control form-control-sm rounded-0" placeholder="Street, City, Postal Code" required><?= e($address ?? '') ?></textarea>
            </div>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#uni_modal #client-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.pop-msg').remove();
            var el = $('<div>');
                el.addClass("pop-msg alert");
                el.hide();
            start_loader();
            $.ajax({
                url: _base_url_ + "classes/Master.php?f=save_client",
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
                        el.addClass("alert-danger");
                        el.text(resp.msg);
                        _this.prepend(el);
                    } else {
                        el.addClass("alert-danger");
                        el.text("An error occurred due to unknown reason.");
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
