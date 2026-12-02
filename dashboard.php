<?php
require_once 'includes/functions.php'; require_login();
$pdo=db();
$counts=[
'users'=>$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
'students'=>$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(),
'open_services'=>$pdo->query("SELECT COUNT(*) FROM service_requests WHERE status IN ('Pending','In Progress')")->fetchColumn(),
'open_maintenance'=>$pdo->query("SELECT COUNT(*) FROM maintenance_requests WHERE status IN ('Pending','In Progress')")->fetchColumn()
];
$recent=$pdo->query('SELECT sr.id,sr.request_type,sr.status,sr.created_at,u.full_name FROM service_requests sr JOIN users u ON u.id=sr.user_id ORDER BY sr.created_at DESC LIMIT 6')->fetchAll();
page_header('Dashboard');
?>
<div class="page-heading"><div><div class="eyebrow">OVERVIEW</div><h1>Good day, <?=e(current_user()['full_name'])?>.</h1><p class="muted">Here is what is happening across your campus today.</p></div><span class="role-pill"><?=e(current_user()['role'])?></span></div>
<div class="stats-grid">
<div class="stat-card"><span class="stat-icon">♙</span><div class="stat-label">Registered users</div><strong><?=e($counts['users'])?></strong></div>
<div class="stat-card"><span class="stat-icon">▣</span><div class="stat-label">Student records</div><strong><?=e($counts['students'])?></strong></div>
<div class="stat-card"><span class="stat-icon">✉</span><div class="stat-label">Open service requests</div><strong><?=e($counts['open_services'])?></strong></div>
<div class="stat-card"><span class="stat-icon">⚙</span><div class="stat-label">Open maintenance</div><strong><?=e($counts['open_maintenance'])?></strong></div>
</div>
<div class="content-grid"><section class="panel"><div class="panel-head"><div><h2>Recent service requests</h2><p class="muted">Latest submissions from the campus community</p></div><a href="services.php" class="text-link">View all →</a></div>
<?php if(!$recent): ?><p class="empty">No service requests have been submitted yet.</p><?php else: ?><div class="table-wrap"><table><thead><tr><th>Request</th><th>Submitted by</th><th>Status</th><th>Date</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td>#<?=e($r['id'])?> · <?=e($r['request_type'])?></td><td><?=e($r['full_name'])?></td><td><span class="status"><?=e($r['status'])?></span></td><td><?=e(date('M d, Y',strtotime($r['created_at'])))?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<aside class="panel quick-panel"><h2>Quick actions</h2><a class="quick-link" href="services.php"><span>＋</span><div><strong>Submit a service request</strong><small>Ask for campus assistance</small></div></a><a class="quick-link" href="operations.php"><span>⚙</span><div><strong>Report a facility issue</strong><small>Request maintenance support</small></div></a><a class="quick-link" href="users.php"><span>♙</span><div><strong>Manage users</strong><small>View campus accounts</small></div></a></aside></div>
<?php page_footer(); ?>
