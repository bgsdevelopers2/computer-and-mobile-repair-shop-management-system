<?php
require_once __DIR__ . '/config.php';

$allowedPages = [
    'home' => 'home.php',
    'about' => 'about.php',
    'about_us' => 'about_us.php',
    'services' => 'services.php',
    'check_status' => 'check_status.php',
    'view_status' => 'view_status.php',
    'contact_us' => 'contact_us.php',
];

$requestedPage = isset($_GET['page']) ? (string) $_GET['page'] : 'home';
$page = trim($requestedPage, '/');
if ($page === '') {
    $page = 'home';
}
$resolvedPage = resolve_allowed_page($page, $allowedPages, 'home');
if ($resolvedPage === null) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<style>
  #header{
    height:70vh;
    width:calc(100%);
    position:relative;
    top:-1em;
  }
  #header:before{
    content:"";
    position:absolute;
    height:calc(100%);
    width:calc(100%);
    background-image:url(<?= e(validate_image((string) $_settings->info('cover'))) ?>);
    background-size:cover;
    background-repeat:no-repeat;
    background-position: center center;
  }
  #header>div{
    position:absolute;
    height:calc(100%);
    width:calc(100%);
    z-index:2;
  }

  #top-Nav a.nav-link.active {
      color: #f8f9fa;
      font-weight: 900;
      position: relative;
  }
  #top-Nav a.nav-link.active:before {
    content: "";
    position: absolute;
    border-bottom: 2px solid #f8f9fa;
    width: 33.33%;
    left: 33.33%;
    bottom: 0;
  }
</style>
<body class="layout-top-nav layout-fixed layout-navbar-fixed" style="height: auto;">
  <div class="wrapper">
    <?php require_once __DIR__ . '/inc/topBarNav.php'; ?>
    <?php if ($_settings->chk_flashdata('success')): ?>
      <script>
        alert_toast(<?= json_encode((string) $_settings->flashdata('success')) ?>, 'success');
      </script>
    <?php endif; ?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper pt-5">
      <?php if ($resolvedPage !== null && ($page === 'home' || $page === 'about_us')): ?>
        <div id="header" class="shadow mb-4">
          <div class="d-flex justify-content-center h-100 w-100 align-items-center flex-column px-3">
            <h1 class="w-100 text-center site-title px-5"><?= e($_settings->info('name')) ?></h1>
          </div>
        </div>
      <?php endif; ?>
      <!-- Main content -->
      <section class="content">
        <div class="container">
          <?php
          if ($resolvedPage === null || !is_file(base_app . $resolvedPage)) {
              include __DIR__ . '/404.html';
          } else {
              include __DIR__ . '/' . $resolvedPage;
          }
          ?>
        </div>
      </section>
      <!-- /.content -->
      <div class="modal fade rounded-0" id="confirm_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header rounded-0">
              <h5 class="modal-title">Confirmation</h5>
            </div>
            <div class="modal-body rounded-0">
              <div id="delete_content"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="confirm" onclick="">Continue</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade rounded-0" id="uni_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
          <div class="modal-content rounded-0">
            <div class="modal-header rounded-0">
              <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body rounded-0"></div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </div>
        </div>
      </div>
      <div class="modal fade rounded-0" id="uni_modal_right" role="dialog">
        <div class="modal-dialog modal-full-height modal-md" role="document">
          <div class="modal-content">
            <div class="modal-header rounded-0">
              <h5 class="modal-title"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span class="fa fa-arrow-right"></span>
              </button>
            </div>
            <div class="modal-body rounded-0"></div>
          </div>
        </div>
      </div>
      <div class="modal fade" id="viewer_modal" role="dialog">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
            <img src="" alt="">
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-wrapper -->
    <?php require_once __DIR__ . '/inc/footer.php'; ?>
  </div>
</body>
</html>
