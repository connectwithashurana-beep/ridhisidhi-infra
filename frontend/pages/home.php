<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";
include "frontend/layout/slider.php";

$properties = rs_properties($categories);
$image = $BASE_URL . 'frontend/assets/images/';

// The 2025 reviews in the database are about a crane company, so only newer ones are shown.
$reviews = array_filter($db->selectData('user_testimonials', [], '*', 'user_id DESC'), function ($row) {
    return $row['create_at'] >= '2026-01-01';
});
$reviews = array_map(function ($row) {
    return [rs_plain($row['aurthor_name'] ?: $row['title']), rs_plain($row['short_desc'])];
}, array_slice($reviews, 0, 8));

$searches = [];
foreach (['1 BHK' => 'bed', 'Flat' => 'building', 'Villa' => 'house-chimney', 'Residential' => 'city', 'Commercial' => 'shop', 'Furnished' => 'couch'] as $term => $icon) {
    if ($count = count(rs_search($properties, $term))) {
        $searches[$term] = [$icon, $count];
    }
}

$cities = [];
foreach ($properties as $property) {
    if (($property['parent']['p_id'] ?? 0) != 0) {
        $cities[$property['parent']['userid']][] = $property;
    }
}
?>

<?php if ($searches): ?>
<section class="rs-section pb-0">
    <div class="container">
        <?php rs_heading('Try Searching For', 'Pick a property type to see what is available right now.'); ?>
        <div class="rs-tiles">
            <?php foreach ($searches as $term => [$icon, $count]): ?>
                <a class="rs-tile" href="<?= e($BASE_URL . 'properties?q=' . rawurlencode($term)) ?>">
                    <i class="fa-solid fa-<?= $icon ?>"></i><b><?= e($term) ?></b><?= $count ?> <?= $count === 1 ? 'Property' : 'Properties' ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="rs-section">
    <div class="container">
        <?php rs_heading('Our Latest Properties', 'Explore our premium residential and commercial properties.'); ?>
        <?php rs_grid(array_slice(rs_featured($properties), 0, 9)); ?>
        <div class="rs-actions"><a class="rs-btn" href="<?= e($BASE_URL) ?>properties">View All Properties</a></div>
    </div>
</section>

