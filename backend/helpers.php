<?php
// Shared helpers for the public site.

// Admin panel stores text HTML-escaped, sometimes twice.
function rs_html($s)
{
    return html_entity_decode(html_entity_decode(htmlspecialchars_decode((string)$s)));
}

function rs_plain($s)
{
    $s = preg_replace('#<style.*?</style>#is', '', rs_html($s));
    return trim(preg_replace('/\s+/u', ' ', strip_tags(str_replace('<', ' <', $s))));
}

function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function rs_phone($s)
{
    $digits = preg_replace('/\D/', '', (string)$s);
    return strlen($digits) > 10 ? preg_replace('/^(0|91)/', '', $digits) : $digits;
}

function rs_upload($path)
{
    global $BASE_URL;
    return $path
        ? $BASE_URL . 'backend/admin/' . ltrim(str_replace('../../', '', $path), '/')
        : $BASE_URL . 'frontend/assets/images/property-01.jpg';
}

// Keeps visitors inside /{location}/ when they browse a location page.
function rs_link($slug)
{
    global $BASE_URL, $location, $url;
    return $BASE_URL . (!empty($location) ? rawurlencode($url) . '/' : '') . rawurlencode(trim($slug, '/'));
}

function rs_place()
{
    global $location;
    return !empty($location) ? ' in ' . $location[0]['title'] : '';
}

// user_category rows grouped by parent id.
function rs_children($db)
{
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach ($db->selectData('user_category') as $row) {
            $map[(int)$row['p_id']][] = $row;
        }
    }
    return $map;
}

// True for menu groups and cities, false for a property.
function rs_is_group($row, $map)
{
    if ($row['p_id'] == 0 || !empty($map[(int)$row['userid']])) return true;
    // A city stays a city when its last property is deleted. Properties always have a photo.
    return $row['img'] === '' && in_array($row['p_id'], array_column($map[0] ?? [], 'userid'));
}

function rs_visible($row, $map)
{
    return $row['m_stets'] == 1 || (rs_is_group($row, $map) && $row['h_stets'] == 1);
}

// Active properties below $parentId.
function rs_properties($map, $parentId = 0, $root = null, $parent = null)
{
    $found = [];
    foreach ($map[$parentId] ?? [] as $row) {
        $id = (int)$row['userid'];
        if (!empty($map[$id])) {
            $found = array_merge($found, rs_properties($map, $id, $root ?? $row, $row));
        } elseif (!rs_is_group($row, $map) && $row['m_stets'] == 1) {
            $found[] = $row + ['root' => $root, 'parent' => $parent];
        }
    }
    return $found;
}

// Featured first, then the newest
function rs_featured($properties)
{
    usort($properties, function ($a, $b) {
        return [$b['f_stets'], $b['userid']] <=> [$a['f_stets'], $a['userid']];
    });
    return $properties;
}

// Blog articles that are switched on and have text, newest first
function rs_posts($db)
{
    return array_filter($db->selectData('user_product', ['m_stets' => 1], '*', 'userid DESC'), function ($row) {
        return rs_plain($row['short_desc'] . ' ' . $row['long_desc']) !== '';
    });
}

function rs_read_time($row)
{
    return max(1, (int)ceil(str_word_count(rs_plain($row['short_desc'] . ' ' . $row['long_desc'])) / 200));
}

// One blog card: photo, date, title, short text and a "Read more" link
function rs_post_card($row)
{
    global $BASE_URL;
    $link = e($BASE_URL . rawurlencode($row['main_url'])); ?>
    <article class="rs-card">
        <a class="rs-card-img" href="<?= $link ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(rs_upload($row['img'])) ?>" alt="" loading="lazy"></a>
        <div class="rs-card-body">
            <p class="rs-post-date"><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($row['create_at'])) ?> &middot; <?= rs_read_time($row) ?> min read</p>
            <h3><a href="<?= $link ?>"><?= e(rs_plain($row['title'])) ?></a></h3>
            <p><?= e(mb_strimwidth(rs_plain($row['short_desc'] ?: $row['long_desc']), 0, 140, '…')) ?></p>
            <a class="rs-post-more" href="<?= $link ?>">Read more <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </article>
<?php }

function rs_search($properties, $q, $type = 0)
{
    return array_values(array_filter($properties, function ($p) use ($q, $type) {
        $text = $p['title'] . ' ' . ($p['parent']['title'] ?? '') . ' ' . rs_plain($p['short_desc']);
        return (!$type || (int)($p['root']['userid'] ?? 0) === $type)
            && ($q === '' || mb_stripos($text, $q) !== false);
    }));
}

