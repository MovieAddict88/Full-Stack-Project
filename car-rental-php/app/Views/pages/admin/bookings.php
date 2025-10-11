<h2 class="mb-3">Bookings</h2>
<table class="table table-hover">
  <thead>
    <tr><th>Ref</th><th>Car</th><th>Dates</th><th>Customer</th><th>Total</th><th>Deposit</th><th>Balance</th><th>Status</th><th>Action</th></tr>
  </thead>
  <tbody>
    <?php foreach ($bookings as $b): ?>
    <tr>
      <td><?php echo htmlspecialchars($b['reference']); ?></td>
      <td><?php echo (int)$b['car_id']; ?></td>
      <td><?php echo htmlspecialchars($b['start_date']) . ' → ' . htmlspecialchars($b['end_date']); ?></td>
      <td><?php echo htmlspecialchars($b['full_name']); ?><br><small><?php echo htmlspecialchars($b['email']); ?></small></td>
      <td><?php echo number_format($b['total_amount'],2); ?></td>
      <td><?php echo number_format($b['deposit_amount'],2); ?></td>
      <td><?php echo number_format($b['balance_amount'],2); ?></td>
      <td><span class="badge bg-secondary"><?php echo htmlspecialchars($b['status']); ?></span></td>
      <td>
        <form method="post" action="/admin/bookings/update-status" class="d-flex gap-2">
          <input type="hidden" name="reference" value="<?php echo htmlspecialchars($b['reference']); ?>">
          <select name="status" class="form-select form-select-sm">
            <option <?php echo $b['status']==='pending'?'selected':''; ?>>pending</option>
            <option <?php echo $b['status']==='deposit_paid'?'selected':''; ?>>deposit_paid</option>
            <option <?php echo $b['status']==='paid'?'selected':''; ?>>paid</option>
            <option <?php echo $b['status']==='cancelled'?'selected':''; ?>>cancelled</option>
          </select>
          <button class="btn btn-sm btn-primary">Save</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
