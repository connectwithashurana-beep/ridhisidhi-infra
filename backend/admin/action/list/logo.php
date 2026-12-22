<?php
$tablename = 'user_logo';
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$data = [];

try {
    $result = $db->selectData($tablename);
    $data = []; // Initialize the data array

    // Check if there are results
    if ($result) {
        foreach ($result as $row) {
            // Build an array with each row's data
            $data[] = array(
                $row['id'],
                '<img src="' . e(rs_upload($row['img_logo'])) . '" alt="Current logo" style="max-width:220px;max-height:90px">',
                '<div class="d-flex">
                    <button class="btn btn-warning btn-sm p-1 mx-2 fs-6 openmodel" data-bs-toggle="modal" data-id="' . $row['id'] . '" data-action="EditData" data-bs-target="#exampleModal"><i class="fas fa-edit p-2"></i>Change logo</button>
                </div>'
            );
        }
    }

    // Set content type to JSON
    header('Content-Type: application/json');

    // Output JSON data
    echo json_encode($data);
} catch (PDOException $e) {
    // Handle database errors
    echo json_encode(array('error' => 'Selection failed: ' . $e->getMessage()));
}


// Close the database connection
$db->close();
