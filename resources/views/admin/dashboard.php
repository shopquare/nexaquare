<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
  <h1 style="margin:0;">Dashboard Overview</h1>
  <div class="admin-quick-actions" style="margin:0;">
    <a class="btn btn-primary btn-sm" href="<?= e(url('/admin/products')) ?>">+ Add Product</a>
    <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/services')) ?>">+ Add Service</a>
    <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/blogs')) ?>">+ Publish Post</a>
    <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/leads')) ?>">View Leads</a>
  </div>
</div>

<div class="grid-4" style="margin-bottom:28px;">
  <div class="card">
    <div style="color:var(--muted); font-size:13px;">Quote Requests</div>
    <div style="font-size:2rem; font-weight:700; color:var(--navy);"><?= (int) $stats['quotes'] ?></div>
    <small style="color:var(--primary); font-weight:600;"><?= (int) $stats['new_quotes'] ?> new</small>
  </div>
  <div class="card">
    <div style="color:var(--muted); font-size:13px;">Contact Messages</div>
    <div style="font-size:2rem; font-weight:700; color:var(--navy);"><?= (int) $stats['contacts'] ?></div>
    <small style="color:var(--primary); font-weight:600;"><?= (int) $stats['unread_contacts'] ?> unread</small>
  </div>
  <div class="card">
    <div style="color:var(--muted); font-size:13px;">Newsletter Subscribers</div>
    <div style="font-size:2rem; font-weight:700; color:var(--navy);"><?= (int) $stats['subscribers'] ?></div>
    <small style="color:var(--muted);">Active list</small>
  </div>
  <div class="card">
    <div style="color:var(--muted); font-size:13px;">Products, Services &amp; Blogs</div>
    <div style="font-size:2rem; font-weight:700; color:var(--navy);"><?= (int) ($stats['products'] ?? 0) ?> / <?= (int) $stats['services'] ?> / <?= (int) $stats['blogs'] ?></div>
    <small style="color:var(--muted);"><?= (int) $stats['users'] ?> registered users</small>
  </div>
</div>

<div class="grid-2">
  <div>
    <h3>Recent Quote Requests</h3>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Name</th><th>Service</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($recentQuotes)): ?>
            <tr><td colspan="3">No quote requests yet.</td></tr>
          <?php else: foreach ($recentQuotes as $q): ?>
            <tr>
              <td><strong><?= e($q['name']) ?></strong><br><small><?= e($q['email']) ?></small></td>
              <td><?= e($q['service']) ?></td>
              <td><span class="badge"><?= e($q['status']) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <h3>Recent Contact Messages</h3>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Sender</th><th>Subject</th><th>Status</th></tr></thead>
        <tbody>
          <?php if (empty($recentContacts)): ?>
            <tr><td colspan="3">No contact messages yet.</td></tr>
          <?php else: foreach ($recentContacts as $c): ?>
            <tr>
              <td><strong><?= e($c['name']) ?></strong><br><small><?= e($c['email']) ?></small></td>
              <td><?= e($c['subject'] ?: 'General') ?></td>
              <td><span class="badge"><?= e($c['status']) ?></span></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
