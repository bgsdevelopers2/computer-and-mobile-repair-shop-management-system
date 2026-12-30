<head>
  <style>
    :root{
      --bg-img:url('<?= e(validate_image((string) $_settings->info('cover'))) ?>');
    }
  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $_settings->info('title') != false ? e($_settings->info('title')) . ' | ' : '' ?><?= e($_settings->info('name')) ?></title>
  <link rel="icon" href="<?= e(validate_image((string) $_settings->info('logo'))) ?>" />
  <!-- Non-blocking Google Font: Source Sans Pro -->
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=swap"></noscript>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/adminlte.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/custom.css">
  <!-- Summernote -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/summernote/summernote-bs4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- jQuery -->
  <script src="<?= e(base_url) ?>plugins/jquery/jquery.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?= e(base_url) ?>plugins/sweetalert2/sweetalert2.min.js"></script>
  <script>
      var _base_url_ = <?= json_encode(base_url) ?>;
  </script>
  <script src="<?= e(base_url) ?>dist/js/script.js"></script>
  <script>
    (function () {
      function hideInitialPreloader() {
        var el = document.getElementById('preloader');
        if (el && el.parentNode) {
          el.style.display = 'none';
          el.parentNode.removeChild(el);
        }
      }
      document.addEventListener('DOMContentLoaded', hideInitialPreloader);
      window.addEventListener('load', hideInitialPreloader);
      setTimeout(hideInitialPreloader, 3500);
    })();
  </script>
  <style>
    #main-header{
        position:relative;
        background: rgb(0,0,0)!important;
        background: radial-gradient(circle, rgba(0,0,0,0.48503151260504207) 22%, rgba(0,0,0,0.39539565826330536) 49%, rgba(0,212,255,0) 100%)!important;
    }
    #main-header:before{
        content:"";
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background-image:url(<?= e(validate_image((string) $_settings->info('cover'))) ?>);
        background-repeat: no-repeat;
        background-size: cover;
        filter: drop-shadow(0px 7px 6px black);
        z-index:-1;
    }
  </style>
</head>
