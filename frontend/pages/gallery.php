<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

rs_banner('Gallery');
?>
<section class="rs-section">
    <div class="container rs-gallery">
        <?php foreach ($db->selectData('gallery', ['p_id' => 0]) as $i => $row): $src = e(rs_upload($row['img'])); ?>
            <a href="<?= $src ?>" target="_blank" rel="noopener"><img src="<?= $src ?>" alt="<?= e(rs_plain($row['img_ait']) ?: 'Gallery photo ' . ($i + 1)) ?>" loading="lazy"></a>
        <?php endforeach; ?>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
