<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="user_product";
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
                        <label for="productName" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Product Name">
                    </div>
                </div>
                
                <!-- Custom URL -->
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="customUrl" class="form-label">Custom URL</label>
                        <input type="text" class="form-control" id="customUrl" name="customUrl" placeholder="Enter Custom URL">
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

                <!-- Category -->
                <div class="col-md-4 d-none">
                    <div class="mb-3">
                        <label for="imageTitle" class="form-label">Category</label>
                        <select name="selectcategory" id="category" class="form-select" aria-label="Default select example">
                            <option selected>Open this select menu</option>';
                            foreach($alldata as $rows){
                                if($rows['p_id'] == 0)
                                echo  '<option value="'.$rows['userid'].'">'.$rows['title'].'</option>';
                            }
                 echo ' </select>
                    </div>
                </div>
                
                <!-- Subcategory (This will be populated dynamically) -->
                <div class="col-md-4" id="subcategory-container" style="display:none;">
                    <div class="mb-3">
                        <label for="subcategory" class="form-label">Subcategory</label>
                        <select id="subcategory" name="selectsubcategory" class="form-select" aria-label="Default select example">
                            <!-- Subcategory options will be populated here -->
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
                
                <!-- Meta Title -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaTitle" class="form-label">Meta Title</label>
                        <textarea class="form-control" id="metaTitle" name="metaTitle" rows="2" placeholder="Enter Meta Title"></textarea>
                    </div>
                </div>


                <!-- Meta Content -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaContent" class="form-label">Meta Content</label>
                        <textarea class="form-control" id="metaContent" name="metaContent" rows="4" placeholder="Enter Meta Content"></textarea>
                    </div>
                </div>
                
                 <!-- Meta Keywords -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaKeywords" class="form-label">Meta Keywords</label>
                        <textarea class="form-control" id="metaKeywords" name="metaKeywords" rows="2" placeholder="Enter Meta Keywords"></textarea>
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
            $customUrl = htmlspecialchars($row['main_url'], ENT_QUOTES, 'UTF-8');
            $shortDesc =$row['short_desc'];
            $longDesc = $row['long_desc'];
            $imageAlt = htmlspecialchars($row['img_alt'], ENT_QUOTES, 'UTF-8');
            $imageTitle = htmlspecialchars($row['img_title'], ENT_QUOTES, 'UTF-8');
            $imageUrl = htmlspecialchars($row['img'], ENT_QUOTES, 'UTF-8');
            $metaTitle = htmlspecialchars($row['meta_title'], ENT_QUOTES, 'UTF-8'); // If these fields are in your database
            $metaKeywords = htmlspecialchars($row['meta_keyword'], ENT_QUOTES, 'UTF-8'); // If these fields are in your database
            $metaContent = htmlspecialchars($row['meta_content'], ENT_QUOTES, 'UTF-8'); // If these fields are in your database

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
                        <label for="productName" class="form-label">Blog Name</label>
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
                        <label for="productImage" class="form-label">Blog Image</label>
                         <input type="hidden" class="form-control" id="productImage" name="productImageValue" value="'.$imageUrl.'">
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

                <!-- Image Url -->
                <div class="col-md-4 d-none">
                    <div class="mb-3">
                        <label for="imageUrl" class="form-label">Image URL</label>
                        <select class="form-select" name="selectcategory" aria-label="Default  select example">
                            <option selected>Open this select menu</option>';
                            foreach ($alldata as $rows) {
                                if ($rows['p_id'] == 0) {
                                    $selected = ($rows['userid'] == $row['p_id']) ? 'selected' : ''; // Check if this is the selected option
                                    echo '<option value="' . $rows['userid'] . '" ' . $selected . '>' . $rows['title'] . '</option>';
                                }
                            }
                 echo ' </select>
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
                        <textarea class="form-control" id="longDesc" name="longDesc" rows="4" placeholder="Enter Long Description">' . $longDesc . '</textarea>
                    </div>
                </div>
                
                <!-- Meta Title -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaTitle" class="form-label">Meta Title</label>
                        <textarea class="form-control" id="metaTitle" name="metaTitle" rows="2" placeholder="Enter Meta Title">' . $metaTitle . '</textarea>
                    </div>
                </div>


                <!-- Meta Content -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaContent" class="form-label">Meta Content</label>
                        <textarea class="form-control" id="metaContent" name="metaContent" rows="4" placeholder="Enter Meta Content">' . $metaContent . '</textarea>
                    </div>
                </div>
                
                <!-- Meta Keywords -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaKeywords" class="form-label">Meta Keywords</label>
                        <textarea class="form-control" id="metaKeywords" name="metaKeywords" rows="2" placeholder="Enter Meta Keywords">' . $metaKeywords . '</textarea>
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
