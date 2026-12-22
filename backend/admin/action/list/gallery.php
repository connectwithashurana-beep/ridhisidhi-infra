<?php
$tablename = 'gallery';
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$data = [];

try {
    // $result = $db->selectData($tablename);
    if($_GET['id'] == 0){
        $conditions = [
            'p_id' => 0,
        ];
        $result = $db->selectData($tablename , $conditions);
    }else{
        $conditions = [
            'p_id' => $_GET['id'],
        ];
        $result = $db->selectData($tablename, $conditions); 
    }
    
    
    $data = []; // Initialize the data array

    // Check if there are results
    if ($result) {
        foreach ($result as $row) {
            // Build an array with each row's data
            $data[] = array(
                $row['id'],
                '<a href="">' . $row['img'] . '</a>',
                 $row['img_ait'],
                 $row['img_title'],
                '<div class="d-flex">
                    <button class="btn btn-warning btn-sm p-1 mx-2 fs-6 openmodel" data-bs-toggle="modal" data-id="' . $row['id'] . '" data-action="EditData" data-bs-target="#exampleModal"><i class="fas fa-edit p-2"></i></button>
                    <button class="btn delete-btn btn-danger btn-sm p-1 mx-2 fs-6 deletebtn" data-id="' . $row['id'] . '" data-action="deletedata"><i class="fa fa-trash p-2" aria-hidden="true"></i></button>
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
