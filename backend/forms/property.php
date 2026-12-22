<?php
// Saves a visitor's property as a hidden listing. The admin panel switches it on.
require '../config/config.php';
require '../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $BASE_URL . 'add-property');
    exit;
}
if (!rs_member($db)) rs_fail('Please log in to add a property.');
if (!$_POST) rs_fail('The photos are too large together. Please choose fewer or smaller photos.');
if (($_POST['website'] ?? '') !== '') { // hidden field, only bots fill it
    header('Location: ' . $BASE_URL . 'success-page');
    exit;
}

$contact = rs_contact_input();
$text = array_map('rs_clean', $_POST);
foreach (['title' => 150, 'address' => 200, 'locality' => 100, 'state' => 60, 'rera' => 60, 'floor_name' => 60, 'description' => 5000, 'floor_description' => 1000] as $field => $max) {
    if (mb_strlen($text[$field] ?? '') > $max) rs_fail("Please keep $field under $max characters.");
}
foreach (['title', 'description', 'address'] as $field) {
    if (($text[$field] ?? '') === '') rs_fail("Please enter the property $field.");
}

$place = (int)($text['place'] ?? 0);
$places = rs_listing_places(rs_children($db));
if (!isset($places[$place])) rs_fail('Please choose where to list the property.');
if (!in_array($text['type'] ?? '', rs_property_types(), true)) rs_fail('Please choose a property type.');
if (!preg_match('/^[1-9]\d{0,11}$/', $text['price'] ?? '')) rs_fail('Please enter the price in digits only.');
$units = ['total' => '', 'month' => ' / month', 'sqft' => ' / Sq. Ft.'];
if (!isset($units[$text['price_unit'] ?? ''])) rs_fail('Please choose a price unit.');
if (($text['pincode'] ?? '') !== '' && !preg_match('/^\d{6}$/', $text['pincode'])) rs_fail('Please enter a 6 digit pincode.');

$links = [];
foreach (['video' => 'Watch Video', 'tour' => 'Open 360° Virtual Tour'] as $field => $label) {
    $link = $text[$field] ?? '';
    if ($link === '') continue;
    if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $link)) rs_fail("Please enter a full $field link, starting with https://");
    $links[] = '<a href="' . $link . '" target="_blank" rel="noopener nofollow">' . $label . '</a>';
}

// Photos: check every file before saving any of them
$photos = rs_uploaded_images('photos');
$floorPlan = rs_uploaded_images('floor_image');
if (!$photos) rs_fail('Please add at least one photo.');

// Same details table the existing listings use, so cards and search read it too
$rows = [
    'Property Type' => $text['type'],
    'Price' => rs_rupees($text['price']) . $units[$text['price_unit']],
    'Location' => implode(', ', array_filter([$text['address'], $text['locality'] ?? '', rs_clean($contact['city']), $text['state'] ?? '', $text['pincode'] ?? ''])),
];
foreach (rs_property_fields() as $field => [$label, $inputType]) {
    $value = $text[$field] ?? '';
    if ($value === '') continue;
    if ($inputType === 'number' && !preg_match('/^\d{1,9}$/', $value)) rs_fail("$label must be a number.");
    $unit = strpos($label, ' (Sq. Ft.)') ? ' Sq. Ft.' : '';
    $rows[str_replace(' (Sq. Ft.)', '', $label)] = $value . $unit;
}
$html = '<table class="rs-details"><tbody>';
foreach ($rows as $label => $value) {
    $html .= "<tr><th>$label</th><td>$value</td></tr>";
}
$html .= '</tbody></table><h3>Description</h3><p>' . nl2br($text['description']) . '</p>';

$chosen = array_intersect(array_merge(...array_values(rs_amenities())), (array)($_POST['amenities'] ?? []));
if ($chosen) $html .= '<h3>Amenities</h3><ul class="rs-amenities"><li>' . implode('</li><li>', $chosen) . '</li></ul>';
if ($links) $html .= '<p>' . implode(' | ', $links) . '</p>';
$floorName = ($text['floor_name'] ?? '') ?: 'Floor';
if ($floorPlan || ($text['floor_description'] ?? '') !== '') {
    $html .= "<h3>Floor Plan: $floorName</h3><p>" . nl2br($text['floor_description'] ?? '') . '</p>';
}

$main = rs_move_images($photos, 'product');
$floorPaths = rs_move_images($floorPlan, 'gallery');
$slug = trim($db->createSlug($text['title']) . '-' . bin2hex(random_bytes(3)), '-');
$id = $db->insertData('user_category', [
    'p_id' => $place,
    'title' => $text['title'],
    'short_desc' => $html,
    'long_desc' => '',
    'img' => $main[0],
    'img_alt' => $text['title'],
    'img_title' => $text['title'],
    'image_url' => '',
    'main_url' => $slug,
    'h_stets' => 0,
    'f_stets' => 0,
    'm_stets' => 0,
    'meta_title' => $text['title'],
    'meta_content' => mb_substr($text['description'], 0, 160),
    'meta_keyword' => $text['title'],
]);
foreach (array_slice($main, 1) as $path) {
    $db->insertData('gallery', ['p_id' => $id, 'img' => $path, 'img_ait' => $text['title'], 'img_title' => '']);
}
foreach ($floorPaths as $path) {
    $db->insertData('gallery', ['p_id' => $id, 'img' => $path, 'img_ait' => $floorName . ' plan', 'img_title' => 'Floor plan: ' . $floorName]);
}

// Owner's contact details stay private, in the admin Enquiries list
$contact['about'] = $slug;
$contact['message'] = "New property #$id waiting for approval, listed under {$places[$place]}";
rs_save_enquiry($db, $contact);
$member = rs_member($db);
rs_member_link($db, $member, 'property', $id);
if ($member) $_SESSION['flash'] = ['text' => 'Your property was sent. It goes live after our team checks it.', 'ok' => true];
header('Location: ' . $BASE_URL . ($member ? 'account/properties' : 'success-page'));
