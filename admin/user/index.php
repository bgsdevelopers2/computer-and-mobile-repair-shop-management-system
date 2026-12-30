<?php
$meta = $conn->fetchOne('SELECT * FROM users WHERE id = ? LIMIT 1', [(int) $_settings->userdata('id')]) ?: [];
?>
<?php if ($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast(<?= json_encode((string) $_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>
<div class="card card-outline card-primary">
    <div class="card-body">
        <div class="container-fluid">
            <div id="msg"></div>
            <form action="" id="manage-user">
                <input type="hidden" name="id" value="<?= (int) $_settings->userdata('id') ?>">
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" name="firstname" id="firstname" class="form-control" value="<?= e($meta['firstname'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" name="lastname" id="lastname" class="form-control" value="<?= e($meta['lastname'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= e($meta['username'] ?? '') ?>" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" value="" autocomplete="off">
                    <small><i>Leave this blank if you don't want to change the password.</i></small>
                </div>
                <div class="form-group">
                    <label for="customFile" class="control-label">Avatar</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
                        <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?= e(validate_image((string) ($meta['avatar'] ?? ''))) ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail">
                </div>
            </form>
        </div>
    </div>
    <div class="card-footer">
        <div class="col-md-12">
            <div class="row">
                <button class="btn btn-sm btn-primary" form="manage-user">Update</button>
            </div>
        </div>
    </div>
</div>
<style>
    img#cimg{
        height: 15vh;
        width: 15vh;
        object-fit: cover;
        border-radius: 100% 100%;
    }
</style>
<script>
    function displayImg(input, _this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#cimg').attr('src', e.target.result);
                _this.siblings('.custom-file-label').html(input.files[0].name);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    $('#manage-user').submit(function(e){
        e.preventDefault();
        start_loader();
        $.ajax({
            url: _base_url_ + 'classes/Users.php?f=save',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            error: function(){
                alert_toast('An error occurred.', 'error');
                end_loader();
            },
            success: function(resp){
                if (resp == 1) {
                    location.reload();
                } else if (resp == 3) {
                    $('#msg').html('<div class="alert alert-danger">Username already exists.</div>');
                    end_loader();
                } else {
                    $('#msg').html('<div class="alert alert-danger">Failed to update user details.</div>');
                    end_loader();
                }
            }
        });
    });
</script>
