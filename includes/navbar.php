<?php $user = Helpers::currentUser(); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?= Helpers::url('public/index.php') ?>">CRMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= Helpers::url('public/index.php') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= Helpers::url('public/cars.php') ?>">Cars</a></li>
      </ul>
      <ul class="navbar-nav mb-2 mb-lg-0">
        <?php if ($user): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?= Helpers::e($user['name'] ?? 'Account') ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if (Helpers::isAdmin()): ?>
                <li><a class="dropdown-item" href="<?= Helpers::url('admin/index.php') ?>">Admin Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
              <?php endif; ?>
              <li><a class="dropdown-item" href="<?= Helpers::url('user/dashboard.php') ?>">My Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= Helpers::url('user/profile.php') ?>">Profile</a></li>
              <li><a class="dropdown-item" href="<?= Helpers::url('user/bookings.php') ?>">My Bookings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= Helpers::url('public/logout.php') ?>">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-primary" href="<?= Helpers::url('public/login.php') ?>">Login</a></li>
          <li class="nav-item ms-2"><a class="btn btn-outline-primary" href="<?= Helpers::url('public/register.php') ?>">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
