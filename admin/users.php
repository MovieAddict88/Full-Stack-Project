<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Helpers::validateCsrfOrAbort($_POST['csrf_token'] ?? null);
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id && in_array($action, ['suspend','activate','delete'], true)) {
        if ($action === 'delete') {
            $db->query('DELETE FROM users WHERE id = :id AND role <> "admin"', ['id' => $id]);
        } else {
            $status = $action === 'suspend' ? 'suspended' : 'active';
            $db->query('UPDATE users SET status = :status WHERE id = :id AND role <> "admin"', ['status' => $status, 'id' => $id]);
        }
    }
    Helpers::redirect('admin/users.php');
}

$rows = $db->fetchAll('SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Manage Users</h1>
<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Joined</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= Helpers::e($r['name']) ?></td>
          <td><?= Helpers::e($r['email']) ?></td>
          <td><span class="badge bg-dark text-uppercase"><?= Helpers::e($r['role']) ?></span></td>
          <td><?= $r['status'] === 'active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">'.$r['status'].'</span>' ?></td>
          <td><?= Helpers::e($r['created_at']) ?></td>
          <td>
            <form method="post" class="d-flex gap-1 flex-wrap">
              <?= Helpers::csrfField() ?>
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <?php if ($r['role'] !== 'admin'): ?>
                <?php if ($r['status'] === 'active'): ?>
                  <button name="action" value="suspend" class="btn btn-sm btn-warning">Suspend</button>
                <?php else: ?>
                  <button name="action" value="activate" class="btn btn-sm btn-success">Activate</button>
                <?php endif; ?>
                <button name="action" value="delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">Delete</button>
              <?php else: ?>
                <span class="text-muted small">Admin protected</span>
              <?php endif; ?>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
