<?php
// userdetail.php
require_once 'db.php';

// Fetch users (exclude password column)
$sql = "SELECT id, username, nickname, email, birthday, job, created_at FROM users ORDER BY created_at DESC";
$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die("SQL prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
}
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
$users_count = count($users);
?><!doctype html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(180deg,#0b2545 0%, #08203a 100%); color: #e7f0ff; }
    .card { background: rgba(255,255,255,0.03); border: 0; }
    .table thead th { border-bottom: 1px solid rgba(255,255,255,0.08); }
    .table tbody td { vertical-align: middle; }
    .username-badge { font-weight:600; color:#cfe8ff; }
    .small-muted { color: rgba(231,240,255,0.6); }
    .search-input { max-width:420px; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 m-0">User details</h1>
      <div class="small-muted">Total users: <?= $users_count ?></div>
    </div><div class="mb-3">
  <input id="search" class="form-control form-control-sm search-input" placeholder="Search username, email...">
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-borderless mb-0">
        <thead>
          <tr class="small-muted">
            <th>#</th>
            <th>Username</th>
            <th>Nickname</th>
            <th>Email</th>
            <th>Birthday</th>
            <th>Job</th>
            <th>Joined</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="users-table">
          <?php if ($users_count === 0): ?>
            <tr><td colspan="8" class="text-center small-muted py-4">No users found.</td></tr>
          <?php else: ?>
            <?php foreach ($users as $i => $u): ?>
              <tr data-username="<?=htmlspecialchars(strtolower($u['username']))?>" data-email="<?=htmlspecialchars(strtolower($u['email']))?>">
                <td><?=($i+1)?></td>
                <td><span class="username-badge"><?=htmlspecialchars($u['username'])?></span></td>
                <td><?=htmlspecialchars($u['nickname'] ?? '-')?></td>
                <td><?=htmlspecialchars($u['email'])?></td>
                <td><?=htmlspecialchars($u['birthday'] ?? '-')?></td>
                <td><?=htmlspecialchars($u['job'] ?? '-')?></td>
                <td class="small-muted"><?=htmlspecialchars(date('Y-m-d', strtotime($u['created_at'] ?? '')))?></td>
                <td>
                  <button class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#detailModal"
                    data-user='<?=json_encode($u, JSON_HEX_APOS|JSON_HEX_QUOT)?>'>View</button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">User details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-4 small-muted">ID</dt><dd class="col-8" id="d-id"></dd>
          <dt class="col-4 small-muted">Username</dt><dd class="col-8" id="d-username"></dd>
          <dt class="col-4 small-muted">Nickname</dt><dd class="col-8" id="d-nickname"></dd>
          <dt class="col-4 small-muted">Email</dt><dd class="col-8" id="d-email"></dd>
          <dt class="col-4 small-muted">Birthday</dt><dd class="col-8" id="d-birthday"></dd>
          <dt class="col-4 small-muted">Job</dt><dd class="col-8" id="d-job"></dd>
          <dt class="col-4 small-muted">Joined</dt><dd class="col-8" id="d-joined"></dd>
        </dl>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

  </div>  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>  <script>
    const detailModal = document.getElementById('detailModal')
    detailModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget
      const user = JSON.parse(button.getAttribute('data-user'))
      document.getElementById('d-id').textContent = user.id ?? '-'
      document.getElementById('d-username').textContent = user.username ?? '-'
      document.getElementById('d-nickname').textContent = user.nickname ?? '-'
      document.getElementById('d-email').textContent = user.email ?? '-'
      document.getElementById('d-birthday').textContent = user.birthday ?? '-'
      document.getElementById('d-job').textContent = user.job ?? '-'
      document.getElementById('d-joined').textContent = user.created_at ? new Date(user.created_at).toISOString().slice(0,10) : '-'
    })

    const search = document.getElementById('search')
    search.addEventListener('input', function(){
      const q = this.value.trim().toLowerCase()
      const rows = document.querySelectorAll('#users-table tr')
      rows.forEach(r => {
        const username = r.dataset.username || ''
        const email = r.dataset.email || ''
        if (!q || username.includes(q) || email.includes(q)) r.style.display = ''
        else r.style.display = 'none'
      })
    })
  </script></body>
</html>