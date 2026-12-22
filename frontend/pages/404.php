<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

rs_banner('Page Not Found');
?>
<section class="rs-section">
    <div class="container rs-message">
        <h2>Sorry, we could not find that page</h2>
        <div class="rs-actions">
            <a class="rs-btn" href="<?= e($BASE_URL) ?>properties">View Properties</a>
            <a class="rs-btn rs-btn-line" href="<?= e($BASE_URL) ?>">Back to Home</a>
        </div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
