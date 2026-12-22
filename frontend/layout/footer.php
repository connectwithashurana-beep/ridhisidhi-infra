</main>
<footer class="rs-footer">
    <div class="container">
        <div class="rs-footer-top">
            <a class="rs-footer-logo" href="<?= e($BASE_URL) ?>"><img src="<?= e(rs_upload($logo['img_logo'] ?? '')) ?>" alt="Ridhi Sidhi Infra"></a>
            <a class="rs-footer-contact" href="tel:+91<?= e($phone) ?>"><i class="fa-solid fa-phone"></i><span>Call us<b>+91 <?= e($phone) ?></b></span></a>
            <a class="rs-footer-contact" href="mailto:<?= e($email) ?>"><i class="fa-regular fa-envelope"></i><span>Email us<b><?= e($email) ?></b></span></a>
        </div>
        <div class="row gy-4 rs-footer-cols">
            <div class="col-lg-4 col-md-6">
                <h2>About us</h2>
                <p>Ridhi Sidhi Infra offers residential plots, commercial plots, and 1 to 6 BHK flats, focusing on quality, trust, transparency, and customer satisfaction.</p>
                <div class="rs-footer-social">
                    <?php // shortcut: a profile not filled in Admin -> Social Links links to '#', fill those links before launch.
                    foreach (['Facebook' => ['facebook-f', $social['usre_facebook'] ?? '', '#1877f2'], 'Instagram' => ['instagram', $social['user_instagram'] ?? '', '#e1306c'], 'WhatsApp' => ['whatsapp', 'https://wa.me/91' . $phone, '#25d366'], 'LinkedIn' => ['linkedin-in', $social['user_linkdin'] ?? '', '#0a66c2']] as $name => [$icon, $url, $color]): ?>
                        <a href="<?= e($url ?: '#') ?>" target="_blank" rel="noopener" aria-label="<?= $name ?>" style="--c: <?= $color ?>"><i class="fa-brands fa-<?= $icon ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h2>Quick links</h2>
                <ul>
                    <?php foreach (['' => ['Home', 'house'], 'about-us' => ['About Us', 'circle-info'], 'properties' => ['Properties', 'city'], 'add-property' => ['Add Property', 'circle-plus'], 'gallery' => ['Gallery', 'images'], 'contact-us' => ['Contact Us', 'envelope'], 'frontend/assets/images/THE%20RIYASAT%20SANKALP.pdf' => ['Download Brochure', 'file-pdf']] as $slug => [$label, $icon]):
                        if (substr($slug, -4) === '.pdf' && !is_file(__DIR__ . '/../../' . rawurldecode($slug))) continue; ?>
                        <li><a href="<?= e($BASE_URL . $slug) ?>"><i class="fa-solid fa-<?= $icon ?>"></i><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h2>Popular properties</h2>
                <ul>
                    <?php foreach (array_slice(rs_featured(rs_properties($categories)), 0, 5) as $row): ?>
                        <li><a href="<?= e(rs_link($row['main_url'])) ?>"><i class="fa-solid fa-building"></i><?= e(rs_plain($row['title'])) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h2>Our address</h2>
                <p class="rs-footer-address"><i class="fa-solid fa-location-dot"></i><?= e($web['short_adress'] ?? '') ?></p>
                <a class="rs-footer-map" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($web['short_adress'] ?? 'Ridhi Sidhi Infra Kota') ?>" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right"></i> Get directions</a>
            </div>
        </div>
        <div class="rs-footer-bottom">
            <p>&copy; <?= date('Y') ?> Ridhi Sidhi Infra. All rights reserved.</p>
            <a class="rs-footer-credit" href="https://www.webvyaparsolution.com/" target="_blank" rel="noopener"><span>Crafted by</span> Web Vyapar Solution Pvt Ltd <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        </div>
    </div>
</footer>
<button class="rs-top" type="button" aria-label="Back to top"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" pathLength="100"/></svg><i class="fa-solid fa-arrow-up"></i></button>
<script src="<?= $BASE_URL ?>frontend/assets/js/swiper-bundle.min.js"></script>
<script src="<?= $BASE_URL ?>frontend/assets/js/theme.js?v=<?= filemtime(__DIR__ . "/../assets/js/theme.js") ?>"></script>
</body>
</html>
