<?php
use App\Core\Security;
$token = Security::csrfToken();
?>
<div class="card shadow-sm">
  <div class="card-body p-4">
    <h1 class="h4 mb-3">Sign in</h1>
    <form method="post" action="/login" novalidate>
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($token) ?>">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>
      <button class="btn btn-primary w-100" type="submit">Sign in</button>
    </form>
  </div>
</div>
