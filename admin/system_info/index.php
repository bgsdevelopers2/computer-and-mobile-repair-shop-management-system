<?php
require_admin_role(false);

$welcomeHtml = $_settings->info('content_welcome');
if ($welcomeHtml === false || trim((string) $welcomeHtml) === '') {
    $welcomeHtml = is_file(base_app . 'welcome.html') ? (string) file_get_contents(base_app . 'welcome.html') : '';
}

$aboutHtml = $_settings->info('content_about_us');
if ($aboutHtml === false || trim((string) $aboutHtml) === '') {
    $aboutHtml = is_file(base_app . 'about_us.html') ? (string) file_get_contents(base_app . 'about_us.html') : '';
}
?>
<?php if ($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast(<?= json_encode((string) $_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>

<style>
    img#cimg{
        height: 15vh;
        width: 15vh;
        object-fit: scale-down;
        border-radius: 100% 100%;
    }
    img#cimg2{
        height: 50vh;
        width: 100%;
        object-fit: contain;
    }
</style>
<div class="col-lg-12">
    <div class="card card-outline card-dark rounded-0 shadow">
        <div class="card-header">
            <h5 class="card-title">System Information</h5>
        </div>
        <div class="card-body">
            <form action="" id="system-frm">
                <div id="msg" class="form-group"></div>
                <div class="form-group">
                    <label for="name" class="control-label">System Name</label>
                    <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= e($_settings->info('name')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="short_name" class="control-label">System Short Name</label>
                    <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?= e($_settings->info('short_name')) ?>" required>
                </div>
                <div class="form-group">
                    <label for="welcome" class="control-label">Welcome Content</label>
                    <textarea class="form-control form-control-sm summernote" name="content[welcome]" id="welcome"><?= e($welcomeHtml) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="about_us" class="control-label">About Us</label>
                    <textarea class="form-control form-control-sm summernote" name="content[about_us]" id="about_us"><?= e($aboutHtml) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="customFileLogo" class="control-label">System Logo</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFileLogo" name="img" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
                        <label class="custom-file-label" for="customFileLogo">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?= e(validate_image((string) $_settings->info('logo'))) ?>" alt="System Logo" id="cimg" class="img-fluid img-thumbnail">
                </div>
                <div class="form-group">
                    <label for="customFileCover" class="control-label">Cover</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFileCover" name="cover" accept="image/png,image/jpeg" onchange="displayImg2(this, $(this))">
                        <label class="custom-file-label" for="customFileCover">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?= e(validate_image((string) $_settings->info('cover'))) ?>" alt="System Cover" id="cimg2" class="img-fluid img-thumbnail bg-gradient-dark border-dark">
                </div>
                <fieldset>
                    <legend>Other Information</legend>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?= e($_settings->info('email')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="contact" class="control-label">Contact #</label>
                        <input type="text" class="form-control form-control-sm" name="contact" id="contact" value="<?= e($_settings->info('contact')) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="address" class="control-label">Office Address</label>
                        <textarea rows="3" class="form-control form-control-sm" name="address" id="address" style="resize:none" required><?= e($_settings->info('address')) ?></textarea>
                    </div>
                </fieldset>
            </form>
        </div>
        <div class="card-footer">
            <div class="col-md-12">
                <div class="row">
                    <button class="btn btn-sm btn-primary" form="system-frm">Update</button>
                </div>
            </div>
        </div>
    </div>
</div>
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
    function displayImg2(input, _this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                _this.siblings('.custom-file-label').html(input.files[0].name);
                $('#cimg2').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    $(document).ready(function(){
        $('.summernote').summernote({
            height: '40vh',
            toolbar: [
                [ 'style', [ 'style' ] ],
                [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
                [ 'fontname', [ 'fontname' ] ],
                [ 'fontsize', [ 'fontsize' ] ],
                [ 'color', [ 'color' ] ],
                [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
                [ 'table', [ 'table' ] ],
                [ 'insert', ['link', 'picture']],
                [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
            ]
        });
    });
</script>
