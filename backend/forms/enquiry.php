<?php
require '../config/config.php';
require '../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $BASE_URL . 'contact-us');
    exit;
}

$enquiry = rs_save_enquiry($db, rs_contact_input());
rs_member_link($db, rs_member($db), 'enquiry', $enquiry);
header('Location: ' . $BASE_URL . 'success-page');
