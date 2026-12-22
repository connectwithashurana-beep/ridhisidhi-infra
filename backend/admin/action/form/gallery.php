<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="gallery";
$id = isset($_POST['id']) ? $_POST['id'] : null;
$action = isset($_POST['action']) ? $_POST['action'] : null;
$alldata = $db->selectData($tablename);
if ($action === "AddData") {
    echo '
        <form id="formdata" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- User ID and Action Controller (Hidden Fields) -->
                <input type="hidden" value="" name="userid">
                <input type="hidden" value="AddData" name="ActionController">
            
                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Product Images</label>
                        <input type="file" class="form-control" id="productImage" name="productImages[]" accept="image/*" multiple>
                    </div>
                </div>
                
                <!-- Image Alt Tag -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageAlt" class="form-label">Image Alt Tag</label>
                        <input type="text" class="form-control" id="imageAlt" name="imageAlt" placeholder="Enter Image Alt Tag">
                    </div>
                </div>
                
                <!-- Image Title -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageTitle" class="form-label">Image Title</label>
                        <input type="text" class="form-control" id="imageTitle" name="imageTitle" placeholder="Enter Image Title">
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
            $imageAlt = htmlspecialchars($row['img_ait'], ENT_QUOTES, 'UTF-8');
            $imageTitle = htmlspecialchars($row['img_title'], ENT_QUOTES, 'UTF-8');
            $imageUrl = htmlspecialchars($row['img'], ENT_QUOTES, 'UTF-8');
            
            // Display the form with populated data
            echo '
            <form id="formdata" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- User ID and Action Controller (Hidden Fields) -->
                <input type="hidden" value="' . $id . '" name="userid">
                <input type="hidden" value="Editdata" name="ActionController">

                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Product Image</label>
                        <input type="hidden" class="form-control" id="productImage" name="productImageValue" value="' . $imageUrl . '">
                        <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                    </div>
                </div>
                
                <!-- Image Alt Tag -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageAlt" class="form-label">Image Alt Tag</label>
                        <input type="text" class="form-control" id="imageAlt" name="imageAlt" value="' . $imageAlt . '" placeholder="Enter Image Alt Tag">
                    </div>
                </div>
                
                <!-- Image Title -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageTitle" class="form-label">Image Title</label>
                        <input type="text" class="form-control" id="imageTitle" name="imageTitle" value="' . $imageTitle . '" placeholder="Enter Image Title">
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
