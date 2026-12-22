<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";

$row = $db->selectData('user_logo', ['id' => (int)($_POST['id'] ?? 0)])[0] ?? null;
if (!$row) exit('Logo not found.');
?>
<form id="formdata" method="post" enctype="multipart/form-data">
    <input type="hidden" name="userid" value="<?= (int)$row['id'] ?>">
    <input type="hidden" name="ActionController" value="Editdata">
    <p>Current logo<br><img src="<?= e(rs_upload($row['img_logo'])) ?>" alt="" style="max-width:260px;max-height:110px"></p>
    <label class="form-label w-100">New logo (JPG, PNG or WEBP, up to 5 MB)
        <input type="file" class="form-control" name="productImage" accept="image/jpeg,image/png,image/webp">
    </label>
    <label class="form-label w-100">Logo description (for Google)
        <input type="text" class="form-control" name="imageAlt" maxlength="200" value="<?= e(rs_plain($row['logo_alt'])) ?>">
    </label>
    <label class="form-label w-100">Logo title
        <input type="text" class="form-control" name="imageTitle" maxlength="200" value="<?= e(rs_plain($row['logo_title'])) ?>">
    </label>
</form>
