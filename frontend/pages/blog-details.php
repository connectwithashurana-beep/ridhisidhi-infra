<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$row = $db->selectData('user_product', ['main_url' => $url])[0];
$recent = array_slice(array_filter(rs_posts($db), function ($post) use ($row) {
    return $post['userid'] != $row['userid'];
}), 0, 4);
$share = rawurlencode($canonical_url);
rs_banner(rs_plain($row['title']));
?>
<section class="rs-section">
    <div class="container rs-blog">
        <article>
            <?php if ($row['img']): ?><img class="rs-main-img" src="<?= e(rs_upload($row['img'])) ?>" alt="<?= e(rs_plain($row['img_alt'])) ?>"><?php endif; ?>
            <p class="rs-post-date"><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($row['create_at'])) ?> &middot; <?= rs_read_time($row) ?> min read &middot; Ridhi Sidhi Infra</p>
            <div class="rs-desc"><?= rs_html($row['short_desc']) ?></div>
            <div class="rs-desc"><?= rs_html($row['long_desc']) ?></div>
            <div class="rs-share">
                <b>Share:</b>
                <a href="https://wa.me/?text=<?= $share ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $share ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $share ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a class="ms-auto" href="<?= e($BASE_URL) ?>blog" aria-label="All blogs"><i class="fa-solid fa-arrow-left"></i></a>
            </div>
        </article>
        <aside>
            <?php if ($recent): ?>
                <div>
                    <h2>Recent Posts</h2>
                    <ul>
                        <?php foreach ($recent as $post): ?>
                            <li><a href="<?= e($BASE_URL . rawurlencode($post['main_url'])) ?>"><img src="<?= e(rs_upload($post['img'])) ?>" alt="" loading="lazy"><span><?= e(rs_plain($post['title'])) ?><small><?= date('d M Y', strtotime($post['create_at'])) ?></small></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div>
                <h2>Looking for a property?</h2>
                <p>Tell us what you need and our team will call you.</p>
                <a class="rs-btn w-100" href="<?= e($BASE_URL) ?>contact-us">Contact Us</a>
            </div>
        </aside>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
