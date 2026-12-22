<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="user_location";
$id = isset($_POST['id']) ? $_POST['id'] : null;
$action = isset($_POST['action']) ? $_POST['action'] : null;
$alldata = $db->selectData($tablename);
if ($action === "AddData") {
    echo '
        <form id="formdata">
            <div class="row">
                <!-- User ID and Action Controller (Hidden Fields) -->
                <input type="hidden" value="" name="userid">
                <input type="hidden" value="AddData" name="ActionController">
                
                <!-- Product Name -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Title</label>
                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Product Name">
                    </div>
                </div>
            </div>
        </form>';


} else if ($action === "EditData") {
    // Fetch data for editing
    $conditions = [
        'id' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if ($result) {
        foreach ($result as $row) {
            // Escape output to prevent XSS
            $productName = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
            // Display the form with populated data
            echo '
            <form id="formdata" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- User ID and Action Controller (Hidden Fields) -->
                <input type="hidden" value="' . $id . '" name="userid">
                <input type="hidden" value="Editdata" name="ActionController">
                
                <!-- Product Name -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="productName" name="productName" value="' . $productName . '" placeholder="Enter Product Name">
                    </div>
                </div>
            </div>
            </form>';
        }
    } else {
        echo "No data found for editing.";
    }
}
?>
