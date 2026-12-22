<section class="rs-hero">
    <div class="swiper rs-hero-slides">
        <div class="swiper-wrapper">
            <?php foreach ($db->selectData('user_slider', ['stets' => 1]) as $slide): ?>
                <div class="swiper-slide"><img src="<?= e(rs_upload($slide['img'])) ?>" alt=""></div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="container rs-hero-text">
        <h1>Find Your Dream Home<?= e(rs_place()) ?></h1>
        <p>Residential plots, commercial plots and 1 to 6 BHK flats with Ridhi Sidhi Infra.</p>
        <?php include __DIR__ . '/search.php'; ?>
    </div>
</section>
