<?php // documents list content ?>
<div class="d-flex align-items-center mb-3 gap-2">
  <form action="/documents" method="get" class="d-flex gap-2 align-items-center flex-grow-1">
    <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" class="form-control form-control-sm" placeholder="Search by title, type, owner">
    <button class="btn btn-outline-secondary btn-sm" type="submit">Search</button>
  </form>
  <form action="/documents/upload" method="post" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input type="text" name="title" class="form-control form-control-sm" placeholder="Title" required>
    <input type="file" name="document" class="form-control form-control-sm" required>
    <button class="btn btn-primary btn-sm" type="submit">Upload</button>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead>
        <tr>
          <th>Title</th>
          <th>Version</th>
          <th>Type</th>
          <th>Size</th>
          <th>Owner</th>
          <th>Uploaded</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($documents as $doc): ?>
          <tr>
            <td><?= htmlspecialchars($doc['title']) ?></td>
            <td><span class="badge text-bg-secondary">v<?= (int)$doc['version'] ?></span></td>
            <td><?= htmlspecialchars($doc['mime_type']) ?></td>
            <td><?= number_format((int)$doc['size_bytes']/1024, 1) ?> KB</td>
            <td><?= htmlspecialchars($doc['owner_name']) ?></td>
            <td><?= htmlspecialchars($doc['created_at']) ?></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="/documents/download?id=<?= (int)$doc['id'] ?>">Download</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
