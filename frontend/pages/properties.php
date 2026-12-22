<?php
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";

$q = trim((string)(is_string($_GET['q'] ?? '') ? $_GET['q'] ?? '' : ''));
$type = (int)(is_string($_GET['type'] ?? '') ? $_GET['type'] ?? 0 : 0);
$found = rs_search(rs_properties($categories), $q, $type);
rs_banner('Properties');
?>
<section class="rs-section">
    <div class="container">
        <?php include "frontend/layout/search.php"; ?>
        <p class="text-center my-4"><?= count($found) ?> <?= count($found) === 1 ? 'property' : 'properties' ?> found<?= $q !== '' ? ' for “' . e($q) . '”' : '' ?></p>
        <?php rs_grid($found, true); ?>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
