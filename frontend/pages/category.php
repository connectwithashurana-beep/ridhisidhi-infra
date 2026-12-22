<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$row = $db->selectData('user_category', ['main_url' => $url2 ?: $url])[0];
$root = null;
foreach ($categories[0] ?? [] as $top) {
    if ($top['userid'] == $row['p_id']) $root = $top;
}
rs_banner(rs_plain($row['title']) . rs_place());
?>
<section class="rs-section">
    <div class="container">
        <?php rs_grid(rs_properties($categories, (int)$row['userid'], $root ?? $row, $row), true); ?>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