// Reads one value out of the details table inside a property description.
function rs_fact($row, $labels)
{
    $pattern = '#<(th|strong)[^>]*>\s*(?:' . $labels . ')\s*</\1>\s*<(td|span)[^>]*>(.*?)</\2>#isu';
    return preg_match($pattern, rs_html($row['short_desc']), $m) ? rs_plain($m[3]) : '';
}

// Writes one value into that table. Adds the row when it is missing, an empty value removes it.
function rs_set_fact($html, $labels, $value)
{
    $value = e(rs_clean($value));
    // A failed pattern returns null, and saving that would erase the description.
    $broken = 'The description has characters that cannot be read. Nothing was saved.';
    $row = '#<tr[^>]*>\s*<th[^>]*>\s*(?:' . $labels . ')\s*</th>\s*<td[^>]*>.*?</td>\s*</tr>#isu';
    $pair = '#(<(th|strong)[^>]*>\s*(?:' . $labels . ')\s*</\2>\s*<(td|span)[^>]*>)(.*?)(</\3>)#isu';
    if ($value === '') {
        $html = preg_replace([$row, $pair], '', $html, 1);
        if ($html === null) rs_fail($broken);
        return $html;
    }
    $html = preg_replace_callback($pair, function ($m) use ($value) {
        return $m[1] . $value . $m[5];
    }, $html, 1, $changed);
    if ($html === null) rs_fail($broken);
    if ($changed) return $html;

    $new = '<tr><th>' . strtok($labels, '|') . "</th><td>$value</td></tr>";
    $html = preg_replace_callback('#<table[^>]*>\s*(<tbody[^>]*>)?(?=\s*<tr[^>]*>\s*<th)#iu', function ($m) use ($new) {
        return $m[0] . $new;
    }, $html, 1, $added);
    if ($html === null) rs_fail($broken);
    return $added ? $html : '<table class="rs-details"><tbody>' . $new . '</tbody></table>' . $html;
}

function rs_type_label($root)
{
    $title = $root['title'] ?? '';
    if (stripos($title, 'rent') !== false) return 'For Rent';
    if (stripos($title, 'sell') !== false) return 'For Sale';
    return $title;
}

function rs_card($row)
{
    $title = e(rs_plain($row['title']) . rs_place());
    $link = e(rs_link($row['main_url']));
    $place = rs_fact($row, 'Location');
    $facts = array_filter([
        'fa-building' => rs_fact($row, 'Property Type'),
        'fa-ruler-combined' => rs_fact($row, 'Built-up Area|Plot Sizes'),
    ]);
    $price = rs_fact($row, 'Price|Starting Price');
    $status = rs_fact($row, 'Status');
    ?>
    <article class="rs-card">
        <a class="rs-card-img" href="<?= $link ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= e(rs_upload($row['img'])) ?>" alt="" loading="lazy">
            <span class="rs-tag"><?= e(rs_type_label($row['root'] ?? [])) ?></span>
            <?php if ($status): ?><span class="rs-tag rs-tag-status"><?= e($status) ?></span><?php endif; ?>
        </a>
        <?php rs_favourite_button($row['userid']); ?>
        <div class="rs-card-body">
            <h3><a href="<?= $link ?>"><?= $title ?></a></h3>
            <?php if ($place): ?><p class="rs-card-place"><i class="fa-solid fa-location-dot"></i> <?= e($place) ?></p><?php endif; ?>
            <ul class="rs-card-facts">
                <?php if (!$place && !$facts): ?><li><i class="fa-solid fa-circle-info"></i> Contact us for location, size and price</li><?php endif; ?>
                <?php foreach ($facts as $icon => $fact): ?><li><i class="fa-solid <?= $icon ?>"></i> <?= e($fact) ?></li><?php endforeach; ?>
            </ul>
            <div class="rs-card-foot">
                <strong><?= e($price ?: 'Contact for Price') ?></strong>
                <a class="rs-btn rs-btn-line" href="<?= $link ?>" aria-label="Details of <?= $title ?>">Details</a>
            </div>
        </div>
    </article>
    <?php
}

function rs_grid($properties, $fill = false)
{
    if (!$properties) {
        echo '<p class="rs-empty">No properties available at the moment.</p>';
        return;
    }
    echo '<div class="rs-grid">';
    array_map('rs_card', $properties);
    $left = count($properties) % 3;
    if ($fill && $left) rs_find_card(3 - $left);
    echo '</div>';
}