<?php
$rentLink = 'properties';
$saleLink = 'properties';
foreach ($categories[0] ?? [] as $root) {
    if (rs_type_label($root) === 'For Rent') $rentLink = 'properties?type=' . (int)$root['userid'];
    if (rs_type_label($root) === 'For Sale') $saleLink = 'properties?type=' . (int)$root['userid'];
}
// Line icons: a house outline with one of these inside
$glyphs = [
    'search' => '<circle cx="48" cy="60" r="15"/><path d="m59 71 13 12"/>',
    'rupee' => '<circle cx="50" cy="62" r="17"/><path d="M43 54h14M43 60h14M46 54c11 0 11 11 0 11h-2l10 9"/>',
    'growth' => '<path d="m32 72 12-12 8 7 16-16M58 50h11v11"/>',
    'key' => '<circle cx="41" cy="63" r="9"/><path d="M50 63h22v8M64 63v6"/>',
    'plus' => '<circle cx="50" cy="62" r="17"/><path d="M50 53v18M41 62h18"/>',
    'check' => '<path d="m35 63 11 11 21-22"/>',
    'chat' => '<path d="M33 49h34v22H48l-9 8v-8h-6zM41 57h18M41 63h11"/>',
];
$help = [
    'Buying' => [
        ['search', 'Find a home within your budget', 'See flats and plots for sale with their price, size and location in one place.', $saleLink],
        ['rupee', 'Understand your monthly costs', 'Enter the price, down payment and interest rate to estimate your home loan EMI.', '#rsEmi'],
        ['growth', 'Get help with your down payment', 'Not sure how much to pay first? Talk to our team before you choose a property.', 'contact-us'],
    ],
    'Renting' => [
        ['key', 'Find a home for rent', 'See the rental homes available now, with monthly rent and furnishing details.', $rentLink],
        ['check', 'Save the homes you like', 'Create a free account and keep your favourite homes together in your dashboard.', $account ? 'account/favourites' : 'register'],
        ['chat', 'Plan your visit', 'Tell us which home you like and when you are free. Our team will call you back.', 'contact-us'],
    ],
    'Selling' => [
        ['plus', 'List your property', 'Add photos, price and details in a few minutes. We check it before it goes live.', 'add-property'],
        ['growth', 'Follow your listing', 'See in your dashboard if your property is live and manage everything you listed.', $account ? 'account/properties' : 'login'],
        ['rupee', 'Set the right price', 'Share your property details with our team and discuss a price for your area.', 'contact-us'],
    ],
];
?>
<section class="rs-section rs-soft">
    <div class="container">
        <?php rs_heading('Discover How We Can Help', 'Your trusted partner for buying, renting and selling property.'); ?>
        <div class="rs-help-tabs" role="tablist" aria-label="How we can help">
            <?php foreach (array_keys($help) as $i => $name): ?>
                <button type="button" role="tab" id="rsTab<?= $i ?>" aria-controls="rsHelp<?= $i ?>" aria-selected="<?= $i ? 'false' : 'true' ?>" <?= $i ? 'tabindex="-1"' : '' ?>><?= $name ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach (array_values($help) as $i => $cards): ?>
            <div class="rs-help" role="tabpanel" id="rsHelp<?= $i ?>" aria-labelledby="rsTab<?= $i ?>" <?= $i ? 'hidden' : '' ?>>
                <?php foreach ($cards as [$icon, $title, $text, $link]): ?>
                    <div class="rs-help-card">
                        <svg viewBox="0 0 100 100" aria-hidden="true"><path class="rs-house" d="M12 94h76M15 48 4 48 50 4l46 44H85M15 48v46M85 48v46"/><?= $glyphs[$icon] ?></svg>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                        <a class="rs-btn rs-btn-line" href="<?= e($link[0] === '#' ? $link : $BASE_URL . $link) ?>" aria-label="Learn more: <?= e($title) ?>">Learn More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="rs-section">
    <div class="container">
        <div class="row g-5 align-items-center rs-split">
            <div class="col-lg-6">
                <h2>Plan Your Home Loan EMI</h2>
                <p>Estimate your monthly payment before you choose a property.</p>
                <form class="rs-form" id="rsEmi">
                    <label>Property Price (₹)<input type="number" name="amount" value="1600000" min="1" required></label>
                    <label>Down Payment (₹)<input type="number" name="down" value="320000" min="0" required></label>
                    <label>Interest Rate (% per year)<input type="number" name="rate" value="8.5" min="0" max="50" step="0.05" required></label>
                    <label>Loan Period (years)<input type="number" name="years" value="20" min="1" max="40" required></label>
                    <p class="rs-wide rs-emi-total">Your estimated monthly payment: <output>—</output></p>
                    <a class="rs-btn" href="<?= e($BASE_URL) ?>contact-us">Talk to Us</a>
                    <button class="rs-btn rs-btn-line" type="reset">Start Over</button>
                </form>
            </div>
            <div class="col-lg-6"><img src="<?= $image ?>real23.jfif" alt="Living room" loading="lazy"></div>
        </div>
    </div>
</section>

<?php if ($cities): ?>
<section class="rs-section pt-0">
    <div class="container">
        <?php rs_heading('Explore Our Locations', 'Find your dream property in your city.'); ?>
        <div class="rs-cities">
            <?php foreach ($cities as $list): $city = $list[0]['parent']; ?>
                <a class="rs-city" href="<?= e(rs_link($city['main_url'])) ?>">
                    <img src="<?= e(rs_upload($city['img'] ?: $list[0]['img'])) ?>" alt="" loading="lazy">
                    <span><b><?= e(rs_plain($city['title'])) ?></b><?= count($list) ?> <?= count($list) === 1 ? 'Property' : 'Properties' ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="rs-section rs-soft">
    <div class="container">
        <div class="row g-5 align-items-center rs-split">
            <div class="col-lg-6"><img src="<?= $image ?>real21.jfif" alt="Home interior" loading="lazy"></div>
            <div class="col-lg-6">
                <h2>Find Your Dream Property in 3 Simple Steps</h2>
                <p>Ridhi Sidhi Infra is dedicated to helping you find the right property for your home, business, and investment needs.</p>
                <ol class="rs-steps">
                    <li><h3>Explore Properties</h3>Browse residential plots, commercial plots, and apartments in different locations.</li>
                    <li><h3>Choose Your Property</h3>Select from 1 to 6 BHK flats, plots, and commercial properties according to your budget.</li>
                    <li><h3>Connect &amp; Book Your Property</h3>Contact our team, get the details, schedule a visit, and take the next step.</li>
                </ol>
                <a class="rs-btn" href="<?= e($BASE_URL) ?>about-us">More About Us</a>
            </div>
        </div>
    </div>
</section>

