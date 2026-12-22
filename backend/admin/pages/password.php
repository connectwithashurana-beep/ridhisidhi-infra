<?php
require "../../config/require_login.php";
$message = '';
$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $db->selectData('users', ['userid' => $_SESSION['userids']])[0] ?? ['password' => ''];
    $current = (string)($_POST['current'] ?? '');
    $new = (string)($_POST['new'] ?? '');
    if (!password_verify($current, $user['password']) && !hash_equals($user['password'], $current)) {
        sleep(1);
        $message = 'The current password is wrong.';
    } elseif (strlen($new) < 10 || strlen($new) > 72) {
        $message = 'The new password needs 10 to 72 characters.';
    } elseif ($new !== ($_POST['repeat'] ?? '')) {
        $message = 'The two new passwords are different.';
    } else {
        $db->widenPasswordColumn();
        $db->updateData('users', ['password' => password_hash($new, PASSWORD_DEFAULT)], ['userid' => $_SESSION['userids']]);
        $_SESSION['userkey'] = sha1($db->selectData('users', ['userid' => $_SESSION['userids']])[0]['password']);
        $ok = true;
        $message = 'Password changed. Use the new one next time you log in. Other devices are logged out.';
    }
}
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/topbar.php";
?>
<div class="container"><div class="page-inner"><div class="card" style="max-width:480px"><div class="card-body">
    <h3 class="fw-bold">Change password</h3>
    <?php if ($message): ?><div class="alert alert-<?= $ok ? 'success' : 'danger' ?>" role="alert"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <?php foreach (['current' => ['Current password', 'current-password'], 'new' => ['New password (10 characters or more)', 'new-password'], 'repeat' => ['New password again', 'new-password']] as $name => [$label, $fill]): ?>
            <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
            <input class="form-control mb-3" type="password" id="<?= $name ?>" name="<?= $name ?>" autocomplete="<?= $fill ?>" <?= $name === 'current' ? '' : 'minlength="10" maxlength="72"' ?> required>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit">Change password</button>
    </form>
</div></div></div></div>
<?php include "../layout/footer.php"; ?>
