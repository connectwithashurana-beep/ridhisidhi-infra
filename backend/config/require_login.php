<?php
// Included first by every admin page and endpoint except login.php (the login itself).
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../helpers.php';

$adminLogin = isset($_SESSION['userids']) ? ($db->selectData('users', ['userid' => $_SESSION['userids']])[0] ?? null) : null;
// The key changes with the password, so a deleted admin or an old password is logged out everywhere.
if (!$adminLogin || !hash_equals(sha1($adminLogin['password']), $_SESSION['userkey'] ?? '')) {
    unset($_SESSION['userids'], $_SESSION['userkey']);
    if (strpos($_SERVER['SCRIPT_NAME'], '/admin/pages/') !== false) {
        header('Location: ../index.php');
        exit;
    }
    http_response_code(401);
    exit(json_encode(['status' => 'error', 'message' => 'Please log in again.']));
}
if (!rs_same_origin()) {
    http_response_code(403);
    exit(json_encode(['status' => 'error', 'message' => 'Request refused.']));
}
