<?php
/** Admin Partial: Messages (contact + support) */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$pdo = db();
$contacts = [];
$tickets = [];

if ($pdo !== false) {
    try {
        $stmt = $pdo->query("SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 100");
        $contacts = $stmt->fetchAll();
    } catch (Throwable $e) {}

    try {
        $stmt = $pdo->query("SELECT * FROM support_tickets ORDER BY created_at DESC LIMIT 100");
        $tickets = $stmt->fetchAll();
    } catch (Throwable $e) {}
}
?>

<div style="display:flex;gap:12px;margin-bottom:24px;">
  <button class="admin-btn admin-btn-primary" onclick="document.getElementById('contactsSection').style.display='';document.getElementById('ticketsSection').style.display='none';this.classList.add('active');this.nextElementSibling.classList.remove('active')">
    <i class="fas fa-envelope"></i> Contact Messages (<?= count($contacts) ?>)
  </button>
  <button class="admin-btn" onclick="document.getElementById('ticketsSection').style.display='';document.getElementById('contactsSection').style.display='none';this.classList.add('active');this.previousElementSibling.classList.remove('active')">
    <i class="fas fa-ticket-alt"></i> Support Tickets (<?= count($tickets) ?>)
  </button>
</div>

<!-- Contact Messages -->
<div id="contactsSection">
  <?php if (empty($contacts)): ?>
    <p style="color:#888;padding:20px;">No contact messages yet.</p>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($contacts as $c): ?>
        <tr>
          <td><strong><?= e($c['name'] ?? '') ?></strong></td>
          <td><?= e($c['email'] ?? '') ?></td>
          <td><?= e($c['subject'] ?? '—') ?></td>
          <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;font-size:12px;"><?= e($c['message'] ?? '') ?></td>
          <td style="font-size:11px;"><?= e($c['created_at'] ?? '') ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?php endif ?>
</div>

<!-- Support Tickets -->
<div id="ticketsSection" style="display:none;">
  <?php if (empty($tickets)): ?>
    <p style="color:#888;padding:20px;">No support tickets yet.</p>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th>Ticket ID</th><th>Name</th><th>Email</th><th>Category</th><th>Priority</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($tickets as $t): ?>
        <tr>
          <td><strong><?= e($t['id'] ?? '') ?></strong></td>
          <td><?= e($t['name'] ?? '') ?></td>
          <td><?= e($t['email'] ?? '') ?></td>
          <td><?= e($t['category'] ?? '—') ?></td>
          <td><?= e($t['priority'] ?? 'Medium') ?></td>
          <td><span class="status-badge"><?= e($t['status'] ?? 'Open') ?></span></td>
          <td style="font-size:11px;"><?= e($t['created_at'] ?? '') ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?php endif ?>
</div>
