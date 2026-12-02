<?php
require_once 'includes/functions.php';require_login();
if(!in_array(current_user()['role'],['Administrator','Registrar Staff'],true)){http_response_code(403);page_header('Access denied');echo '<section class="panel"><h2>Access restricted</h2><p>You do not have permission to view user management.</p></section>';page_footer();exit;}
$users=db()->query('SELECT id,full_name,email,role,status,created_at FROM users ORDER BY created_at DESC')->fetchAll();
page_header('User Management');?>
<div class="page-heading"><div><div class="eyebrow">ADMINISTRATION</div><h1>User Management</h1><p class="muted">Campus accounts and assigned access roles.</p></div></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th></tr></thead><tbody><?php foreach($users as $u):?><tr><td><?=e($u['full_name'])?></td><td><?=e($u['email'])?></td><td><?=e($u['role'])?></td><td><span class="status"><?=e($u['status'])?></span></td><td><?=e(date('M d, Y',strtotime($u['created_at'])))?></td></tr><?php endforeach;?></tbody></table></div></section>
<?php page_footer();?>
