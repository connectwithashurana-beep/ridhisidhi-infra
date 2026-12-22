<form class="rs-search" action="<?= e($BASE_URL) ?>properties" method="get" role="search">
    <select name="type" aria-label="Property type">
        <option value="">All</option>
        <?php foreach ($categories[0] ?? [] as $row): ?>
            <option value="<?= (int)$row['userid'] ?>"<?= ($type ?? 0) === (int)$row['userid'] ? ' selected' : '' ?>><?= e(rs_type_label($row)) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="search" name="q" value="<?= e($q ?? '') ?>" placeholder="City, project or property type..." aria-label="Search properties">
    <button class="rs-btn" type="submit">Search <i class="fa-solid fa-magnifying-glass"></i></button>
</form>
