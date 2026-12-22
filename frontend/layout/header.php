<?php
require_once __DIR__ . '/../../backend/helpers.php';

$segments = array_map('rawurldecode', explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/')));
$url = $segments[0];
$url2 = $segments[1] ?? '';
$location = $url !== '' ? $db->selectData('user_location', ['url' => $url]) : [];

// SEO: static pages have their own row, everything else uses its category row
$staticIds = ['' => 1, 'about-us' => 2, 'gallery' => 3, 'contact-us' => 4];
$meta = isset($staticIds[$url])
    ? $db->selectData('user_static_page', ['id' => $staticIds[$url]])
    : $db->selectData('user_category', ['main_url' => $url2 ?: $url]);
$meta = $meta[0] ?? [];
$metatitle = (rs_plain($meta['meta_title'] ?? '') ?: 'Ridhi Sidhi Infra') . rs_place();

$canonical_url = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://')
    . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?');
$logo = $db->selectData('user_logo')[0] ?? [];
$web = $db->selectData('company_details')[0] ?? [];
$social = $db->selectData('social_links')[0] ?? [];
$phone = rs_phone($web['user_number'] ?? '');
$email = $web['user_gmail'] ?? '';
$categories = rs_children($db);
$account = rs_member($db); // starts the session before any output
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($metatitle) ?></title>
    <meta name="description" content="<?= e(rs_plain($meta['meta_content'] ?? '')) ?>">
    <meta name="keywords" content="<?= e(rs_plain($meta['meta_keyword'] ?? '')) ?>">
    <link rel="canonical" href="<?= e($canonical_url) ?>">
    <link rel="icon" href="<?= e(rs_upload($logo['img_logo'] ?? '')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= $BASE_URL ?>frontend/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $BASE_URL ?>frontend/assets/css/all.min.css">
    <link rel="stylesheet" href="<?= $BASE_URL ?>frontend/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?= $BASE_URL ?>frontend/assets/css/theme.css?v=<?= filemtime(__DIR__ . "/../assets/css/theme.css") ?>">
</head>
<body>
<div class="rs-float">
    <a href="tel:+91<?= e($phone) ?>" aria-label="Call now"><i class="fa-solid fa-phone"></i></a>
    <a href="https://wa.me/91<?= e($phone) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
</div>
