<?php
$menuBranch = function ($parentId) use (&$menuBranch, $categories) {
    echo '<ul>';
    foreach ($categories[$parentId] ?? [] as $row) {
        if ($row['h_stets'] != 1 || !rs_visible($row, $categories)) continue;
        echo '<li><a href="' . e(rs_link($row['main_url'])) . '">' . e(rs_plain($row['title'])) . '</a>';
        if (!empty($categories[(int)$row['userid']])) $menuBranch((int)$row['userid']);
        echo '</li>';
    }
    echo '</ul>';
};
$navLink = function ($slug, $label) use ($BASE_URL, $url) {
    echo '<li><a href="' . e($BASE_URL . $slug) . '"' . ($slug === $url ? ' aria-current="page"' : '') . '>' . e($label) . '</a></li>';
};
?>
<header class="rs-header">
    <a class="rs-logo" href="<?= e($BASE_URL) ?>"><img src="<?= e(rs_upload($logo['img_logo'] ?? '')) ?>" alt="Ridhi Sidhi Infra"></a>
    <button class="rs-burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="rsNav"><i class="fa-solid fa-bars"></i></button>
    <nav class="rs-nav" id="rsNav" aria-label="Main">
        <ul>
            <?php $navLink('', 'Home'); $navLink('about-us', 'About Us'); $navLink('properties', 'Properties'); ?>
            <?php foreach ($categories[0] ?? [] as $row): if ($row['h_stets'] != 1) continue; ?>
                <li class="rs-drop">
                    <button type="button" aria-expanded="false"><?= e(rs_plain($row['title'])) ?> <i class="fa-solid fa-chevron-down"></i></button>
                    <?php $menuBranch((int)$row['userid']); ?>
                </li>
            <?php endforeach; ?>
            <?php if (rs_posts($db)) $navLink('blog', 'Blog'); $navLink('gallery', 'Gallery'); $navLink('contact-us', 'Contact'); ?>
        </ul>
        <div class="rs-nav-end">
            <a class="rs-nav-phone" href="tel:+91<?= e($phone) ?>"><i class="fa-solid fa-phone"></i> +91 <?= e($phone) ?></a>
            <a class="rs-nav-add" href="<?= e($BASE_URL) ?>add-property"><i class="fa-solid fa-circle-plus"></i> Add Property <span>FREE</span></a>
            <a class="rs-nav-login" href="<?= e($BASE_URL . ($account ? 'account' : 'login')) ?>"><i class="fa-regular fa-circle-user"></i> <?= $account ? 'My Account' : 'Login / Register' ?></a>
        </div>
    </nav>
</header>
<main>
