<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="user_slider";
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

                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Product Image</label>
                        <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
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
                <!-- Custom URL -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="customUrl" class="form-label">Custom URL</label>
                        <input type="text" class="form-control" id="customUrl" name="customUrl" placeholder="Enter Custom URL">
                    </div>
                </div>

                
                <!-- Image Url -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="imageTitle" class="form-label">Stets</label>
                        <select name="selectcategory" class="form-select" aria-label="Default select example">
                           <option value="0">Deactive</option>
                           <option value="1" selected>Active</option>
                        </select>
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
                <div class="col-md-12">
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
        'userid' => $id,
    ];

    $result = $db->selectData($tablename, $conditions);
    if ($result) {
        foreach ($result as $row) {
            // Escape output to prevent XSS
            $productName = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
            $customUrl = htmlspecialchars($row['img_url'], ENT_QUOTES, 'UTF-8');
            $shortDesc = htmlspecialchars($row['Short_Desc'], ENT_QUOTES, 'UTF-8');
            $stets = $row['stets'];
            $imageAlt = htmlspecialchars($row['img_alt'], ENT_QUOTES, 'UTF-8');
            $imageTitle = htmlspecialchars($row['img_title'], ENT_QUOTES, 'UTF-8');
            $imageUrl = htmlspecialchars($row['img'], ENT_QUOTES, 'UTF-8');
            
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
                        <label for="customUrl" class="form-label">Custom URL</label>
                        <input type="text" class="form-control" id="customUrl" name="customUrl" value="' . $customUrl . '" placeholder="Enter Custom URL">
                    </div>
                </div>
    
                <!-- Image Upload -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="productImage" class="form-label">Product Image</label>
                        <input type="text" class="form-control" id="productImage" name="productImageValue" value="' . $imageUrl . '">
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
    
                <!-- Status Dropdown -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="stets" class="form-label">Status</label>
                        <select name="selectcategory" class="form-select" aria-label="Default select example">
                            <option value="0" ' . ($stets == 0 ? 'selected' : '') . '>Deactive</option>
                            <option value="1" ' . ($stets == 1 ? 'selected' : '') . '>Active</option>
                        </select>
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
                <div class="col-md-12">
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
