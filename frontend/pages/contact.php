<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$address = $web['short_adress'] ?? '';
rs_banner('Contact Us');
?>
<section class="rs-section rs-soft">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4"><div class="rs-box"><i class="fa-regular fa-envelope"></i><h2 class="h5">Email Address</h2><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p></div></div>
            <div class="col-lg-4"><div class="rs-box"><i class="fa-solid fa-phone"></i><h2 class="h5">Phone Number</h2><p><a href="tel:+91<?= e($phone) ?>">+91 <?= e($phone) ?></a></p></div></div>
            <div class="col-lg-4"><div class="rs-box"><i class="fa-solid fa-location-dot"></i><h2 class="h5">Our Address</h2><p><?= e($address) ?></p></div></div>
        </div>
    </div>
</section>
<section class="rs-section">
    <div class="container">
        <div class="row g-5 rs-split">
            <div class="col-lg-6"><img src="<?= $BASE_URL ?>frontend/assets/images/c1.jfif" alt="Ridhi Sidhi Infra property" loading="lazy"></div>
            <div class="col-lg-6">
                <h2>Get In Touch</h2>
                <p>Have questions about property availability, pricing, locations, or site visits? Our team is here to help.</p>
                <?php rs_enquiry_form('Contact page'); ?>
            </div>
        </div>
    </div>
</section>
<iframe class="rs-map" title="Our location on the map" loading="lazy" src="https://www.google.com/maps?q=<?= rawurlencode($address) ?>&amp;output=embed"></iframe>
<?php include "frontend/layout/footer.php"; ?>
