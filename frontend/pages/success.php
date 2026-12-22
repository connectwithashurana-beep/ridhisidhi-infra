<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

rs_banner('Thank You');
?>
<section class="rs-section">
    <div class="container rs-message">
        <i class="fa-regular fa-circle-check"></i>
        <h2>Your enquiry has been received</h2>
        <p>We will get back to you shortly. You can also reach us right now.</p>
        <div class="rs-actions">
            <a class="rs-btn" href="https://wa.me/91<?= e($phone) ?>?text=<?= rawurlencode('Hello, I just submitted an enquiry on your website.') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
            <a class="rs-btn rs-btn-line" href="tel:+91<?= e($phone) ?>">Call Now</a>
            <a class="rs-btn rs-btn-line" href="<?= e($BASE_URL) ?>">Back to Home</a>
        </div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
