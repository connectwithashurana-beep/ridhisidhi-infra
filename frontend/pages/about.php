<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$image = $BASE_URL . 'frontend/assets/images/';
rs_banner('About Us');
?>
<section class="rs-section">
    <div class="container">
        <?php rs_heading('Building Dreams, Creating Opportunities'); ?>
        <?php $text = rs_html($meta['long_desc'] ?? ''); // Page Manager > About Us ?>
        <?php if (mb_strlen(rs_plain($text)) > 60): ?><div class="rs-desc"><?= $text ?></div><?php else: ?>
        <p>At <strong>Ridhi Sidhi Infra</strong>, we believe that finding the right property is the first step towards a better future. We are committed to helping individuals, families, and investors explore the best real estate opportunities. From residential plots and commercial plots to 1, 2, 3, 4, 5 &amp; 6 BHK flats, we offer property options to suit different needs and budgets. Our mission is to make property discovery simple, transparent, and convenient while helping customers make confident real estate decisions. With a focus on quality, trust, and customer satisfaction, Ridhi Sidhi Infra aims to turn your property dreams into reality.</p>
        <?php endif; ?>
        <div class="rs-cities mt-5">
            <?php foreach (['real9.jfif' => 'Residential Properties', 'real10.jfif' => 'Commercial Properties', 'real11.jfif' => 'Premium Residential Flats'] as $file => $label): ?>
                <div class="rs-city"><img src="<?= $image . $file ?>" alt="" loading="lazy"><span><b><?= $label ?></b></span></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="rs-section rs-soft">
    <div class="container">
        <div class="row g-5 align-items-center rs-split">
            <div class="col-lg-6"><img src="<?= $image ?>real28.jfif" alt="Ridhi Sidhi Infra property" loading="lazy"></div>
            <div class="col-lg-6">
                <h2>Your Property Journey Starts with Ridhi Sidhi Infra</h2>
                <p>Finding the right property is an important decision. We help you explore diverse real estate opportunities, whether you are planning to build your dream home, purchase a commercial space, or invest in property.</p>
                <p>We believe in providing a transparent and customer-focused property experience. Explore different property options, compare locations, understand available details, and connect with our team for assistance. Our commitment is to help you make informed property decisions and move closer to your real estate goals with confidence.</p>
                <a class="rs-btn" href="<?= e($BASE_URL) ?>contact-us">Contact Us</a>
            </div>
        </div>
    </div>
</section>
<section class="rs-section" style="background:var(--rs-dark)">
    <div class="container">
        <div class="rs-stats m-0">
            <div><b>1500+</b>Property Listings</div>
            <div><b>500+</b>Property Locations</div>
            <div><b>2000+</b>Happy Customers</div>
            <div><b>100%</b>Customer Commitment</div>
        </div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
