<?php /** @var string $title */ /** @var array $users */ $user = \App\Core\Auth::user(); $csrf = \App\Core\Security::generateCsrfToken(); $content = __FILE__ . '.content.php'; include __DIR__ . '/../layouts/main.php'; return; ?>
<div class="d-flex align-items-center mb-3">
  <h1 class="h4 mb-0 flex-grow-1">Users</h1>
  <form action="/admin/users/create" method="post" class="d-flex gap-2">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input class="form-control form-control-sm" type="text" name="name" placeholder="Name">
    <input class="form-control form-control-sm" type="email" name="email" placeholder="Email" required>
    <input class="form-control form-control-sm" type="password" name="password" placeholder="Password" required>
    <select class="form-select form-select-sm" name="role">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
    <button class="btn btn-sm btn-primary" type="submit">Add</button>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Joined</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <form action="/admin/users/update" method="post" class="d-flex gap-2 align-items-center">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <input class="form-control form-control-sm" type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>">
              <input class="form-control form-control-sm" type="email" name="email" value="<?= htmlspecialchars($u['email']) ?>">
              <select class="form-select form-select-sm" name="role">
                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
              </select>
              <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
            </form>
          </td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
          <td class="text-end">
            <form action="/admin/users/delete" method="post" onsubmit="return confirm('Delete this user?');" class="d-inline">
              <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
