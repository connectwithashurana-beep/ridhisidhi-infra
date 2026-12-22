<?php
// Add, edit, switch, and delete properties from the admin panel.
$_SERVER['HTTP_ACCEPT'] = 'application/json'; // rs_fail() answers in JSON
header('Content-Type: application/json');
require "../../../config/require_login.php";
require_once "../../../config/config.php";
require_once "../../../helpers.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$_POST) rs_fail('Nothing was received. If you added photos, choose fewer or smaller ones.');

$categories = rs_children($db);

function property_find($db, $categories, $id)
{
    $row = $db->selectData('user_category', ['userid' => (int)$id])[0] ?? null;
    if (!$row || rs_is_group($row, $categories)) rs_fail('This property no longer exists.');
    return $row;
}

function property_done($message, $id = 0)
{
    exit(json_encode(['status' => 'success', 'message' => $message, 'id' => (int)$id]));
}

// updateData() strips tags, so text goes in escaped, as the other admin forms do it.
function property_update($db, $id, $data)
{
    $db->updateData('user_category', array_map('e', $data), ['userid' => (int)$id]);
}

$action = $_POST['action'] ?? '';
if (!is_string($action)) rs_fail('Unknown action.');

/* ---------- Actions on one or many properties ---------- */

if (is_array($_POST['ids'] ?? null)) {
    $changes = [
        'live' => ['m_stets' => 1], 'hide' => ['m_stets' => 0],
        'feature' => ['f_stets' => 1], 'unfeature' => ['f_stets' => 0],
        'menu' => ['h_stets' => 1], 'unmenu' => ['h_stets' => 0],
    ];
    $statuses = ['available' => '', 'booked' => 'Booked', 'sold' => 'Sold', 'rented' => 'Rented'];
    if (!isset($changes[$action]) && !isset($statuses[$action]) && $action !== 'delete') rs_fail('Please choose an action.');

    $rows = [];
    foreach ($_POST['ids'] as $id) $rows[] = property_find($db, $categories, $id);

    foreach ($rows as $row) {
        $id = (int)$row['userid'];
        if (isset($changes[$action])) {
            property_update($db, $id, $changes[$action]);
        } elseif (isset($statuses[$action])) {
            property_update($db, $id, ['short_desc' => rs_set_fact(rs_html($row['short_desc']), 'Status', $statuses[$action])]);
        } else {
            rs_delete_property($db, $row);
        }
    }
    property_done(count($rows) . (count($rows) === 1 ? ' property' : ' properties') . ($action === 'delete' ? ' deleted' : ' updated'));
}

/* ---------- One photo of a property ---------- */

if ($action === 'photo_main' || $action === 'photo_delete') {
    $photo = $db->selectData('gallery', ['id' => (int)($_POST['photo'] ?? 0)])[0] ?? null;
    if (!$photo) rs_fail('This photo no longer exists.');
    $row = property_find($db, $categories, $photo['p_id']);
    if ($action === 'photo_main') {
        property_update($db, $row['userid'], ['img' => $photo['img']]);
        $db->updateData('gallery', ['img' => $row['img']], ['id' => $photo['id']]);
        property_done('Main photo changed');
    }
    $db->deleteMultipleData('gallery', 'id', [$photo['id']]);
    rs_delete_image($db, $photo['img']);
    property_done('Photo deleted');
}

/* ---------- Add or edit ---------- */

if ($action !== 'save') rs_fail('Unknown action.');

$id = (int)($_POST['id'] ?? 0);
$row = $id ? property_find($db, $categories, $id) : null;
$text = array_map('rs_clean', $_POST);

$title = $text['title'] ?? '';
$newCity = $text['new_city'] ?? '';
if ($title === '') rs_fail('Please enter a title.');
if (mb_strlen(e($title)) > 255 || mb_strlen(e($newCity)) > 200) rs_fail('The title or city is too long.');

$place = (int)($text['place'] ?? 0);
if (!isset(rs_listing_places($categories)[$place])) rs_fail('Please choose where to list the property.');

$html = is_string($_POST['shortDesc'] ?? null) ? trim($_POST['shortDesc']) : '';
foreach (rs_admin_facts() as $field => $labels) {
    $value = $text[$field] ?? '';
    // Only touched fields are written, so edits made inside the description are kept.
    if ($value !== ($row ? rs_clean(rs_fact($row, $labels)) : '')) {
        $html = rs_set_fact($html, $labels, $field === 'price' && preg_match('/^\d{1,12}$/', $value) ? rs_rupees($value) : $value);
    }
}
if (strlen(e($html)) > 65000) rs_fail('The description is too long. Please shorten it.');

$photos = rs_uploaded_images('photos');
if (!$photos && empty($row['img'])) rs_fail('Please add at least one photo.');

if ($newCity !== '') {
    // The new city goes under the same Rent or Sell menu as the chosen place.
    $city = $db->selectData('user_category', ['userid' => $place])[0];
    $root = (int)($city['p_id'] ?: $place);
    $place = 0;
    foreach ($categories[$root] ?? [] as $city) {
        if (rs_is_group($city, $categories) && mb_strtolower(rs_plain($city['title'])) === mb_strtolower($newCity)) $place = (int)$city['userid'];
    }
    if (!$place) {
        $slug = $db->createSlug($newCity);
        if ($slug === '' || $db->selectData('user_category', ['main_url' => $slug]) || $db->selectData('user_location', ['url' => $slug])) {
            $slug = trim($slug . '-' . bin2hex(random_bytes(2)), '-');
        }
        $place = (int)$db->insertData('user_category', [
            'p_id' => $root, 'title' => $newCity, 'short_desc' => '', 'long_desc' => '',
            'img' => '', 'img_alt' => '', 'img_title' => '', 'image_url' => '', 'main_url' => $slug,
            'h_stets' => 1, 'f_stets' => 1, 'm_stets' => 1,
            'meta_title' => 'Properties in ' . $newCity, 'meta_content' => '', 'meta_keyword' => '',
        ]);
    }
}

$data = [
    'p_id' => $place,
    'title' => $title,
    'short_desc' => $html,
    'm_stets' => isset($_POST['live']) ? 1 : 0,
    'h_stets' => isset($_POST['menu']) ? 1 : 0,
    'f_stets' => isset($_POST['featured']) ? 1 : 0,
    'meta_title' => ($text['meta_title'] ?? '') ?: $title,
    'meta_content' => $text['meta_content'] ?? '',
    'meta_keyword' => $text['meta_keyword'] ?? '',
];
$paths = rs_move_images($photos, 'product');
if (empty($row['img'])) $data['img'] = array_shift($paths);

if ($row) {
    property_update($db, $id, $data);
} else {
    $id = (int)$db->insertData('user_category', $data + [
        'long_desc' => '', 'img_alt' => $title, 'img_title' => $title, 'image_url' => '',
        'main_url' => trim($db->createSlug($title) . '-' . bin2hex(random_bytes(3)), '-'),
    ]);
}
foreach ($paths as $path) {
    $db->insertData('gallery', ['p_id' => $id, 'img' => $path, 'img_ait' => $title, 'img_title' => '']);
}
property_done($row ? 'Property updated' : 'Property added', $id);
