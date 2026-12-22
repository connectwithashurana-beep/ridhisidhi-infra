<?php
$tablename = 'user_enquery';
require "../../../config/require_login.php";
require_once "../../../config/config.php";
require_once "../../../helpers.php";
$data = [];

// Define the columns to select and the ordering
$columns = '*'; // Select all columns
$orderBy = 'id DESC'; // Order by id, descending
$limit = '';
// Define any conditions (empty in this case)
$conditions = []; 

try {
    // Fetch data from the database
    $result = $db->selectData($tablename, $conditions, $columns, $orderBy,$limit);

    // Initialize the data array
    $data = []; 

    // Check if there are results
    if ($result) {
        foreach ($result as $row) {
            // Build an array with each row's data
            $data[] = array(
                $row['id'],
                e(rs_plain($row['user_name'])),
                '<a href="tel:' . e($row['usre_number']) . '">' . e($row['usre_number']) . '</a>',
                e(rs_plain($row['user_gmail'])),
                e(rs_plain($row['user_city'])),
                e(rs_plain($row['url'])),
                e(rs_plain($row['message'])),
                e($row['create_at']),
                '<div class="form-check form-switch"><input class="form-check-input flexSwitchCheckDefault" type="checkbox" role="switch" aria-label="Done" ' . ($row['stets'] == 1 ? 'checked' : '') . ' data-id="' . (int)$row['id'] . '" data-action="stets"></div>',
                '<div class="d-flex">
                    <button class="btn delete-btn btn-danger btn-sm p-1 mx-2 fs-6 deletebtn" data-id="' . htmlspecialchars($row['id']) . '" data-action="deletedata"><i class="fa fa-trash p-2" aria-hidden="true"></i></button>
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
