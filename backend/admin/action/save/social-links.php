<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";

$facebook = $_POST['Facebook'];
$linkedin = $_POST['Linkdin'];
$instagram = $_POST['Instagram'];
$whatsapp = $_POST['Whatsapp'];
$youtube = $_POST['Youtube'];
$twitter = $_POST['Twitter'];
// $payment_gateway = $_POST['PaymentGateway'];

$fields = [
    'usre_facebook' => $facebook,
    'user_linkdin' => $linkedin,
    'user_instagram' => $instagram,
    'user_whatapps' => $whatsapp,
    'user_youtube' => $youtube,
    'user_twitter' => $twitter,
    // 'payment_gateway' => $payment_gateway
];


$insertedId = $db->updateData("social_links", $fields, ['id' => 1]);
if ($insertedId) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Data Update successfully',
        'insertedId' => $insertedId // Return the inserted ID
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database insert failed']);
}

?>