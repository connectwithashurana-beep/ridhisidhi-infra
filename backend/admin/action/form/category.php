<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";

$tablename = "user_category";
$id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? null;
$alldata = $db->selectData($tablename);

/**
 * Recursive function to show nested categories
 */
function showCategories($allData, $parent = 0, $prefix = '', $selectedId = null)
{
    foreach ($allData as $rows) {
        if ($rows['p_id'] == $parent) {
            $selected = ($rows['userid'] == $selectedId) ? 'selected' : '';
            echo '<option value="' . $rows['userid'] . '" ' . $selected . '>' . $prefix . $rows['title'] . '</option>';
            showCategories($allData, $rows['userid'], $prefix . ' >> ', $selectedId);
        }
    }
}

if ($action === "AddData") {
    ?>
    <form id="formdata">
        <div class="row">
            <input type="hidden" value="" name="userid">
            <input type="hidden" value="AddData" name="ActionController">

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="productName" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="productName" name="productName" placeholder="Enter Product Name">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="customUrl" class="form-label">Custom URL</label>
                    <input type="text" class="form-control" id="customUrl" name="customUrl" placeholder="Enter Custom URL">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="productImage" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="imageAlt" class="form-label">Image Alt Tag</label>
                    <input type="text" class="form-control" id="imageAlt" name="imageAlt" placeholder="Enter Image Alt Tag">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="imageTitle" class="form-label">Youtube Video Url</label>
                    <input type="text" class="form-control" id="imageTitle" name="imageTitle" placeholder="Enter Image Title">
                </div>
            </div>

            <!-- Category -->
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="category" class="form-label">Category</label>
                    <select name="selectcategory" id="category" class="form-select" aria-label="Default select example">
                        <option value="">Select Category</option>
                        <?php showCategories($alldata); ?>
                    </select>
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="shortDesc" class="form-label">Short Description</label>
                    <textarea class="form-control" id="shortDesc" name="shortDesc" rows="2" placeholder="Enter Short Description"></textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="longDesc" class="form-label">Long Description</label>
                    <textarea class="form-control" id="longDesc" name="longDesc" rows="4" placeholder="Enter Long Description"></textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="metaTitle" class="form-label">Meta Title</label>
                    <textarea class="form-control" id="metaTitle" name="metaTitle" rows="2" placeholder="Enter Meta Title"></textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="metaContent" class="form-label">Meta Content</label>
                    <textarea class="form-control" id="metaContent" name="metaContent" rows="4" placeholder="Enter Meta Content"></textarea>
                </div>
            </div>

            <div class="col-md-12">
                <div class="mb-3">
                    <label for="metaKeywords" class="form-label">Meta Keywords</label>
                    <textarea class="form-control" id="metaKeywords" name="metaKeywords" rows="2" placeholder="Enter Meta Keywords"></textarea>
                </div>
            </div>
        </div>
    </form>
    <?php
}

// ================== EDIT DATA ======================
else if ($action === "EditData") {
    $conditions = ['userid' => $id];
    $result = $db->selectData($tablename, $conditions);

    if ($result) {
        foreach ($result as $row) {
            $productName = htmlspecialchars($row['title']);
            $customUrl = htmlspecialchars($row['main_url']);
            $shortDesc = $row['short_desc'];
            $longDesc = $row['long_desc'];
            $imageAlt = htmlspecialchars($row['img_alt']);
            $imageTitle = htmlspecialchars($row['img_title']);
            $imageUrl = htmlspecialchars($row['img']);
            $metaTitle = htmlspecialchars($row['meta_title']);
            $metaKeywords = htmlspecialchars($row['meta_keyword']);
            $metaContent = htmlspecialchars($row['meta_content']);
            $selectedCategory = $row['p_id'];
            ?>

            <form id="formdata" method="post" enctype="multipart/form-data">
                <div class="row">
                    <input type="hidden" value="<?= $id ?>" name="userid">
                    <input type="hidden" value="Editdata" name="ActionController">

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="productName" name="productName" value="<?= $productName ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="customUrl" class="form-label">Custom URL</label>
                            <input type="text" class="form-control" id="customUrl" name="customUrl" value="<?= $customUrl ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="productImage" class="form-label">Product Image</label>
                            <input type="hidden" name="productImageValue" value="<?= $imageUrl ?>">
                            <input type="file" class="form-control" id="productImage" name="productImage" accept="image/*">
                            <?php if (!empty($imageUrl)) { ?>
                                <img src="<?= $imageUrl ?>" alt="" style="max-width: 80px; margin-top: 5px;">
                            <?php } ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="imageAlt" class="form-label">Image Alt Tag</label>
                            <input type="text" class="form-control" id="imageAlt" name="imageAlt" value="<?= $imageAlt ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="imageTitle" class="form-label">Youtube Video Url</label>
                            <input type="text" class="form-control" id="imageTitle" name="imageTitle" value="<?= $imageTitle ?>">
                        </div>
                    </div>

                    <!-- Category Dropdown -->
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" name="selectcategory">
                                <option value="">Select Category</option>
                                <?php showCategories($alldata, 0, '', $selectedCategory); ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="shortDesc" class="form-label">Short Description</label>
                            <textarea class="form-control" id="shortDesc" name="shortDesc" rows="2"><?= $shortDesc ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="longDesc" class="form-label">Long Description</label>
                            <textarea class="form-control" id="longDesc" name="longDesc" rows="4"><?= $longDesc ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="metaTitle" class="form-label">Meta Title</label>
                            <textarea class="form-control" id="metaTitle" name="metaTitle" rows="2"><?= $metaTitle ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="metaContent" class="form-label">Meta Content</label>
                            <textarea class="form-control" id="metaContent" name="metaContent" rows="4"><?= $metaContent ?></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="metaKeywords" class="form-label">Meta Keywords</label>
                            <textarea class="form-control" id="metaKeywords" name="metaKeywords" rows="2"><?= $metaKeywords ?></textarea>
                        </div>
                    </div>
                </div>
            </form>
            <?php
        }
    } else {
        echo "No data found for editing.";
    }
}

// ================== ADD GALLERY ======================
else if ($action === "AddGallery") {
    ?>
    <form id="formdata" method="post" enctype="multipart/form-data">
        <div class="row">
            <input type="hidden" value="<?= $id ?>" name="userid">
            <input type="hidden" value="AddGalleryData" name="ActionController">

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="productImage" class="form-label">Product Images</label>
                    <input type="file" class="form-control" id="productImage" name="productImages[]" accept="image/*" multiple>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="imageAlt" class="form-label">Image Alt Tag</label>
                    <input type="text" class="form-control" id="imageAlt" name="imageAlt" placeholder="Enter Image Alt Tag">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label for="imageTitle" class="form-label">Image Title</label>
                    <input type="text" class="form-control" id="imageTitle" name="imageTitle" placeholder="Enter Image Title">
                </div>
            </div>
        </div>
    </form>
    <?php
}
?>
