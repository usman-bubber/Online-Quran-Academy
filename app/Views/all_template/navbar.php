<!--Navbar-->
<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
    <div class="me-3">
      <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
        <span class="icon-menu"></span>
      </button>
    </div>
    <!--Logo Section-->
    <div>
      <a class="navbar-brand brand-logo" href="<?= base_url('/admin/dashboard/') ?>">
        <img src="<?= base_url('assets/img/logo.png') ?>" alt="logo" />
      </a>
    </div>
  </div>
  <div class="navbar-menu-wrapper d-flex align-items-top">
    <ul>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#hero">Home</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#services">Services</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#pricing">Courses</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#team">Team</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#faq">FAQ</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('/') ?>#contact">Contact</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('products') ?>">Products</a></li>
      <li><a class="nav-link scrollto" href="<?= base_url('jobs') ?>">Jobs</a></li>
      <?php if (session()->get('isUserLoggedIn')) : ?>
        <li class="dropdown">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Account</a>
          <ul class="dropdown-menu">
            <?php
            $role_id = session()->get('role_id');
            if ($role_id == 3) : ?>
              <li><a class="dropdown-item" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/site-settings') ?>">Settings</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/update-password') ?>">Change Password</a></li>
            <?php elseif ($role_id == 1) : ?>
              <li><a class="dropdown-item" href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/site-settings') ?>">Settings</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/update-password') ?>">Change Password</a></li>
            <?php elseif ($role_id == 2) : ?>
              <li><a class="dropdown-item" href="<?= base_url('teacher/dashboard') ?>">Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/site-settings') ?>">Settings</a></li>
              <li><a class="dropdown-item" href="<?= base_url('admin/settings/update-password') ?>">Change Password</a></li>
            <?php endif; ?>
            <li><a class="dropdown-item" href="<?= base_url('logout') ?>">Logout</a></li>
          </ul>
        </li>
      <?php else : ?>
        <li><a href="<?= base_url('login') ?>">Login / Signup</a></li>
        <li><a class="getstarted" href="<?= base_url('donation') ?>">
            <span class="fa fa-hand-holding-heart mx-2"></span> Donation
          </a></li>
      <?php endif; ?>
    </ul>
    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
      <span class="mdi mdi-menu"></span>
    </button>
  </div>
</nav>