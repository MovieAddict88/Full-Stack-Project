<?php
require_once __DIR__ . '/../config/config.php';
Helpers::requireAdmin();
$db = Database::getInstance();
$totals = [
  'cars' => (int)($db->fetch('SELECT COUNT(*) c FROM cars')['c'] ?? 0),
  'users' => (int)($db->fetch('SELECT COUNT(*) c FROM users')['c'] ?? 0),
  'bookings' => (int)($db->fetch('SELECT COUNT(*) c FROM bookings')['c'] ?? 0),
  'revenue' => (float)($db->fetch('SELECT COALESCE(SUM(amount),0) r FROM payments WHERE status = "paid"')['r'] ?? 0),
];
// Revenue by month for a simple chart
$chart = $db->fetchAll('SELECT DATE_FORMAT(payment_date, "%Y-%m") m, SUM(amount) total FROM payments WHERE status = "paid" GROUP BY m ORDER BY m');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<h1 class="h4 mb-4">Admin Dashboard</h1>
<div class="row g-3">
  <div class="col-sm-6 col-lg-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Total Cars</div><div class="h3 mb-0"><?= $totals['cars'] ?></div></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Total Users</div><div class="h3 mb-0"><?= $totals['users'] ?></div></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Total Bookings</div><div class="h3 mb-0"><?= $totals['bookings'] ?></div></div></div></div>
  <div class="col-sm-6 col-lg-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small">Revenue</div><div class="h3 mb-0"><?= Helpers::money($totals['revenue']) ?></div></div></div></div>
</div>

<div class="mt-4">
  <a class="btn btn-primary" href="<?= Helpers::url('admin/cars.php') ?>">Manage Cars</a>
  <a class="btn btn-outline-primary" href="<?= Helpers::url('admin/bookings.php') ?>">Review Bookings</a>
</div>
<div class="card mt-4 shadow-sm"><div class="card-body">
  <h2 class="h6">Revenue (monthly)</h2>
  <canvas id="revChart" height="120"></canvas>
  <script>
    (function(){
      var data = <?= json_encode($chart, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
      var labels = data.map(function(r){ return r.m; });
      var values = data.map(function(r){ return parseFloat(r.total); });
      var ctx = document.getElementById('revChart');
      // lightweight inline chart without external lib
      // draw bars
      function drawBarChart(canvas, labels, values){
        var c = canvas.getContext('2d');
        var w = canvas.width, h = canvas.height; c.clearRect(0,0,w,h);
        var max = Math.max.apply(null, values.concat([1]));
        var pad = 20; var barW = (w - pad*2) / values.length * 0.7; var gap = (w - pad*2) / values.length * 0.3;
        c.strokeStyle = '#ddd'; c.beginPath(); c.moveTo(pad, h-pad); c.lineTo(w-pad, h-pad); c.stroke();
        for (var i=0;i<values.length;i++){
          var x = pad + i*(barW+gap);
          var bh = (h - pad*2) * (values[i]/max);
          var y = h - pad - bh;
          c.fillStyle = '#0d6efd'; c.fillRect(x,y,barW,bh);
        }
      }
      // ensure device pixel ratio crispness
      function resize(){
        var ratio = window.devicePixelRatio || 1; var displayW = ctx.clientWidth; var displayH = ctx.clientHeight;
        ctx.width = displayW * ratio; ctx.height = displayH * ratio; ctx.style.width = displayW+'px'; ctx.style.height = displayH+'px';
        drawBarChart(ctx, labels, values);
      }
      window.addEventListener('resize', resize); resize();
    })();
  </script>
</div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
