<?php
$tablename = "user_location";
require "../../../config/require_login.php";
require_once "../../../config/config.php";
if (isset($_POST['ActionController']) && $_POST['ActionController'] === "AddData") {
    $productName = htmlspecialchars(trim($_POST['productName']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($productName);
    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }
    $conditions = [
        'title' => $productName,
    ];

    $existingProduct = $db->selectData($tablename, $conditions); // Correct table name
    if ($existingProduct) {
        echo json_encode(['status' => 'error', 'message' => 'Product name already exists']);
        exit;
    }

    // Prepare data to insert
    $dataToInsert = [
        'title' => $productName,
        'url' => $customUrl,
        'create_at' => time(),
        'stets'=> 1,
    ];

    // Insert data into database
    $insertedId = $db->insertData($tablename, $dataToInsert);
    if ($insertedId) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data inserted successfully',
            'insertedId' => $insertedId // Return the inserted ID
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database insert failed']);
    }
} else if (isset($_POST['userid']) && isset($_POST['ActionController']) && $_POST['ActionController'] === "Editdata") {
    $productName = htmlspecialchars(trim($_POST['productName']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($productName);


    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }

    $conditions = [
        'id' => $_POST['userid'],
    ];

    $dataToUpdate = [
        'title' => $productName,
        'url' => $customUrl,
    ];

    // Insert data into database
    $insertedId = $db->updateData($tablename, $dataToUpdate, $conditions);
    if ($insertedId) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data Update successfully',
            'insertedId' => $insertedId // Return the inserted ID
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database insert failed']);
    }
} 

else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "deletedata") {
    $did =  $_POST['id'];
    $idsToDelete = [$did];
    try {
        $rowsAffected = $db->deleteMultipleData($tablename, 'id', $idsToDelete);
        echo json_encode(['status' => 'success', 'message' => 'Data Delete Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
} else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "stets") {
    $id =  $_POST['id'];
    $sid = "";
    $conditions = [
        'id' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if ($result) {
        foreach ($result as $row) {
            $sid = ($row['stets'] === 1) ? 0 : 1;
        }
    }
    $dataToUpdate = [
        'stets' => $sid,
    ];
    $conditions = [
        'id' => $id
    ];
    try {
        $rowsAffected = $db->updateData($tablename, $dataToUpdate, $conditions);
        echo json_encode(['status' => 'success', 'message' => 'Stets Update Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
}
