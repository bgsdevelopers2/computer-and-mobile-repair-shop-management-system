<script>
  $(document).ready(function(){
    $('.list-group').each(function(){
      if(String($(this).text()).trim() == ""){
        $(this).html("");
      }
    });

    window.viewer_modal = function($src = ''){
      start_loader();
      var t = $src.split('.');
      t = t[t.length - 1];
      var view = (t === 'mp4')
        ? $("<video controls autoplay></video>").attr('src', $src)
        : $("<img>").attr('src', $src);
      $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove();
      $('#viewer_modal .modal-content').append(view);
      $('#viewer_modal').modal({
        show:true,
        backdrop:'static',
        keyboard:false,
        focus:true
      });
      end_loader();
    };

    window.uni_modal = function($title = '', $url = '', $size = ""){
      start_loader();
      $.ajax({
        url: $url,
        error: function(err){
          console.log(err);
          alert_toast("An error occurred", 'error');
          end_loader();
        },
        success: function(resp){
          if(resp){
            $('#uni_modal .modal-title').html($title);
            $('#uni_modal .modal-body').html(resp);
            if($size != ''){
              $('#uni_modal .modal-dialog').attr("class", "modal-dialog modal-dialog-centered " + $size);
            }else{
              $('#uni_modal .modal-dialog').attr("class", "modal-dialog modal-md modal-dialog-centered");
            }
            $('#uni_modal').modal({
              show:true,
              backdrop:'static',
              keyboard:false,
              focus:true
            });
          }
          end_loader();
        }
      });
    };

    window._conf = function($msg = '', $func = '', $params = []){
      $('#confirm_modal #confirm').attr('onclick', $func + "(" + $params.join(',') + ")");
      $('#confirm_modal .modal-body').html($msg);
      $('#confirm_modal').modal('show');
    };
  });
</script>
<footer class="main-footer text-sm">
  <div class="container">
    <strong>Copyright &copy; <?= date('Y') ?> <?= e($_settings->info('short_name')) ?>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b><?= e($_settings->info('short_name')) ?></b> v1.0
    </div>
  </div>
</footer>
<div id="libraries">
  <!-- Bootstrap 4 -->
  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Select2 -->
  <script src="<?= e(base_url) ?>plugins/select2/js/select2.full.min.js"></script>
  <!-- Summernote -->
  <script src="<?= e(base_url) ?>plugins/summernote/summernote-bs4.min.js"></script>
  <!-- DataTables -->
  <script src="<?= e(base_url) ?>plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= e(base_url) ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= e(base_url) ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?= e(base_url) ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= e(base_url) ?>dist/js/adminlte.js"></script>
</div>
<script>
  $(function(){
    $('.wrapper>.content-wrapper').css("min-height", $(window).height() - $('#top-Nav').height() - $('#login-nav').height() - $("footer.main-footer").height());
  });
</script>
