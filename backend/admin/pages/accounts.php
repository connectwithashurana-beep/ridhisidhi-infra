<?php
// Admin logins and website users.
require "../../config/require_login.php";
$db->createMemberTables();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post = [];
    foreach (['action', 'id', 'userid', 'password'] as $field) $post[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    $id = (int)$post['id'];
    $error = '';
    $done = '';
    $hash = '';
    if (in_array($post['action'], ['admin_add', 'admin_password', 'member_password'], true)) {
        if (strlen($post['password']) < 10 || strlen($post['password']) > 72) $error = 'The password needs 10 to 72 characters.';
        else $hash = password_hash($post['password'], PASSWORD_DEFAULT);
    }
    if (!$error) switch ($post['action']) {
        case 'admin_add':
            if (!preg_match('/^[A-Za-z0-9._@-]{3,50}$/', $post['userid'])) { $error = 'The ID needs 3 to 50 letters, numbers or . _ @ -'; break; }
            if ($db->selectData('users', ['userid' => $post['userid']])) { $error = 'This ID already exists.'; break; }
            $db->widenPasswordColumn();
            $db->insertData('users', ['id' => 1 + (int)$db->selectData('users', [], 'MAX(id) AS m')[0]['m'], 'userid' => $post['userid'], 'password' => $hash, 'verify' => '']);
            $done = 'Admin ' . $post['userid'] . ' created. They can log in now.';
            break;
        case 'admin_password':
            $db->widenPasswordColumn();
            $db->updateData('users', ['password' => $hash], ['id' => $id]);
            if ($id === (int)$adminLogin['id']) $_SESSION['userkey'] = sha1($hash);
            $done = 'Admin password changed.';
            break;
        case 'admin_delete':
            if ($id === (int)$adminLogin['id']) { $error = 'You cannot delete the ID you are using.'; break; }
            $db->deleteMultipleData('users', 'id', [$id]);
            $done = 'Admin deleted.';
            break;
        case 'member_password':
            $db->updateData('members', ['password' => $hash], ['id' => $id]);
            $done = 'User password changed. Tell the user the new one.';
            break;
        case 'member_block':
        case 'member_unblock':
            $db->updateData('members', ['active' => $post['action'] === 'member_unblock' ? 1 : 0], ['id' => $id]);
            $done = $post['action'] === 'member_unblock' ? 'User unblocked.' : 'User blocked.';
            break;
        case 'member_delete':
            $db->deleteMultipleData('members', 'id', [$id]);
            $db->deleteMultipleData('member_items', 'member_id', [$id]);
            $done = 'User deleted. Their properties are still in Properties.';
            break;
    }
    $_SESSION['adminflash'] = [$error ?: $done, $error === ''];
    header('Location: accounts.php');
    exit;
}
$flash = $_SESSION['adminflash'] ?? null;
unset($_SESSION['adminflash']);

$form = function ($action, $id, $label, $class, $confirm = '') { ?>
    <form method="post" class="d-inline" <?= $confirm ? 'data-confirm="' . e($confirm) . '"' : '' ?>><input type="hidden" name="id" value="<?= (int)$id ?>"><button class="btn btn-sm <?= $class ?>" name="action" value="<?= $action ?>"><?= $label ?></button></form>
<?php };
$password = function ($action, $id, $who) { ?>
    <details class="d-inline-block"><summary class="btn btn-sm btn-light">New password</summary>
        <form method="post" class="d-flex gap-2 mt-2"><input type="hidden" name="action" value="<?= $action ?>"><input type="hidden" name="id" value="<?= (int)$id ?>"><input class="form-control form-control-sm" type="password" name="password" minlength="10" maxlength="72" autocomplete="new-password" aria-label="New password for <?= e($who) ?>" required><button class="btn btn-sm btn-primary">Save</button></form>
    </details>
<?php };
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/topbar.php";
?>
<div class="container"><div class="page-inner">
    <h3 class="fw-bold mb-3">Admins &amp; Users</h3>
    <?php if ($flash): ?><div class="alert alert-<?= $flash[1] ? 'success' : 'danger' ?>" role="alert"><?= e($flash[0]) ?></div><?php endif; ?>
    <div class="card"><div class="card-body">
        <h4>Admin logins</h4>
        <p class="text-muted">Every admin here has full control of the website.</p>
        <form method="post" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="action" value="admin_add">
            <div class="col-md-4"><label class="form-label" for="userid">New admin ID</label><input class="form-control" id="userid" name="userid" pattern="[A-Za-z0-9._@\-]{3,50}" title="3 to 50 letters, numbers or . _ @ -" autocomplete="off" required></div>
            <div class="col-md-4"><label class="form-label" for="password">Password (10 characters or more)</label><input class="form-control" type="password" id="password" name="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
            <div class="col-md-4"><button class="btn btn-primary">Create admin</button></div>
        </form>
        <div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($db->selectData('users') as $row): $self = $row['id'] == $adminLogin['id']; ?>
                <tr><td><b><?= e(rs_plain($row['userid'])) ?></b><?= $self ? ' (you)' : '' ?></td>
                    <td><?php $password('admin_password', $row['id'], $row['userid']); if (!$self) $form('admin_delete', $row['id'], 'Delete', 'btn-danger', 'Delete this admin login?'); ?></td></tr>
            <?php endforeach; ?>
        </tbody></table></div>
    </div></div>
    <div class="card"><div class="card-body">
        <h4>Website users</h4>
        <?php $members = $db->selectData('members', [], '*', 'id DESC'); if (!$members): ?><p>No one has registered yet.</p><?php else: ?>
        <div class="table-responsive"><table class="table" id="memberTable"><thead><tr><th>Name</th><th>Contact</th><th>Joined</th><th>Properties</th><th>Status</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($members as $row): $active = $row['active'] == 1; $properties = rs_member_items($db, $row, 'property'); ?>
                <tr><td><b><?= e(rs_plain($row['name'])) ?></b></td>
                    <td><?= e(rs_plain($row['email'])) ?><br><a href="tel:+91<?= e($row['mobile']) ?>"><?= e($row['mobile']) ?></a></td>
                    <td><?= e(date('d M Y', strtotime($row['created_at']))) ?></td>
                    <td><?php foreach ($properties as $propertyId): ?><a href="property-form.php?id=<?= $propertyId ?>">#<?= $propertyId ?></a> <?php endforeach; ?><?= $properties ? '' : '0' ?></td>
                    <td><?= $active ? 'Active' : 'Blocked' ?></td>
                    <td><?php $password('member_password', $row['id'], rs_plain($row['name']));
                        $active ? $form('member_block', $row['id'], 'Block', 'btn-warning') : $form('member_unblock', $row['id'], 'Unblock', 'btn-success');
                        $form('member_delete', $row['id'], 'Delete', 'btn-danger', 'Delete this user account? This cannot be undone.'); ?></td></tr>
            <?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </div></div>
</div></div>
<?php include "../layout/footer.php"; ?>
<script>
    if (document.getElementById('memberTable')) $('#memberTable').DataTable({ order: [] });
    document.addEventListener('submit', function (event) {
        const text = event.target.dataset.confirm;
        if (text && !confirm(text)) event.preventDefault();
    });
</script>
