<?php
use App\Core\Security;
$token = Security::csrfToken();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="h4 m-0">Documents</h1>
</div>
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <form class="row g-2" method="post" action="/documents/upload" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($token) ?>">
      <div class="col-auto">
        <input class="form-control" type="file" name="document" required>
      </div>
      <div class="col-auto">
        <button class="btn btn-primary" type="submit">Upload</button>
      </div>
    </form>
  </div>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <div class="text-muted">Document list will appear here.</div>
  </div>
</div>
