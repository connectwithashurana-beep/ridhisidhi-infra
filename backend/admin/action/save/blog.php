<?php
$tablename= "user_product";
require "../../../config/require_login.php";
require_once "../../../config/config.php";
if (isset($_POST['ActionController']) && $_POST['ActionController'] === "AddData") {
    $productName = htmlspecialchars(trim($_POST['productName']), ENT_QUOTES, 'UTF-8');
    $customUrl = htmlspecialchars(trim($_POST['customUrl']), ENT_QUOTES, 'UTF-8');
    $selectcategory = htmlspecialchars(trim($_POST['selectcategory']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($productName).$customUrl;
    $imageAlt = htmlspecialchars(trim($_POST['imageAlt']), ENT_QUOTES, 'UTF-8');
    $imageTitle = htmlspecialchars(trim($_POST['imageTitle']), ENT_QUOTES, 'UTF-8');
    // $imageUrl  htmlspecialchars(trim($_POST['imageUrl']), ENT_QUOTES, 'UTF-8');
    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    $longDesc = htmlspecialchars($_POST['longDesc']); // Same here
    $metaTitle = htmlspecialchars(trim($_POST['metaTitle']), ENT_QUOTES, 'UTF-8');
    $metaKeywords = htmlspecialchars(trim($_POST['metaKeywords']), ENT_QUOTES, 'UTF-8');
    $metaContent = htmlspecialchars(trim($_POST['metaContent']), ENT_QUOTES, 'UTF-8');
    $imagePath = '';

    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }

    // Check if image is uploaded
    // if (!isset($_FILES['productImage']) || $_FILES['productImage']['error'] != 0) {
    //     echo json_encode(['status' => 'error', 'message' => 'Product image is required']);
    //     exit;
    // }

    // Handle file upload
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
        $file = $_FILES['productImage'];
        $uploadDir = '../../uploads/product/'; // Directory to store the uploaded file

        // Generate a unique file name
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadFile = $uploadDir . $uniqueFileName;

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif' , 'image/webp'];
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

    $existingProduct = $db->selectData('user_product', $conditions); // Correct table name
    if ($existingProduct) {
        echo json_encode(['status' => 'error', 'message' => 'Product name already exists']);
        exit;
    }

    // Prepare data to insert
    $dataToInsert = [
        'title' => $productName,
        'p_id' => $selectcategory,
        'main_url' => $customUrl,
        'img' => $imagePath,
        'img_alt' => $imageAlt,
        'image_url' => '',
        'img_title' => $imageTitle,
        'short_desc' => $shortDesc,
        'long_desc' => $longDesc,
        'm_stets' => 1,
        'h_stets' => 1,
        'f_stets' => 1,
        'meta_title' => $metaTitle,
        'meta_content' => $metaContent,
        'meta_keyword' => $metaKeywords,
        'create_at' => date('Y-m-d H:i:s'), // Updated to current datetime
    ];

    // Insert data into database
    $insertedId = $db->insertData("user_product", $dataToInsert);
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
    $customUrls = htmlspecialchars(trim($_POST['customUrl']), ENT_QUOTES, 'UTF-8');
    $customUrl = $db->createSlug($customUrls);
    $selectcategory = htmlspecialchars(trim($_POST['selectcategory']), ENT_QUOTES, 'UTF-8');
    $imageAlt = htmlspecialchars(trim($_POST['imageAlt']), ENT_QUOTES, 'UTF-8');
    $imageTitle = htmlspecialchars(trim($_POST['imageTitle']), ENT_QUOTES, 'UTF-8');
    // $imageUrl = htmlspecialchars(trim($_POST['imageUrl']), ENT_QUOTES, 'UTF-8');
    $shortDesc = htmlspecialchars($_POST['shortDesc']); // No need to htmlspecialchars here; CKEditor already handles encoding
    $longDesc = htmlspecialchars($_POST['longDesc']); // Same here
    $metaTitle = htmlspecialchars(trim($_POST['metaTitle']), ENT_QUOTES, 'UTF-8');
    $metaKeywords = htmlspecialchars(trim($_POST['metaKeywords']), ENT_QUOTES, 'UTF-8');
    $metaContent = htmlspecialchars(trim($_POST['metaContent']), ENT_QUOTES, 'UTF-8');
    $imagePath = '';

    // Check for required fields
    if (empty($productName)) {
        echo json_encode(['status' => 'error', 'message' => 'Product name is required']);
        exit;
    }



    // Handle file upload
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] == 0) {
        $file = $_FILES['productImage'];
        $uploadDir = '../../uploads/product/'; // Directory to store the uploaded file

        // Generate a unique file name
        $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueFileName = uniqid('img_', true) . '.' . $fileExtension;
        $uploadFile = $uploadDir . $uniqueFileName;

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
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
        'main_url' => $customUrl,
        'img' => $imagePath,
        'p_id'=> $selectcategory,
        'img_alt' => $imageAlt,
        'img_title' => $imageTitle,
        'short_desc' => $shortDesc,
        'long_desc' => $longDesc,
        'meta_title' => $metaTitle,
        'meta_content' => $metaContent,
        'meta_keyword' => $metaKeywords,
        'create_at' => date('Y-m-d H:i:s'), // Updated to current datetime
    ];

    // Insert data into database
    $insertedId = $db->updateData("user_product", $dataToUpdate, $conditions);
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



else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] == "h_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['h_stets'] == 1) ? 0 : 1;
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
        echo json_encode(['status' => 'success', 'message' => 'Stetsssss Update Sussfully...']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed || Please Try Again Later']);
    }
} 


else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] == "m_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['m_stets'] == 1) ? 0 : 1;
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


else if (isset($_POST['action']) && isset($_POST['id']) &&  $_POST['action'] == "f_stets") {
    $id =  $_POST['id'];
    $sid ="";
    $conditions = [
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if($result){
       foreach($result as $row){
        $sid = ($row['f_stets'] == 1) ? 0 : 1;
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
