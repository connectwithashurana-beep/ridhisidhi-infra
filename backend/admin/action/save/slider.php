<?php
$tablename= "user_slider";
require "../../../config/require_login.php";
require_once "../../../config/config.php";
if (isset($_POST['ActionController']) && $_POST['ActionController'] === "AddData" ) {
    $productName = htmlspecialchars(trim($_POST['productName']), ENT_QUOTES, 'UTF-8');
    $selectcategory = htmlspecialchars(trim($_POST['selectcategory']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($_POST['customUrl']);
    $imageAlt = htmlspecialchars(trim($_POST['imageAlt']), ENT_QUOTES, 'UTF-8');
    $imageTitle = htmlspecialchars(trim($_POST['imageTitle']), ENT_QUOTES, 'UTF-8');
    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    
    $imagePath = '';

    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }

    // Check if image is uploaded
    if (!isset($_FILES['productImage']) || $_FILES['productImage']['error'] != 0) {
        echo json_encode(['status' => 'error', 'message' => 'Product image is required']);
        exit;
    }

    // Handle file upload
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
        $file = $_FILES['productImage'];
        $uploadDir = '../../uploads/slider/'; // Directory to store the uploaded file

        // Generate a unique file name
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadFile = $uploadDir . $uniqueFileName;

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
            exit;
        }

        // Validate file size (e.g., max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'message' => 'File size exceeds limit']);
            exit;
        }

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
            $imagePath = $uploadFile;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'File upload failed']);
            exit;
        }
    }


    // Check for duplicate product name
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
        'img_url' => $customUrl,
        'img' => $imagePath,
        'img_alt' => $imageAlt,
        'img_title' => $imageTitle,
        'Short_Desc' => $shortDesc,
        'stets' => $selectcategory,
        'create_at' => date('Y-m-d H:i:s'), // Updated to current datetime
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
}else if (isset($_POST['userid']) && isset($_POST['ActionController']) && $_POST['ActionController'] === "Editdata") {
    $productName = htmlspecialchars(trim($_POST['productName']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($_POST['customUrl']);
    $selectcategory = htmlspecialchars(trim($_POST['selectcategory']), ENT_QUOTES, 'UTF-8');
    $imageAlt = htmlspecialchars(trim($_POST['imageAlt']), ENT_QUOTES, 'UTF-8');
    $imageTitle = htmlspecialchars(trim($_POST['imageTitle']), ENT_QUOTES, 'UTF-8');
    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    $longDesc = htmlspecialchars($_POST['longDesc']); // Same here
    $imagePath = '';

    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }



    // Handle file upload
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
        $file = $_FILES['productImage'];
        $uploadDir = '../../uploads/slider/'; // Directory to store the uploaded file

        // Generate a unique file name
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadFile = $uploadDir . $uniqueFileName;

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid file type']);
            exit;
        }

        // Validate file size (e.g., max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['status' => 'error', 'message' => 'File size exceeds limit']);
            exit;
        }

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
            $imagePath = $uploadFile;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'File upload failed']);
            exit;
        }
    } else {
        $imagePath = $_POST['productImageValue'];
    }


    // Check for duplicate product name
    // $conditions = [
    //     'title' => $productName,
    // ];

    // $existingProduct = $db->selectData('user_product', $conditions); // Correct table name
    // if ($existingProduct) {
    //     echo json_encode(['status' => 'error', 'message' => 'Product name already exists']);
    //     exit;
    // }
    $conditions = [
        'userid' => $_POST['userid'],
    ];

    $dataToUpdate = [
       'title' => $productName,
        'img_url' => $customUrl,
        'img' => $imagePath,
        'img_alt' => $imageAlt,
        'img_title' => $imageTitle,
        'Short_Desc' => $shortDesc,
        'stets' => $selectcategory,
        'update_at' => date('Y-m-d H:i:s'), // Updated to current datetime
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
        $rowsAffected = $db->deleteMultipleData($tablename, 'userid', $idsToDelete);
        echo json_encode(['status' => 'success', 'message' => 'Data Delete Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
}
else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] === "stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['stets'] === 1) ? 0 : 1;
       }
    }
    $dataToUpdate = [
        'stets' => $sid,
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








