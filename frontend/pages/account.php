<?php
require_once "backend/helpers.php";
$member = rs_member($db);
if (!$member) {
    header('Location: ' . $BASE_URL . 'login');
    exit;
}
header('Cache-Control: no-store');
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$tabs = ['' => ['Dashboard', 'gauge'], 'properties' => ['My Properties', 'house'], 'favourites' => ['My Favourites', 'heart'], 'enquiries' => ['My Enquiries', 'message'], 'profile' => ['Profile', 'user']];
$tab = isset($tabs[$url2]) ? $url2 : '';
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$rows = [];
foreach ($categories as $group) {
    foreach ($group as $row) $rows[(int)$row['userid']] = $row;
}
$mine = [];
foreach (rs_member_items($db, $member, 'property') as $id) {
    if (isset($rows[$id])) $mine[] = $rows[$id];
}
$favouriteIds = rs_member_items($db, $member, 'favourite');
$favourites = array_values(array_filter(rs_properties($categories), function ($row) use ($favouriteIds) {
    return in_array((int)$row['userid'], $favouriteIds, true);
}));
$enquiries = [];
foreach (rs_member_items($db, $member, 'enquiry') as $id) {
    if ($row = $db->selectData('user_enquery', ['id' => $id])[0] ?? null) $enquiries[] = $row;
}
$live = count(array_filter($mine, function ($row) { return $row['m_stets'] == 1; }));

$showMine = function ($list) use ($BASE_URL) {
    if (!$list) {
        echo '<p class="rs-empty">You have not listed a property yet.</p>';
        return;
    }
    foreach ($list as $row): $title = e(rs_plain($row['title'])); $status = rs_fact($row, 'Status'); ?>
        <div class="rs-row">
            <img src="<?= e(rs_upload($row['img'])) ?>" alt="" loading="lazy">
            <div><b><?= $title ?></b><span><?= e(rs_fact($row, 'Price|Starting Price') ?: 'Contact for Price') ?></span></div>
            <span class="rs-badge <?= $row['m_stets'] == 1 ? 'is-live' : '' ?>"><?= $row['m_stets'] == 1 ? e($status ?: 'Live') : 'Not live: waiting or hidden' ?></span>
            <?php if ($row['m_stets'] == 1): ?><a class="rs-btn rs-btn-line" href="<?= e($BASE_URL . rawurlencode($row['main_url'])) ?>">View</a><?php endif; ?>
            <form action="<?= e($BASE_URL) ?>backend/forms/account.php" method="post" data-confirm="Delete this property and its photos? This cannot be undone.">
                <input type="hidden" name="action" value="delete_property"><input type="hidden" name="id" value="<?= (int)$row['userid'] ?>">
                <button class="rs-btn rs-btn-line" type="submit" aria-label="Delete <?= $title ?>"><i class="fa-regular fa-trash-can"></i></button>
            </form>
        </div>
    <?php endforeach;
};
?>
<section class="rs-account rs-soft">
    <div class="container">
        <div class="rs-account-grid">
            <aside class="rs-account-menu">
                <div class="rs-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(rs_plain($member['name']), 0, 1))) ?></div>
                <b><?= e(rs_plain($member['name'])) ?></b>
                <small><?= e(rs_plain($member['email'])) ?></small>
                <nav aria-label="My account">
                    <?php foreach ($tabs as $slug => [$label, $icon]): ?>
                        <a href="<?= e($BASE_URL . 'account' . ($slug ? '/' . $slug : '')) ?>" <?= $slug === $tab ? 'aria-current="page"' : '' ?>><i class="fa-solid fa-<?= $icon ?>"></i> <?= $label ?></a>
                    <?php endforeach; ?>
                    <a href="<?= e($BASE_URL) ?>add-property"><i class="fa-solid fa-plus"></i> Add Property</a>
                </nav>
                <form action="<?= e($BASE_URL) ?>backend/forms/account.php" method="post"><button name="action" value="logout" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
            </aside>
            <div>
                <h1><?= $tab === '' ? 'Hello, ' . e(rs_plain($member['name'])) : $tabs[$tab][0] ?></h1>
                <?php rs_flash($flash); ?>
                <?php if ($tab === ''): ?>
                    <div class="rs-counts">
                        <?php foreach ([['My properties', count($mine), 'house', 'properties'], ['Live on website', $live, 'circle-check', 'properties'], ['Favourites', count($favourites), 'heart', 'favourites'], ['Enquiries', count($enquiries), 'message', 'enquiries']] as [$label, $count, $icon, $to]): ?>
                            <a href="<?= e($BASE_URL . 'account/' . $to) ?>"><i class="fa-solid fa-<?= $icon ?>"></i><span><?= $label ?><b><?= $count ?></b></span></a>
                        <?php endforeach; ?>
                    </div>
                    <div class="rs-panel"><h2>Latest properties</h2><?php $showMine(array_slice($mine, 0, 3)); ?><a class="rs-btn mt-3" href="<?= e($BASE_URL) ?>add-property">Add Property</a></div>
                <?php elseif ($tab === 'properties'): ?>
                    <div class="rs-panel"><?php $showMine($mine); ?><p class="mt-3">Our team checks every new property before it goes live. To change the details of a listing, please <a class="rs-link" href="<?= e($BASE_URL) ?>contact-us">contact us</a>.</p></div>
                <?php elseif ($tab === 'favourites'): ?>
                    <?php if ($favourites) rs_grid($favourites); else echo '<div class="rs-panel"><p class="rs-empty">Press the heart on a property to save it here.</p></div>'; ?>
                <?php elseif ($tab === 'enquiries'): ?>
                    <div class="rs-panel">
                        <?php if (!$enquiries): ?><p class="rs-empty">You have not sent an enquiry yet.</p><?php endif; ?>
                        <?php foreach ($enquiries as $row): ?>
                            <div class="rs-row"><div><b><?= e(rs_plain($row['url']) ?: 'General enquiry') ?></b><span><?= e(rs_plain($row['message'])) ?></span><small><?= e(date('d M Y', strtotime($row['create_at']))) ?></small></div>
                                <span class="rs-badge <?= $row['stets'] == 1 ? 'is-live' : '' ?>"><?= $row['stets'] == 1 ? 'Answered' : 'Received' ?></span></div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="rs-panel"><h2>Your details</h2>
                        <form class="rs-form" action="<?= e($BASE_URL) ?>backend/forms/account.php" method="post">
                            <input type="hidden" name="action" value="profile">
                            <label>Full Name<input name="name" maxlength="100" autocomplete="name" value="<?= e(rs_plain($member['name'])) ?>" required></label>
                            <label>Mobile Number<input type="tel" name="mobile" pattern="(\+?91[\s\-]?|0)?[0-9]{10}" title="10 digit mobile number" autocomplete="tel" value="<?= e($member['mobile']) ?>" required></label>
                            <button class="rs-btn" type="submit">Save</button>
                        </form></div>
                    <div class="rs-panel"><h2>Change password</h2>
                        <form class="rs-form" action="<?= e($BASE_URL) ?>backend/forms/account.php" method="post">
                            <input type="hidden" name="action" value="password">
                            <label class="rs-wide">Current Password<input type="password" name="current" autocomplete="current-password" required></label>
                            <label>New Password<input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required></label>
                            <label>New Password Again<input type="password" name="repeat" minlength="8" maxlength="72" autocomplete="new-password" required></label>
                            <button class="rs-btn" type="submit">Change Password</button>
                        </form></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
