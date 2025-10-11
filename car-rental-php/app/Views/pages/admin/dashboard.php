<?php $currencySymbol = \App\Config\Config::$env['CURRENCY_SYMBOL'] ?? '₱'; ?>
<h2 class="mb-4">Admin Dashboard</h2>
<div class="row g-3">
  <div class="col-md-3">
    <div class="card text-white" style="background:linear-gradient(45deg,#6366f1,#22d3ee)">
      <div class="card-body">
        <div class="fs-5">Cars</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['cars']; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:linear-gradient(45deg,#f43f5e,#f59e0b)">
      <div class="card-body">
        <div class="fs-5">Bookings</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['bookings']; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:linear-gradient(45deg,#10b981,#84cc16)">
      <div class="card-body">
        <div class="fs-6">Deposit Paid</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['deposit_paid']; ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white" style="background:linear-gradient(45deg,#8b5cf6,#ec4899)">
      <div class="card-body">
        <div class="fs-6">Fully Paid</div>
        <div class="display-6 fw-bold"><?php echo (int)$stats['fully_paid']; ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-body">
    <div class="fs-5 mb-2">Revenue (Paid)</div>
    <div class="display-6 fw-bold"><?php echo $currencySymbol . number_format((float)$stats['revenue_paid'],2); ?></div>
  </div>
</div>
