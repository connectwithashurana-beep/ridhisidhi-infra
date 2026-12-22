<?php
$tablename = 'user_category';
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$data = [];

try {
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
                $row['userid'],
                '<a href="categories.php?id=' . $row['userid'] . '">' . $row['title'] . '</a>',
                '<div class="form-check form-switch">
                    <input class="form-check-input flexSwitchCheckDefault" type="checkbox" role="switch" ' . ($row['h_stets'] == 1 ? 'checked' : '') . ' id="flexSwitchCheckDefault1" data-id="' . $row['userid'] . '" data-action="h_stets">
                </div>',
                '<div class="form-check form-switch">
                    <input class="form-check-input flexSwitchCheckDefault" type="checkbox" role="switch" ' . ($row['m_stets'] == 1 ? 'checked' : '') . ' id="flexSwitchCheckDefault2" data-id="' . $row['userid'] . '" data-action="m_stets">
                </div>',
                '<div class="form-check form-switch">
                    <input class="form-check-input flexSwitchCheckDefault" type="checkbox" role="switch" ' . ($row['f_stets'] == 1 ? 'checked' : '') . ' id="flexSwitchCheckDefault3" data-id="' . $row['userid'] . '" data-action="f_stets">
                </div>',
                '<div class="d-flex">
                <button class="btn btn-primary btn-sm p-1 mx-2 fs-6 openmodel" data-bs-toggle="modal" data-id="' . $row['userid'] . '" data-action="AddGallery" data-bs-target="#exampleModal"><i class="fas fa-plus p-2"></i></button>
                
                    <a href="gallery.php?id='.$row['userid'].'" class="btn btn-warning btn-sm p-1 mx-2 fs-6" ><i class="fas fa-share p-2"></i></a>
                    <button class="btn btn-warning btn-sm p-1 mx-2 fs-6 openmodel" data-bs-toggle="modal" data-id="' . $row['userid'] . '" data-action="EditData" data-bs-target="#exampleModal"><i class="fas fa-edit p-2"></i></button>
                    <button class="btn delete-btn btn-danger btn-sm p-1 mx-2 fs-6 deletebtn" data-id="' . $row['userid'] . '" data-action="deletedata"><i class="fa fa-trash p-2" aria-hidden="true"></i></button>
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


?>