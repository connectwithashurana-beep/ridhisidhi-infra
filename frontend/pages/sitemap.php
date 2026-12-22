<?php
// List of all public pages, for Google
header('Content-Type: application/xml; charset=utf-8');

$slugs = [];
foreach ($db->selectData('user_category') as $row) {
    if (rs_visible($row, rs_children($db))) $slugs[] = rawurlencode($row['main_url']);
}
$links = $slugs;
foreach ($db->selectData('user_location') as $place) {
    $city = rawurlencode($place['url']);
    $links[] = $city;
    foreach ($slugs as $slug) $links[] = "$city/$slug";
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($links as $link): ?>
    <url><loc><?= e($BASE_URL . $link) ?></loc></url>
<?php endforeach; ?>
</urlset>
