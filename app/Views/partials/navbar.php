<nav class="navbar navbar-expand-lg main-navbar">
  <a href="<?= base_url('dashboard') ?>" class="navbar-brand sidebar-gone-hide">BLU App</a>
  <ul class="navbar-nav navbar-right ml-auto">
    <li class="dropdown">
      <a href="#" class="nav-link dropdown-toggle nav-link-lg nav-link-user" data-toggle="dropdown">
        <img alt="image" src="https://ui-avatars.com/api/?size=32&name=<?= urlencode(session('username') ?? 'U') ?>" class="rounded-circle mr-1">
        <div class="d-sm-none d-lg-inline-block">Hi, <?= esc(session('username') ?? 'User') ?></div>
      </a>
<a href="<?= base_url('logout') ?>">Logout</a>
      <div class="dropdown-menu dropdown-menu-right">
        <a href="<?= base_url('logout') ?>" class="dropdown-item has-icon text-danger">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </li>
  </ul>
</nav>
