<?php /** @var string $title */ /** @var array|null $user */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? 'DMS') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { font-weight: 600; letter-spacing: .5px; }
    .card { box-shadow: 0 2px 8px rgba(0,0,0,.05); }
  </style>
</head>
<body>
<?php $csrf = \App\Core\Session::get('_csrf') ?: \App\Core\Security::generateCsrfToken(); ?>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand" href="/dashboard">DMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(($user['id'] ?? null) !== null): ?>
        <li class="nav-item"><a class="nav-link" href="/documents">Documents</a></li>
        <?php if(($user['role'] ?? 'user') === 'admin'): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Admin</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/admin/users">Users</a></li>
              <li><a class="dropdown-item" href="/admin/audit">Audit log</a></li>
            </ul>
          </li>
        <?php endif; endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if(($user['id'] ?? null) === null): ?>
          <li class="nav-item"><a class="nav-link" href="/login">Sign in</a></li>
        <?php else: ?>
          <li class="nav-item"><span class="navbar-text me-3">Hello, <?= htmlspecialchars($user['name'] ?: $user['email']) ?></span></li>
          <li class="nav-item">
            <form action="/logout" method="post" class="d-inline">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
              <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
  <?php if($msg = \App\Core\Session::flash('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
  <?php if($msg = \App\Core\Session::flash('error')): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
  <?php include $content; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
