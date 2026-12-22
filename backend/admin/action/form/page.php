<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";
$tablename ="user_static_page";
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

                <!-- Meta Keywords -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaKeywords" class="form-label">Meta Keywords</label>
                        <textarea class="form-control" id="metaKeywords" name="metaKeywords" rows="2" placeholder="Enter Meta Keywords"></textarea>
                    </div>
                </div>

                <!-- Meta Content -->
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="metaContent" class="form-label">Meta Content</label>
                        <textarea class="form-control" id="metaContent" name="metaContent" rows="4" placeholder="Enter Meta Content"></textarea>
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

            $shortDesc =$row['short_desc'];
            $longDesc = $row['long_desc'];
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
