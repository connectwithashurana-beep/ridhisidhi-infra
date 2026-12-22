<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$slug = ($segments[2] ?? '') ?: ($url2 ?: $url);
$row = $db->selectData('user_category', ['main_url' => $slug])[0]
    ?? $db->selectData('user_product', ['main_url' => $slug])[0];
$title = rs_plain($row['title']) . rs_place();
$similar = array_filter(rs_properties($categories), function ($p) use ($row) {
    return $p['main_url'] !== $row['main_url'];
});
// same city first
usort($similar, function ($a, $b) use ($row) {
    return ($b['p_id'] == $row['p_id']) <=> ($a['p_id'] == $row['p_id']);
});
$photos = isset($categories[$row['p_id']]) ? $db->selectData('gallery', ['p_id' => $row['userid']]) : [];
rs_banner($title);
?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'RealEstateListing',
    'name' => $title,
    'image' => rs_upload($row['img']),
    'description' => rs_plain($row['meta_content']),
    'url' => $canonical_url,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
</script>
<section class="rs-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <?php $slides = array_merge($row['img'] ? [['img' => $row['img'], 'img_title' => $row['img_alt'], 'img_ait' => '']] : [], $photos); ?>
                <?php if ($slides): ?>
                    <div class="swiper rs-photo-slider" aria-label="Property photos">
                        <div class="swiper-wrapper">
                            <?php foreach ($slides as $i => $photo): ?>
                                <div class="swiper-slide"><img src="<?= e(rs_upload($photo['img'])) ?>" alt="<?= e(rs_plain($photo['img_title'] ?: $photo['img_ait']) ?: $title) ?>"<?= $i ? ' loading="lazy"' : '' ?>></div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($slides) > 1): ?>
                            <button type="button" class="rs-photo-prev" aria-label="Previous photo"><i class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="rs-photo-next" aria-label="Next photo"><i class="fa-solid fa-chevron-right"></i></button>
                            <div class="rs-photo-count"></div>
                        <?php endif; ?>
                    </div>
                    <?php if (count($slides) > 1): ?>
                        <div class="rs-photo-thumbs">
                            <?php foreach ($slides as $i => $photo): ?>
                                <button type="button" aria-label="Show photo <?= $i + 1 ?>"><img src="<?= e(rs_upload($photo['img'])) ?>" alt="" loading="lazy"></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="rs-desc"><?= rs_html($row['short_desc']) ?></div>
            </div>
            <div class="col-lg-5">
                <div class="rs-side">
                    <h2>Send Your Enquiry</h2>
                    <?php rs_enquiry_form($title); ?>
                    <div class="rs-side-links">
                        <a class="rs-btn rs-btn-line" href="tel:+91<?= e($phone) ?>"><i class="fa-solid fa-phone"></i> Call</a>
                        <a class="rs-btn rs-btn-line" href="https://wa.me/91<?= e($phone) ?>?text=<?= rawurlencode('Hello, I am interested in ' . $title) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                        <?php rs_favourite_button($row['userid'], 'rs-btn rs-btn-line', true); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php if ($similar): ?>
<section class="rs-section rs-soft">
    <div class="container">
        <?php rs_heading('Similar Properties'); rs_grid(array_slice($similar, 0, 3)); ?>
    </div>
</section>
<?php endif; ?>
<?php include "frontend/layout/footer.php"; ?>
