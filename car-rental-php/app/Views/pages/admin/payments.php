<h2 class="mb-3">Payments</h2>
<table class="table table-striped">
  <thead>
    <tr><th>ID</th><th>Ref</th><th>Type</th><th>Gateway</th><th>Amount</th><th>Status</th><th>Proof</th><th>Date</th></tr>
  </thead>
  <tbody>
    <?php foreach ($payments as $p): ?>
    <tr>
      <td><?php echo (int)$p['id']; ?></td>
      <td><?php echo htmlspecialchars($p['booking_reference']); ?></td>
      <td><?php echo htmlspecialchars($p['type']); ?></td>
      <td><?php echo htmlspecialchars($p['gateway']); ?></td>
      <td><?php echo number_format($p['amount'],2); ?></td>
      <td><?php echo htmlspecialchars($p['status']); ?></td>
      <td>
        <?php if ($p['proof_path']): ?>
          <a href="<?php echo htmlspecialchars($p['proof_path']); ?>" target="_blank">View</a>
        <?php endif; ?>
      </td>
      <td><?php echo htmlspecialchars($p['created_at']); ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
