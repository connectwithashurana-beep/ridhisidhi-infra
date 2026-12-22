<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

rs_banner('Market Area');
?>
<section class="rs-section">
    <div class="container rs-tiles">
        <?php foreach ($db->selectData('user_location', ['stets' => 1]) as $row): ?>
            <a class="rs-tile" href="<?= e($BASE_URL . $row['url']) ?>"><i class="fa-solid fa-location-dot"></i><b><?= e(rs_plain($row['title'])) ?></b></a>
        <?php endforeach; ?>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