// Fills the empty places in the last row of 3 with a "need help" box
function rs_find_card($span)
{
    global $BASE_URL, $phone; ?>
    <div class="rs-find-card" style="--span: <?= (int)$span ?>">
        <i class="fa-solid fa-headset"></i>
        <h3>Didn't find the right property?</h3>
        <p>Tell us your budget and the area you like. Our team will call you with matching options.</p>
        <div class="rs-actions">
            <a class="rs-btn" href="<?= e($BASE_URL) ?>contact-us">Contact Us</a>
            <?php if ($phone): ?><a class="rs-btn rs-btn-line" href="tel:+91<?= e($phone) ?>"><i class="fa-solid fa-phone"></i> Call Now</a><?php endif; ?>
        </div>
    </div>
<?php }

function rs_heading($title, $text = '')
{
    echo '<div class="rs-heading"><h2>' . e($title) . '</h2>' . ($text ? '<p>' . e($text) . '</p>' : '') . '</div>';
}

function rs_banner($title)
{
    global $BASE_URL;
    // Main pages get their own photo; property, category and other pages share the default one.
    $photo = ['About Us' => 'real11.jfif', 'Properties' => 'real28.jfif', 'Contact Us' => 'real10.jfif', 'Gallery' => 'real9.jfif', 'Blog' => 'c1.jfif', 'Add Property' => 'real24.jfif'][$title] ?? 'real28.jfif'; ?>
    <div class="rs-banner" style="background-image: url('<?= e($BASE_URL) ?>frontend/assets/images/<?= $photo ?>')">
        <div class="container">
            <h1><?= e($title) ?></h1>
            <nav aria-label="breadcrumb"><a href="<?= e($BASE_URL) ?>">Home</a> <span>/</span> <?= e($title) ?></nav>
        </div>
    </div>
    <?php
}

function rs_enquiry_form($about = '')
{
    global $BASE_URL, $db;
    $member = rs_member($db) ?: ['name' => '', 'mobile' => '', 'email' => '']; ?>
    <form class="rs-form" action="<?= e($BASE_URL) ?>backend/forms/enquiry.php" method="post">
        <input type="hidden" name="about" value="<?= e($about) ?>">
        <label>Your Name *<input name="name" value="<?= e(rs_plain($member['name'])) ?>" maxlength="100" autocomplete="name" required></label>
        <label>Mobile Number *<input type="tel" name="mobile" value="<?= e($member['mobile']) ?>" pattern="(\+?91[\s\-]?|0)?[0-9]{10}" title="10 digit mobile number" autocomplete="tel" required></label>
        <label>Email Address<input type="email" name="email" value="<?= e(rs_plain($member['email'])) ?>" maxlength="200" autocomplete="email"></label>
        <label>City<input name="city" maxlength="100" autocomplete="address-level2"></label>
        <label class="rs-wide">Message<textarea name="message" rows="4" maxlength="250"></textarea></label>
        <button class="rs-btn rs-wide" type="submit">Submit Enquiry</button>
    </form>
    <?php
}

/* ---------- Public forms ---------- */

// Plain text that stays plain however many times rs_html() decodes it.
function rs_clean($value)
{
    $value = is_string($value) ? $value : '';
    do {
        $before = $value;
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    } while ($value !== $before);
    return trim(str_replace(['<', '>', '"', "'"], ['', '', '”', '’'], strip_tags($value)));
}

function rs_fail($message)
{
    http_response_code(422);
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'json') !== false) {
        exit(json_encode(['status' => 'error', 'message' => $message]));
    }
    exit('<!DOCTYPE html><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Form</title><p>' . e($message) . '</p><a href="javascript:history.back()">Go back</a>');
}

function rs_contact_input()
{
    $input = [];
    foreach (['about', 'name', 'mobile', 'email', 'city', 'message'] as $field) {
        $value = $_POST[$field] ?? '';
        $input[$field] = is_string($value) ? trim($value) : '';
    }
    $input['mobile'] = rs_phone($input['mobile']);
    if ($input['name'] === '') rs_fail('Please enter your name.');
    if (!preg_match('/^\d{10}$/', $input['mobile'])) rs_fail('Please enter a 10 digit mobile number.');
    if ($input['email'] !== '' && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) rs_fail('Please enter a valid email address.');
    foreach ($input as $value) {
        // database columns hold 255 characters after escaping
        if (mb_strlen(e($value)) > 255) rs_fail('Your message is too long. Please shorten it.');
    }
    return $input;
}

