<?php
require "../../../config/require_login.php";
require_once "../../../config/config.php";

if (($_POST['ActionController'] ?? '') !== 'Editdata' || !$db->selectData('user_logo', ['id' => (int)($_POST['userid'] ?? 0)])) {
    exit(json_encode(['status' => 'error', 'message' => 'Logo not found. Please reload the page.']));
}

$update = [
    'logo_alt' => e(trim($_POST['imageAlt'] ?? '')),
    'logo_title' => e(trim($_POST['imageTitle'] ?? '')),
];
// Without a new file the current logo stays
$image = rs_move_images(rs_uploaded_images('productImage'), 'logo');
if ($image) $update['img_logo'] = $image[0];

$saved = $db->updateData('user_logo', $update, ['id' => (int)$_POST['userid']]);
echo json_encode(['status' => $saved === false ? 'error' : 'success', 'message' => $saved === false ? 'The logo could not be saved.' : 'Logo saved']);
