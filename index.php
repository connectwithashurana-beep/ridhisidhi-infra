<?php
// Every website address comes here (see .htaccess) and gets its page from frontend/pages.
require_once __DIR__ . '/backend/config/config.php';
require_once __DIR__ . '/backend/helpers.php';

// "/ridhisidhi/kota/the-matrix" becomes ['kota', 'the-matrix']
$folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$path = $_SERVER['PATH_INFO'] ?? '';
if ($path === '') {
    $path = (string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($folder !== '' && strpos($path . '/', $folder . '/') === 0) $path = substr($path, strlen($folder));
}
$path = trim(preg_replace('#^/?index\.php/?#', '', $path), '/');
$_SERVER['PATH_INFO'] = $path === '' ? '' : '/' . $path; // header.php reads it
$segments = array_map('rawurldecode', explode('/', $path));
$url = $segments[0];
$url2 = $segments[1] ?? '';
$url3 = $segments[2] ?? '';

if ($url === 'admin') {
    header('Location: ' . $BASE_URL . 'backend/admin/index.php');
    exit;
}

// Pages with a fixed address
$pages = [
    '' => 'home',
    'about-us' => 'about',
    'properties' => 'properties',
    'add-property' => 'add-property',
    'gallery' => 'gallery',
    'exhibition' => 'gallery',
    'contact-us' => 'contact',
    'blog' => 'blog',
    'market-area' => 'market-area',
    'login' => 'login',
    'register' => 'login',
    'account' => 'account',
    'success-page' => 'success',
    'sitemap.xml' => 'sitemap',
];

// Properties, cities and blog posts have their address in the database
function page_type($db, $slug)
{
    $row = $db->selectData('user_category', ['main_url' => $slug])[0] ?? null;
    if (!$row || !rs_visible($row, rs_children($db))) return null; // switched off, or waiting for approval
    return rs_is_group($row, rs_children($db)) ? 'category' : 'property-details';
}

$page = $pages[$url] ?? null;
$location = [];
if (!$page) {
    $location = $db->selectData('user_location', ['url' => $url]);
    if ($location && $url2 === '') {
        $page = 'home'; // example.com/kota
    } elseif ($location) {
        $slug = $url3 ?: $url2; // example.com/kota/the-matrix
        $page = page_type($db, $slug);
        if ($page === 'category' && $url3 !== '') $page = null;
        if (!$page && $db->selectData('user_product', ['main_url' => $slug, 'm_stets' => 1])) $page = 'property-details';
    } elseif ($url2 === '') {
        $page = page_type($db, $url);
        if (!$page && $db->selectData('user_product', ['main_url' => $url, 'm_stets' => 1])) $page = 'blog-details';
    }
}
if (!$page) {
    http_response_code(404);
    $page = '404';
}
include __DIR__ . "/frontend/pages/$page.php";
