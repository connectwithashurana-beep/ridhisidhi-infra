<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";
rs_banner('Blog');
$posts = rs_posts($db);
?>
<section class="rs-section">
    <div class="container">
        <?php if (!$posts): ?><p class="rs-empty">No articles yet.</p><?php endif; ?>
        <div class="rs-grid"><?php array_map('rs_post_card', $posts); ?></div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
