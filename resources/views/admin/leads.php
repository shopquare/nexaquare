<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Leads &amp; Quotes</span></div>
<h1 style="margin-bottom:18px;">Leads, Inquiries &amp; Subscribers</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<h3>Quote Requests (<?= (int) $quotes['total'] ?>)</h3>
<div class="admin-table-wrap" style="margin-bottom:28px;">
  <table class="admin-table">
    <thead><tr><th>Client</th><th>Service</th><th>Details</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php if (empty($quotes['items'])): ?>
        <tr><td colspan="5">No quote requests yet.</td></tr>
      <?php else: foreach ($quotes['items'] as $q): ?>
        <tr>
          <td data-label="Client"><div><strong><?= e($q['name']) ?></strong><br><small><?= e($q['email']) ?></small></div></td>
          <td data-label="Service"><?= e($q['service']) ?></td>
          <td data-label="Details"><?= e($q['details']) ?></td>
          <td data-label="Status">
            <form action="<?= e(url('/admin/quotes/' . $q['id'] . '/status')) ?>" method="post" style="display:flex; gap:6px; align-items:center;">
              <?= csrf_field() ?>
              <select name="status" aria-label="Quote status" class="form-control" style="padding:4px 8px; font-size:13px; width:auto;">
                <?php foreach (['new', 'reviewing', 'quoted', 'closed'] as $st): ?>
                  <option value="<?= $st ?>" <?= $q['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-outline btn-sm" type="submit">Save</button>
            </form>
          </td>
          <td data-label="Date"><small><?= e($q['created_at']) ?></small></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<h3>Contact Messages (<?= (int) $contacts['total'] ?>)</h3>
<div class="admin-table-wrap" style="margin-bottom:28px;">
  <table class="admin-table">
    <thead><tr><th>Sender</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
    <tbody>
      <?php if (empty($contacts['items'])): ?>
        <tr><td colspan="4">No contact messages yet.</td></tr>
      <?php else: foreach ($contacts['items'] as $c): ?>
        <tr>
          <td data-label="Sender"><div><strong><?= e($c['name']) ?></strong><br><small><?= e($c['email']) ?></small></div></td>
          <td data-label="Subject"><?= e($c['subject']) ?></td>
          <td data-label="Message"><?= e($c['message']) ?></td>
          <td data-label="Date"><small><?= e($c['created_at']) ?></small></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px;">
  <h3 style="margin:0;">Newsletter Subscribers (<?= count($subscribers) ?>)</h3>
  <?php if (!empty($subscribers)): ?>
    <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/subscribers/export')) ?>">Export CSV</a>
  <?php endif; ?>
</div>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Email</th><th>Status</th><th>Subscribed At</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (empty($subscribers)): ?>
        <tr><td colspan="4">No subscribers yet.</td></tr>
      <?php else: foreach ($subscribers as $sub): ?>
        <?php $isSubscribed = ($sub['status'] ?? '') === 'subscribed'; ?>
        <tr>
          <td data-label="Email"><?= e($sub['email']) ?></td>
          <td data-label="Status"><span class="badge"><?= e($sub['status']) ?></span></td>
          <td data-label="Subscribed"><small><?= e($sub['created_at']) ?></small></td>
          <td data-label="Actions">
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <form action="<?= e(url('/admin/subscribers/' . $sub['id'] . '/toggle')) ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button class="btn btn-outline btn-sm" type="submit"><?= $isSubscribed ? 'Unsubscribe' : 'Resubscribe' ?></button>
              </form>
              <form action="<?= e(url('/admin/subscribers/' . $sub['id'] . '/delete')) ?>" method="post" style="margin:0;" onsubmit="return confirm('Remove this subscriber?');">
                <?= csrf_field() ?>
                <button class="btn btn-outline btn-sm" type="submit" style="color:#c62828; border-color:#f5c2c7;">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
