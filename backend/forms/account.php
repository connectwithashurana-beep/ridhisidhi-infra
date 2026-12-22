<?php
// Register, login, and everything a visitor changes in their account.
session_start();
require '../config/config.php';
require '../helpers.php';

function account_go($page, $message = '', $ok = false)
{
    global $BASE_URL;
    if ($message !== '') $_SESSION['flash'] = ['text' => $message, 'ok' => $ok];
    header('Location: ' . $BASE_URL . $page);
    exit;
}

// The page a visitor wanted before logging in, or their account
function account_next()
{
    $page = $_SESSION['after_login'] ?? 'account';
    unset($_SESSION['after_login']);
    return $page;
}

function account_login($row)
{
    session_regenerate_id(true);
    $_SESSION['member'] = (int)$row['id'];
    $_SESSION['memberkey'] = sha1($row['password']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') account_go('account');
if (!rs_same_origin()) {
    http_response_code(403);
    exit('Request refused.');
}
$db->createMemberTables();

$post = [];
foreach (['action', 'name', 'email', 'mobile', 'password', 'repeat', 'current', 'id', 'website'] as $field) {
    $post[$field] = is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
}
$name = rs_clean($post['name']);
$email = strtolower(trim($post['email']));
$mobile = rs_phone($post['mobile']);
$byEmail = function ($email) use ($db) {
    return $db->selectData('members', ['email' => e($email)])[0] ?? null; // stored escaped
};
$contactError = function () use ($name, $mobile) {
    if ($name === '' || mb_strlen($name) > 100) return 'Please enter your name.';
    return preg_match('/^\d{10}$/', $mobile) ? '' : 'Please enter a 10 digit mobile number.';
};

if ($post['action'] === 'register') {
    if ($post['website'] !== '') account_go(''); // hidden field, only bots fill it
    $_SESSION['old'] = ['name' => $name, 'email' => $email, 'mobile' => $mobile];
    $error = $contactError();
    if (!$error && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen(e($email)) > 190)) $error = 'Please enter a valid email address.';
    $error = $error ?: rs_password_error($post['password'], $post['repeat']);
    if (!$error && $byEmail($email)) $error = 'An account with this email already exists. Please log in.';
    if ($error) account_go('register', $error);
    $db->insertData('members', ['name' => $name, 'email' => $email, 'mobile' => $mobile, 'password' => password_hash($post['password'], PASSWORD_DEFAULT)]);
    unset($_SESSION['old']);
    account_login($byEmail($email));
    account_go(account_next(), 'Welcome! Your account is ready.', true);
}

if ($post['action'] === 'login') {
    $row = $byEmail($email);
    if (!$row || !password_verify($post['password'], $row['password'])) {
        sleep(1); // slows down password guessing
        $_SESSION['old'] = ['email' => $email];
        account_go('login', 'Wrong email or password.');
    }
    if ($row['active'] != 1) account_go('login', 'This account is blocked. Please contact us.');
    unset($_SESSION['old']);
    account_login($row);
    account_go(account_next());
}

if ($post['action'] === 'logout') {
    unset($_SESSION['member'], $_SESSION['memberkey']);
    account_go('');
}

$member = rs_member($db);
$id = (int)$post['id'];

if ($post['action'] === 'favourite') {
    header('Content-Type: application/json');
    if (!$member) {
        http_response_code(401);
        exit('{}');
    }
    $saved = in_array($id, rs_member_items($db, $member, 'favourite'), true);
    if ($saved) {
        $db->removeMemberItem($member['id'], 'favourite', $id);
    } else {
        if (!$db->selectData('user_category', ['userid' => $id, 'm_stets' => 1])) {
            http_response_code(404);
            exit('{}');
        }
        rs_member_link($db, $member, 'favourite', $id);
    }
    exit(json_encode(['saved' => !$saved]));
}

if (!$member) account_go('login', 'Please log in first.');

if ($post['action'] === 'profile') {
    if ($error = $contactError()) account_go('account/profile', $error);
    $db->updateData('members', ['name' => e($name), 'mobile' => $mobile], ['id' => $member['id']]);
    account_go('account/profile', 'Profile saved.', true);
}

if ($post['action'] === 'password') {
    if (!password_verify($post['current'], $member['password'])) {
        sleep(1);
        account_go('account/profile', 'The current password is wrong.');
    }
    if ($error = rs_password_error($post['password'], $post['repeat'])) account_go('account/profile', $error);
    $db->updateData('members', ['password' => password_hash($post['password'], PASSWORD_DEFAULT)], ['id' => $member['id']]);
    account_login($db->selectData('members', ['id' => $member['id']])[0]);
    account_go('account/profile', 'Password changed.', true);
}

if ($post['action'] === 'delete_property') {
    $row = in_array($id, rs_member_items($db, $member, 'property'), true) ? ($db->selectData('user_category', ['userid' => $id])[0] ?? null) : null;
    if (!$row) account_go('account/properties', 'This property is not in your account.');
    rs_delete_property($db, $row);
    $db->removeMemberItem($member['id'], 'property', $id);
    account_go('account/properties', 'Property deleted.', true);
}

account_go('account');
