function start_loader() {
    if ($('#preloader').length === 0) {
        $('body').append('<div id="preloader"><div class="loader-holder"><div></div><div></div><div></div><div></div></div></div>');
    }
}

function end_loader() {
    $('#preloader').fadeOut('fast', function() {
        $('#preloader').remove();
    });
}

(function () {
    function autoHidePreloader() {
        var el = document.getElementById('preloader');
        if (el && el.parentNode) {
            el.style.display = 'none';
            el.parentNode.removeChild(el);
        }
    }
    if (document.readyState === 'complete') {
        autoHidePreloader();
    } else {
        document.addEventListener('DOMContentLoaded', autoHidePreloader);
        window.addEventListener('load', autoHidePreloader);
    }
    setTimeout(autoHidePreloader, 3500);
})();

window.alert_toast = function($msg = 'TEST', $bg = 'success', $pos = '') {
    if (typeof Swal !== 'undefined') {
        var Toast = Swal.mixin({
            toast: true,
            position: $pos || 'top',
            showConfirmButton: false,
            timer: 3500
        });
        Toast.fire({
            icon: $bg,
            title: $msg
        });
    } else {
        console.log($bg + ': ' + $msg);
    }
};

$(document).ready(function() {
    // Admin Login
    $('#login-frm').submit(function(e) {
        e.preventDefault();
        start_loader();
        if ($('.err_msg').length > 0) {
            $('.err_msg').remove();
        }
        $.ajax({
            url: _base_url_ + 'classes/Login.php?f=login',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            error: function(err) {
                console.log(err);
                alert_toast("An error occurred while signing in.", 'error');
                end_loader();
            },
            success: function(resp) {
                if (resp && resp.status === 'success') {
                    location.replace(_base_url_ + 'admin/index.php');
                } else if (resp && resp.status === 'incorrect') {
                    var _frm = $('#login-frm');
                    var _msg = "<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Incorrect username or password</div>";
                    _frm.prepend(_msg);
                    _frm.find('input').addClass('is-invalid');
                    $('[name="username"]').focus();
                } else if (resp && resp.status === 'notverified') {
                    var _frm = $('#login-frm');
                    var _msg = "<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Your Account is not yet verified.</div>";
                    _frm.prepend(_msg);
                    _frm.find('input').addClass('is-invalid');
                    $('[name="username"]').focus();
                }
                end_loader();
            }
        });
    });

    // System Info
    $('#system-frm').submit(function(e) {
        e.preventDefault();
        start_loader();
        if ($('.err_msg').length > 0) {
            $('.err_msg').remove();
        }
        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            error: function() {
                $('#msg').html('<div class="alert alert-danger err_msg">An Error occurred</div>');
                end_loader();
            },
            success: function(resp) {
                if (resp == 1) {
                    location.reload();
                } else {
                    $('#msg').html('<div class="alert alert-danger err_msg">An Error occurred</div>');
                    end_loader();
                }
            }
        });
    });
});
