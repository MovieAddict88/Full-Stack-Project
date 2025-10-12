<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();

$year = (int)($_GET['year'] ?? date('Y'));
$month = (int)($_GET['month'] ?? 0);

$where = ['YEAR(payment_date) = :y', 'status = "paid"'];
$params = ['y' => $year];
if ($month >= 1 && $month <= 12) { $where[] = 'MONTH(payment_date) = :m'; $params['m'] = $month; }

$rows = $db->fetchAll('SELECT * FROM payments WHERE ' . implode(' AND ', $where) . ' ORDER BY payment_date DESC', $params);
$total = 0.0; foreach ($rows as $r) { $total += (float)$r['amount']; }

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="payments_' . $year . '_' . ($month ?: 'all') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Transaction ID', 'Amount', 'Method', 'Status', 'Date']);
    foreach ($rows as $r) { fputcsv($out, [$r['transaction_id'], $r['amount'], $r['method'], $r['status'], $r['payment_date']]); }
    fclose($out);
    exit;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-3">Reports</h1>
<form class="row g-2 align-items-end mb-3">
  <div class="col-auto">
    <label class="form-label">Year</label>
    <input type="number" class="form-control" name="year" value="<?= $year ?>">
  </div>
  <div class="col-auto">
    <label class="form-label">Month</label>
    <input type="number" min="1" max="12" class="form-control" name="month" value="<?= $month ?: '' ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary" type="submit">Filter</button>
    <a class="btn btn-outline-secondary" href="?year=<?= date('Y') ?>">Reset</a>
    <a class="btn btn-success" href="?year=<?= $year ?>&month=<?= $month ?>&export=csv">Export CSV</a>
  </div>
</form>

<div class="card mb-3"><div class="card-body">Total revenue: <strong><?= Helpers::money($total) ?></strong></div></div>

<div class="table-responsive bg-white rounded shadow-sm">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Transaction</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= Helpers::e($r['transaction_id']) ?></td>
          <td><?= Helpers::money((float)$r['amount']) ?></td>
          <td><?= Helpers::e($r['method']) ?></td>
          <td><span class="badge bg-secondary text-uppercase"><?= Helpers::e($r['status']) ?></span></td>
          <td><?= Helpers::e($r['payment_date']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="5" class="text-center text-muted py-4">No payments for selected period.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
