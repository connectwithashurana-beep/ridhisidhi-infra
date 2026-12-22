<?php
$tablename= "user_static_page";
require "../../../config/require_login.php";
require_once "../../../config/config.php";
if (isset($_POST['ActionController']) && $_POST['ActionController'] === "AddData") {

    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    $longDesc = htmlspecialchars($_POST['longDesc']); // Same here
    $metaTitle = htmlspecialchars(trim($_POST['metaTitle']), ENT_QUOTES, 'UTF-8');
    $metaKeywords = htmlspecialchars(trim($_POST['metaKeywords']), ENT_QUOTES, 'UTF-8');
    $metaContent = htmlspecialchars(trim($_POST['metaContent']), ENT_QUOTES, 'UTF-8');



    // Prepare data to insert
    $dataToInsert = [
        'short_desc' => $shortDesc,
        'long_desc' => $longDesc,
        'meta_title' => $metaTitle,
        'meta_content' => $metaContent,
        'meta_keyword' => $metaKeywords,
        'Update_at' => date('Y-m-d H:i:s'), // Updated to current datetime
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

    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    $longDesc = htmlspecialchars($_POST['longDesc']); // Same here
    $metaTitle = htmlspecialchars(trim($_POST['metaTitle']), ENT_QUOTES, 'UTF-8');
    $metaKeywords = htmlspecialchars(trim($_POST['metaKeywords']), ENT_QUOTES, 'UTF-8');
    $metaContent = htmlspecialchars(trim($_POST['metaContent']), ENT_QUOTES, 'UTF-8');

    $conditions = [
        'id' => $_POST['userid'],
    ];

    $dataToUpdate = [
        'short_desc' => $shortDesc,
        'long_desc' => $longDesc,
        'meta_title' => $metaTitle,
        'meta_content' => $metaContent,
        'meta_keyword' => $metaKeywords,
        'Update_at' => date('Y-m-d H:i:s'), // Updated to current datetime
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
} else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "deletedata") {
    $did =  $_POST['id'];
    $idsToDelete = [$did];
    try {
        $rowsAffected = $db->deleteMultipleData('user_product', 'userid', $idsToDelete);
        echo json_encode(['status' => 'success', 'message' => 'Data Delete Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
} 



else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "h_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['h_stets'] === 1) ? 0 : 1;
       }
    }
    $dataToUpdate = [
        'h_stets' => $sid,
    ];
    $conditions = [
        'userid' => $id
    ];
    try {
        $rowsAffected = $db->updateData($tablename, $dataToUpdate, $conditions);
        echo json_encode(['status' => 'success', 'message' => 'Stets Update Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
} 


else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "m_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['m_stets'] === 1) ? 0 : 1;
       }
    }
    $dataToUpdate = [
        'm_stets' => $sid,
    ];
    $conditions = [
        'userid' => $id
    ];
    try {
        $rowsAffected = $db->updateData($tablename, $dataToUpdate, $conditions);
        echo json_encode(['status' => 'success', 'message' => 'Stets Update Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
} 


else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "f_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['f_stets'] === 1) ? 0 : 1;
       }
    }
    $dataToUpdate = [
        'f_stets' => $sid,
    ];
    $conditions = [
        'userid' => $id
    ];
    try {
        $rowsAffected = $db->updateData($tablename, $dataToUpdate, $conditions);
        echo json_encode(['status' => 'success', 'message' => 'Stets Update Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
}