function rs_save_enquiry($db, $input)
{
    date_default_timezone_set('Asia/Kolkata');
    // Save first, so an email failure never loses the enquiry.
    $id = $db->insertData('user_enquery', [
        'user_name' => $input['name'],
        'url' => $input['about'],
        'usre_number' => $input['mobile'],
        'user_gmail' => $input['email'],
        'user_city' => $input['city'],
        'user_pincode' => '',
        'message' => $input['message'],
        'stets' => 0,
        'create_at' => date('Y-m-d H:i:s'),
    ]);

    $to = $db->selectData('company_details')[0]['user_gmail'] ?? '';
    $headers = "From: info@digitalvyaparbharat.com\r\nContent-Type: text/plain; charset=UTF-8";
    if ($input['email'] !== '') {
        $headers .= "\r\nReply-To: " . $input['email'];
    }
    $body = "Property: {$input['about']}\nName: {$input['name']}\nMobile: {$input['mobile']}\nEmail: {$input['email']}\nCity: {$input['city']}\nMessage: {$input['message']}\n";
    if (!$to || !function_exists('mail') || !@mail($to, 'Website enquiry - ' . preg_replace('/[\r\n]+/', ' ', $input['name']), $body, $headers)) {
        error_log('Enquiry saved, but the notification email could not be sent.');
    }
    return (int)$id;
}

// 1600000 => ₹16,00,000
function rs_rupees($amount)
{
    return '₹' . preg_replace('/\B(?=(\d\d)+\d$)/', ',', (string)(int)$amount);
}

// Places a visitor can list a property under: [category id => label]
function rs_listing_places($categories)
{
    $places = [];
    foreach ($categories[0] ?? [] as $root) {
        $cities = array_filter($categories[(int)$root['userid']] ?? [], function ($row) use ($categories) {
            return rs_is_group($row, $categories);
        });
        foreach ($cities as $city) {
            $places[(int)$city['userid']] = rs_type_label($root) . ' - ' . rs_plain($city['title']);
        }
        $places[(int)$root['userid']] = rs_type_label($root) . ($cities ? ' - Other city' : '');
    }
    return $places;
}

// Details of a submitted property: [post field => [label, input type]]
function rs_property_fields()
{
    return [
        'size' => ['Built-up Area (Sq. Ft.)', 'number'],
        'land' => ['Land Area (Sq. Ft.)', 'number'],
        'rooms' => ['Rooms', 'number'],
        'bedrooms' => ['Bedrooms', 'number'],
        'bathrooms' => ['Bathrooms', 'number'],
        'parking' => ['Parking / Garages', 'number'],
        'year' => ['Year Built', 'number'],
        'rera' => ['RERA Number', 'text'],
    ];
}

function rs_property_types()
{
    return ['Apartment / Flat', 'Villa', 'Independent House', 'Studio', 'Residential Plot', 'Commercial Plot', 'Office', 'Shop'];
}

function rs_amenities()
{
    return [
        'Safety' => ['Security Guard', 'CCTV Cameras', 'Smoke Alarm', 'Fire Safety', 'Gated Community'],
        'Home' => ['Fully Furnished', 'Semi Furnished', 'Air Conditioner', 'Wardrobes', 'TV', 'Balcony'],
        'Kitchen' => ['Modular Kitchen', 'Refrigerator', 'Microwave', 'RO Water'],
        'Building' => ['Lift', 'Power Backup', 'Club House', 'Swimming Pool', 'Gym', 'Park'],
    ];
}

/* ---------- Property photos and admin form ---------- */

// Checks every uploaded file before any is saved: [temporary file => new name]
function rs_uploaded_images($field)
{
    $files = $_FILES[$field] ?? ['name' => []];
    $images = [];
    foreach ((array)$files['name'] as $i => $name) {
        $error = ((array)$files['error'])[$i];
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        $tmp = ((array)$files['tmp_name'])[$i];
        $extension = [IMAGETYPE_JPEG => '.jpg', IMAGETYPE_PNG => '.png', IMAGETYPE_WEBP => '.webp'];
        $type = $error === UPLOAD_ERR_OK && is_uploaded_file($tmp) ? (@getimagesize($tmp)[2] ?? 0) : 0;
        if (!isset($extension[$type]) || filesize($tmp) > 5 * 1024 * 1024) rs_fail('Photos must be JPG, PNG or WEBP files up to 5 MB each.');
        $images[$tmp] = uniqid('img_', true) . $extension[$type];
    }
    if (count($images) > 10) rs_fail('Please add up to 10 photos at a time.');
    return $images;
}

