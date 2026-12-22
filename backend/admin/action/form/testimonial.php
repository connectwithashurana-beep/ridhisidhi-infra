<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="user_testimonials";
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
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Title</label>
                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Product Name">
                    </div>
                </div>
                
                <!-- Image Alt Tag -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageAlt" class="form-label">Aurthor Name</label>
                        <input type="text" class="form-control" id="customUrl" name="customUrl" placeholder="Enter Image Alt Tag">
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Testimonial Image</label>
                        <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                    </div>
                </div>
                
                <!-- Short Description -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="shortDesc" class="form-label">Short Description</label>
                        <textarea class="form-control" id="shortDesc" name="shortDesc" rows="2" placeholder="Enter Short Description"></textarea>
                    </div>
                </div>

                 <!-- Long Description -->
                <div class="col-md-12" style="display: none;">
                    <div class="mb-3">
                        <label for="longDesc" class="form-label">Long Description</label>
                        <textarea class="form-control" id="longDesc" name="longDesc" rows="4" placeholder="Enter Long Description"></textarea>
                    </div>
                </div>
            </div>
        </form>';


} else if ($action === "EditData") {
    // Fetch data for editing
    $conditions = [
        'user_id' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if ($result) {
        foreach ($result as $row) {
            // Escape output to prevent XSS
            $productName = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
            $Aurthorname = htmlspecialchars($row['aurthor_name'], ENT_QUOTES, 'UTF-8');
            $shortDesc = $row['short_desc'];
            
            // Display the form with populated data
            echo '
            <form id="formdata" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- User ID and Action Controller (Hidden Fields) -->
                <input type="hidden" value="' . $id . '" name="userid">
                <input type="hidden" value="Editdata" name="ActionController">
                
                <!-- Product Name -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="productName" name="productName" value="' . $productName . '" placeholder="Enter Product Name">
                    </div>
                </div>
                
                <!-- Custom URL -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="customUrl" class="form-label">Aurthor Name</label>
                        <input type="text" class="form-control" id="customUrl" name="customUrl" value="' . $Aurthorname . '" placeholder="Enter Custom URL">
                    </div>
                </div>
    
                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Testimonial Image</label>
                        <input type="hidden" class="form-control" id="productImage" name="productImageValue" value="' . $imageUrl . '">
                        <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                    </div>
                </div>
                
                <!-- Short Description -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="shortDesc" class="form-label">Short Description</label>
                        <textarea class="form-control" id="shortDesc" name="shortDesc" rows="2" placeholder="Enter Short Description">' . $shortDesc . '</textarea>
                    </div>
                </div>

                 <!-- Long Description -->
                <div class="col-md-12" style="display: none;">
                    <div class="mb-3">
                        <label for="longDesc" class="form-label">Long Description</label>
                        <textarea class="form-control" id="longDesc" name="longDesc" rows="4" placeholder="Enter Long Description"></textarea>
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
