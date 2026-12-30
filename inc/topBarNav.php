<style>
  .user-img{
        position: absolute;
        height: 27px;
        width: 27px;
        object-fit: cover;
        left: -7%;
        top: -12%;
  }
  .btn-rounded{
        border-radius: 50px;
  }
</style>
<style>
  #login-nav {
    position: fixed !important;
    top: 0 !important;
    z-index: 1037;
    padding: 0.3em 2.5em !important;
  }
  #top-Nav{
    top: 2.3em;
  }
  .text-sm .layout-navbar-fixed .wrapper .main-header ~ .content-wrapper, .layout-navbar-fixed .wrapper .main-header.text-sm ~ .content-wrapper {
    margin-top: calc(3.6) !important;
    padding-top: calc(3.2em) !important
  }
</style>
<nav class="w-100 px-2 py-1 position-fixed top-0 bg-light text-dark" id="login-nav">
  <div class="d-flex justify-content-between w-100">
    <div>
      <span class="mr-2"><i class="fa fa-phone mr-1"></i> <?= e($_settings->info('contact')) ?></span>
    </div>
    <div>
      <?php if ((int) $_settings->userdata('id') > 0): ?>
        <span class="mx-2"><img src="<?= e(validate_image((string) $_settings->userdata('avatar'))) ?>" alt="User Avatar" id="student-img-avatar"></span>
        <span class="mx-2">Howdy, <?= e($_settings->userdata('username') ?: 'User') ?></span>
        <span class="mx-2"><a href="<?= e(base_url . 'admin/index.php') ?>" class="text-dark">Dashboard</a></span>
        <span class="mx-1"><a href="<?= e(base_url . 'classes/Login.php?f=logout') ?>" title="Logout"><i class="fa fa-power-off"></i></a></span>
      <?php else: ?>
        <a href="<?= e(base_url . 'admin/login.php') ?>" class="mx-2 text-dark">Admin Login</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<nav class="main-header navbar navbar-expand navbar-dark border-0 text-sm bg-gradient-dark" id="top-Nav">
  <div class="container">
    <a href="./" class="navbar-brand">
      <img src="<?= e(validate_image((string) $_settings->info('logo'))) ?>" alt="Site Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span><?= e($_settings->info('short_name')) ?></span>
    </a>

    <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse order-3" id="navbarCollapse">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="./" class="nav-link <?= isset($page) && $page === 'home' ? 'active' : '' ?>">Home</a>
        </li>
        <li class="nav-item">
          <a href="./?page=check_status" class="nav-link <?= isset($page) && in_array($page, ['check_status', 'view_status'], true) ? 'active' : '' ?>">Check Status</a>
        </li>
        <li class="nav-item">
          <a href="./?page=services" class="nav-link <?= isset($page) && $page === 'services' ? 'active' : '' ?>">Our Services</a>
        </li>
        <li class="nav-item">
          <a href="./?page=about" class="nav-link <?= isset($page) && $page === 'about' ? 'active' : '' ?>">About Us</a>
        </li>
        <li class="nav-item">
          <a href="./?page=contact_us" class="nav-link <?= isset($page) && $page === 'contact_us' ? 'active' : '' ?>">Contact Us</a>
        </li>
      </ul>
    </div>
    <!-- Right navbar links -->
    <div class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto"></div>
  </div>
</nav>