// Returns the paths in the form the database stores
function rs_move_images($images, $folder)
{
    $paths = [];
    foreach ($images as $tmp => $name) {
        if (!move_uploaded_file($tmp, __DIR__ . "/admin/uploads/$folder/$name")) rs_fail('The photos could not be saved. Please try again.');
        $paths[] = "../../uploads/$folder/$name";
    }
    return $paths;
}

// Deletes a photo file once no property or gallery row uses it
function rs_delete_image($db, $path)
{
    if (!preg_match('#^\.\./\.\./(uploads/(?:product|gallery)/[^/\\\\]+)$#', $path, $m)) return;
    if ($db->selectData('user_category', ['img' => $path]) || $db->selectData('gallery', ['img' => $path])) return;
    $file = __DIR__ . '/admin/' . $m[1];
    if (is_file($file)) unlink($file);
}

// Values the admin form edits: [post field => label(s) in the details table, the first is used for new rows]
function rs_admin_facts()
{
    return [
        'price' => 'Price|Starting Price',
        'location' => 'Location',
        'type' => 'Property Type',
        'size' => 'Built-up Area|Plot Sizes',
        'land' => 'Land Area|Total Land Area',
        'rooms' => 'Rooms',
        'bedrooms' => 'Bedrooms',
        'bathrooms' => 'Bathrooms',
        'parking' => 'Parking / Garages',
        'furnishing' => 'Furnishing Status',
        'year' => 'Year Built',
        'rera' => 'RERA Number',
        'status' => 'Status',
    ];
}

/* ---------- Visitor accounts ---------- */

// Another website must not be able to submit forms with someone's login.
function rs_same_origin()
{
    return !isset($_SERVER['HTTP_ORIGIN'])
        || parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST) === parse_url('http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST);
}

function rs_flash($flash)
{
    if ($flash) echo '<div class="rs-alert ' . ($flash['ok'] ? 'is-ok' : '') . '" role="alert">' . e($flash['text']) . '</div>';
}

// The logged-in visitor, or null. Call it before any output.
function rs_member($db)
{
    static $member = false;
    if ($member !== false) return $member;
    $member = null;
    if (!isset($_COOKIE[session_name()])) return null; // no session for people who never log in
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['member'])) return null;
    $row = $db->selectData('members', ['id' => (int)$_SESSION['member']])[0] ?? null;
    if ($row && $row['active'] == 1 && hash_equals(sha1($row['password']), $_SESSION['memberkey'] ?? '')) $member = $row;
    return $member;
}

// Ids linked to a member. Kinds: property, favourite, enquiry
function rs_member_items($db, $member, $kind)
{
    return $member ? array_map('intval', array_column($db->selectData('member_items', ['member_id' => $member['id'], 'kind' => $kind], '*', 'item_id DESC'), 'item_id')) : [];
}

function rs_member_link($db, $member, $kind, $itemId)
{
    if ($member) $db->insertData('member_items', ['member_id' => $member['id'], 'kind' => $kind, 'item_id' => (int)$itemId]);
}

function rs_favourite_button($id, $class = 'rs-heart', $text = false)
{
    global $db, $BASE_URL;
    static $saved = null;
    if ($saved === null) $saved = rs_member_items($db, rs_member($db), 'favourite');
    $on = in_array((int)$id, $saved, true);
    echo '<button type="button" class="' . $class . '" data-favourite="' . (int)$id . '" data-url="' . e($BASE_URL) . '" aria-pressed="' . ($on ? 'true' : 'false') . '" aria-label="Save to favourites"><i class="fa-' . ($on ? 'solid' : 'regular') . ' fa-heart"></i>' . ($text ? ' Favourite' : '') . '</button>';
}

function rs_delete_property($db, $row)
{
    $id = (int)$row['userid'];
    $images = array_merge([$row['img']], array_column($db->selectData('gallery', ['p_id' => $id]), 'img'));
    $db->deleteMultipleData('user_category', 'userid', [$id]);
    $db->deleteMultipleData('gallery', 'p_id', [$id]);
    foreach ($images as $image) rs_delete_image($db, $image);
}

function rs_password_error($password, $repeat)
{
    if (strlen($password) < 8 || strlen($password) > 72) return 'The password needs 8 to 72 characters.';
    return $password === $repeat ? '' : 'The two passwords are different.';
}
