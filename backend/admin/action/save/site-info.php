<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";

$number0 = $_POST['number0'];
$number1 = $_POST['number1'];
$usergmailid0 = $_POST['usergmailid0'];
$usergmailid1 = $_POST['usergmailid1'];
$adress = $_POST['adress'];
$fulladress = $_POST['fulladress'];
// $payment_gateway = $_POST['PaymentGateway'];

$fields = [
    'user_number' => $number0,
    'usernumber_optional' => $number1,
    'user_gmail' => $usergmailid0,
    'user_gmail_optional' => $usergmailid1,
    'short_adress' => $adress,
    'long_address' => $fulladress,
    // 'payment_gateway' => $payment_gateway
];


$insertedId = $db->updateData("company_details", $fields, ['id'=> 1]);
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