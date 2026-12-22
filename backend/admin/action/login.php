<?php
// Start session
session_start();
require_once "../../config/config.php";

// Sanitize and retrieve POST data
$userid = (string)($_POST['username'] ?? '');
$userpassword = (string)($_POST['password'] ?? '');

// Prepare conditions for selecting user data
$conditions = array('userid' => $userid);
$existingData = $db->selectData('users', $conditions, '*'); // Assuming 'users' is your table name

// Check if user data was found
if ($existingData) {
    foreach ($existingData as $user) { // Iterate over each user (assuming $existingData is an array of users)
        // Older passwords are stored as plain text until they are changed in the panel
        if (password_verify($userpassword, $user['password']) || hash_equals($user['password'], $userpassword)) {
            session_regenerate_id(true);
            // Set session variables
            $_SESSION['userkey'] = sha1($user['password']);
            $_SESSION['userids'] = $user['userid']; // Example session variable

            echo "RU"; // Login successful
            exit; // Exit to prevent further execution
        }
    }
    sleep(1); // slows down password guessing
    echo "WE"; // Incorrect password
} else {
    echo "NF"; // User not found
}
?>