<section class="rs-band">
    <div class="container">
        <?php rs_heading('Let’s Work Together', 'Building trust, creating tomorrow.'); ?>
        <?php
        $projects = array_values(array_filter(rs_featured($properties), function ($row) { return rs_type_label($row['root'] ?? []) === 'For Sale'; }));
        // Enough names to fill the row, then one more copy so the loop has no gap
        if ($projects):
            $projects = array_merge(...array_fill(0, (int)ceil(8 / count($projects)), $projects)); ?>
            <div class="rs-marquee">
                <div>
                    <?php foreach ([false, true] as $copy): foreach ($projects as $row): ?>
                        <a href="<?= e(rs_link($row['main_url'])) ?>" <?= $copy ? 'aria-hidden="true" tabindex="-1"' : '' ?>><i class="fa-solid fa-building"></i><span><?= e(rs_plain($row['title'])) ?></span></a>
                    <?php endforeach; endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="rs-stats">
            <div><b>1500+</b>Property Listings</div>
            <div><b>500+</b>Property Options</div>
            <div><b>2000+</b>Happy Customers</div>
        </div>
        <div class="rs-cta">
            <div>
                <h2>Want to Sell or Rent Out Your Property?</h2>
                <p>List your property with Ridhi Sidhi Infra and reach the right buyers.</p>
                <a class="rs-btn" href="<?= e($BASE_URL) ?>add-property">List Your Property</a>
            </div>
            <img src="<?= $image ?>real24.jfif" alt="" loading="lazy">
        </div>
    </div>
</section>

<?php
// Three sliders: trending (picked in admin), then every rent and every sale property
$byType = function ($label) use ($properties) {
    return array_values(array_filter($properties, function ($row) use ($label) { return rs_type_label($row['root'] ?? []) === $label; }));
};
$sliders = [
    ['Trending Properties', 'The properties buyers are looking at the most right now.', array_values(array_filter($properties, function ($row) { return $row['f_stets'] == 1; })), '', ''],
    ['Properties for Rent', 'Ready-to-move homes and spaces on monthly rent. Pick one and book a visit.', $byType('For Rent'), 'rs-soft', 'rent'],
    ['Properties for Sale', 'Plots, villas, flats and commercial spaces you can own.', $byType('For Sale'), '', 'sale'],
];
foreach ($sliders as [$title, $text, $rows, $class, $kind]): if (!$rows) continue; ?>
<section class="rs-section <?= $class ?>">
    <div class="container">
        <?php rs_heading($title, $text); ?>
        <div class="rs-trend">
            <div class="swiper rs-trend-slider">
                <div class="swiper-wrapper">
                    <?php foreach ($rows as $row): ?>
                        <div class="swiper-slide"><?php rs_card($row); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="rs-trend-prev" type="button" aria-label="Previous property"><i class="fa-solid fa-arrow-left"></i></button>
            <button class="rs-trend-next" type="button" aria-label="Next property"><i class="fa-solid fa-arrow-right"></i></button>
            <div class="rs-trend-time" aria-hidden="true"><span></span></div>
        </div>
        <?php if ($kind): ?>
            <div class="text-center mt-4"><a class="rs-btn" href="<?= e($BASE_URL . 'properties?type=' . (int)($rows[0]['root']['userid'] ?? 0)) ?>">View all <?= count($rows) ?> <?= $kind ?> properties <i class="fa-solid fa-arrow-right"></i></a></div>
        <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>

<section class="rs-section">
    <div class="container">
        <?php rs_heading('What Our Customers Say'); ?>
        <div class="row g-4">
            <?php foreach ($reviews ?: [
                ['Happy Customer', 'I had a great experience exploring properties with Ridhi Sidhi Infra. Their team helped me understand different residential property options.'],
                ['Satisfied Customer', 'The property selection process was simple and convenient. I received helpful guidance throughout my property search.'],
                ['Happy Investor', 'Ridhi Sidhi Infra made it easier to explore commercial property opportunities. The team was supportive and responsive.'],
                ['Happy Investor', 'From exploring properties to understanding available options, the overall experience was smooth and convenient.'],
            ] as [$name, $text]): ?>
                <div class="col-lg-3 col-md-6">
                    <blockquote class="rs-review m-0"><i class="fa-solid fa-quote-left"></i><p><?= e($text) ?></p><footer><?= e($name) ?></footer></blockquote>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php $posts = array_slice(rs_posts($db), 0, 3); if ($posts): ?>
<section class="rs-section rs-soft">
    <div class="container">
        <?php rs_heading('Latest From Our Blog', 'Property tips, market updates and buying guides from our team.'); ?>
        <div class="rs-grid"><?php array_map('rs_post_card', $posts); ?></div>
        <div class="rs-actions"><a class="rs-btn rs-btn-line" href="<?= e($BASE_URL) ?>blog">View All Blogs</a></div>
    </div>
</section>
<?php endif; ?>
<?php include "frontend/layout/footer.php"; ?>
