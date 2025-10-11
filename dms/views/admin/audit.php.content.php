<?php // audit content ?>
<div class="d-flex align-items-center mb-3">
  <h1 class="h4 mb-0 flex-grow-1">Audit Log</h1>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>When</th>
          <th>User</th>
          <th>Action</th>
          <th>Entity</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($entries as $e): $meta = json_decode($e['meta'] ?? '{}', true) ?: []; ?>
        <tr>
          <td><?= htmlspecialchars($e['created_at']) ?></td>
          <td><?= htmlspecialchars($e['actor_name'] ?: $e['actor_email']) ?></td>
          <td><span class="badge text-bg-secondary"><?= htmlspecialchars($e['action']) ?></span></td>
          <td><?= htmlspecialchars($e['entity']) ?>#<?= (int)$e['entity_id'] ?></td>
          <td>
            <?php foreach ($meta as $k => $v): ?>
              <span class="me-2"><strong><?= htmlspecialchars($k) ?>:</strong> <?= htmlspecialchars(is_scalar($v) ? (string)$v : json_encode($v)) ?></span>
            <?php endforeach; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
