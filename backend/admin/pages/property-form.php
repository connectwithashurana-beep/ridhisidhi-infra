<?php
require "../layout/admin_page.php";

$categories = rs_children($db);
$id = (int)($_GET['id'] ?? 0);
$row = $id ? ($db->selectData('user_category', ['userid' => $id])[0] ?? null) : null;
if ($id && (!$row || rs_is_group($row, $categories))) {
    echo '<div class="container"><div class="page-inner">This property no longer exists. <a href="properties.php">Back to properties</a></div></div>';
    include "../layout/footer.php";
    exit;
}
$fact = function ($field) use ($row) {
    return $row ? e(rs_clean(rs_fact($row, rs_admin_facts()[$field]))) : '';
};
$photos = $row ? $db->selectData('gallery', ['p_id' => $id]) : [];
// A visitor's listing keeps its owner's contact details in the enquiries
$owner = $row && $row['main_url'] !== '' ? ($db->selectData('user_enquery', ['url' => $row['main_url']])[0] ?? null) : null;
$on = function ($column) use ($row) { return !$row || $row[$column] == 1 ? 'checked' : ''; };
?>
<style>
    .ph { width: 150px; }
    .ph img { width: 150px; height: 105px; object-fit: cover; border-radius: 8px; }
</style>
<div class="container">
    <div class="page-inner">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold m-0"><?= $row ? 'Edit property' : 'Add property' ?></h3>
            <a href="properties.php">Back to properties</a>
        </div>
        <?php if ($owner): ?>
            <div class="alert alert-info">Submitted by <b><?= e(rs_plain($owner['user_name'])) ?></b>, <a href="tel:+91<?= e($owner['usre_number']) ?>"><?= e($owner['usre_number']) ?></a> <?= e(rs_plain($owner['user_gmail'])) ?></div>
        <?php endif; ?>
        <form id="propertyForm">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="card"><div class="card-body row g-3">
                <div class="col-12"><label class="form-label" for="title">Title *</label><input class="form-control" id="title" name="title" maxlength="200" value="<?= $row ? e(rs_plain($row['title'])) : '' ?>" required></div>
                <div class="col-md-6"><label class="form-label" for="place">List under *</label><select class="form-select" id="place" name="place" required>
                    <option value="">Choose</option>
                    <?php foreach (rs_listing_places($categories) as $placeId => $label): ?><option value="<?= $placeId ?>" <?= $row && $row['p_id'] == $placeId ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-6"><label class="form-label" for="new_city">New city (only if it is not in the list)</label><input class="form-control" id="new_city" name="new_city" maxlength="100"></div>
                <div class="col-md-4"><label class="form-label" for="price">Price</label><input class="form-control" id="price" name="price" maxlength="100" value="<?= $fact('price') ?>" placeholder="1600000 or ₹79 Lac*"></div>
                <div class="col-md-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status">
                    <?php foreach (['' => 'Available', 'Booked' => 'Booked', 'Sold' => 'Sold', 'Rented' => 'Rented'] as $value => $label): ?><option value="<?= $value ?>" <?= $fact('status') === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-4"><label class="form-label" for="type">Property type</label><input class="form-control" id="type" name="type" maxlength="100" list="types" value="<?= $fact('type') ?>"><datalist id="types"><?php foreach (rs_property_types() as $type): ?><option value="<?= e($type) ?>"><?php endforeach; ?></datalist></div>
                <div class="col-12"><label class="form-label" for="location">Location</label><input class="form-control" id="location" name="location" value="<?= $fact('location') ?>"></div>
                <?php foreach (['size' => 'Built-up area / plot size', 'land' => 'Land area', 'rooms' => 'Rooms', 'bedrooms' => 'Bedrooms', 'bathrooms' => 'Bathrooms', 'parking' => 'Parking / garages', 'furnishing' => 'Furnishing', 'year' => 'Year built', 'rera' => 'RERA number'] as $field => $label): ?>
                    <div class="col-md-4 col-6"><label class="form-label" for="<?= $field ?>"><?= $label ?></label><input class="form-control" id="<?= $field ?>" name="<?= $field ?>" value="<?= $fact($field) ?>" <?= in_array($field, ['size', 'land']) ? 'placeholder="950 Sq. Ft."' : '' ?>></div>
                <?php endforeach; ?>
                <div class="col-12"><label class="form-label" for="shortDesc">Description</label>
                    <p class="text-muted">The fields above update the details table here when you save. Empty a field to remove its row.</p>
                    <textarea class="form-control" id="shortDesc" name="shortDesc" rows="10"><?= $row ? e(rs_html($row['short_desc'])) : '' ?></textarea></div>
            </div></div>
            <div class="card"><div class="card-body">
                <h4>Photos</h4>
                <?php if ($row): ?>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    <div class="ph"><img src="<?= e(rs_upload($row['img'])) ?>" alt="Main photo"><b>Main photo</b></div>
                    <?php foreach ($photos as $photo): ?>
                        <div class="ph"><img src="<?= e(rs_upload($photo['img'])) ?>" alt="<?= e(rs_plain($photo['img_title'])) ?>">
                            <button type="button" class="btn btn-sm btn-link p-1 photo" data-id="<?= (int)$photo['id'] ?>" data-action="photo_main">Make main</button>
                            <button type="button" class="btn btn-sm btn-link p-1 text-danger photo" data-id="<?= (int)$photo['id'] ?>" data-action="photo_delete">Delete</button></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <label class="form-label" for="photos">Add photos<?= $row ? '' : ' *' ?> (several at once, up to 10, JPG, PNG or WEBP, 5 MB each)</label>
                <input class="form-control" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple <?= $row ? '' : 'required' ?>>
            </div></div>
            <div class="card"><div class="card-body row g-3">
                <div class="col-12">
                    <?php foreach (['live' => ['m_stets', 'Show on website'], 'featured' => ['f_stets', 'Trending (home page slider)'], 'menu' => ['h_stets', 'Show in the header menu']] as $name => [$column, $label]): ?>
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="<?= $name ?>" name="<?= $name ?>" <?= $on($column) ?>><label class="form-check-label" for="<?= $name ?>"><?= $label ?></label></div>
                    <?php endforeach; ?>
                </div>
                <?php foreach (['meta_title' => 'Google title', 'meta_keyword' => 'Google keywords', 'meta_content' => 'Google description'] as $field => $label): ?>
                    <div class="<?= $field === 'meta_content' ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="<?= $field ?>"><?= $label ?></label><input class="form-control" id="<?= $field ?>" name="<?= $field ?>" value="<?= $row ? e(rs_plain($row[$field])) : '' ?>"></div>
                <?php endforeach; ?>
            </div></div>
            <button class="btn btn-primary btn-lg" type="submit">Save property</button>
        </form>
    </div>
</div>
<?php include "../layout/footer.php"; ?>
<script src="../assets/js/property.js"></script>
<script>
    const form = document.getElementById('propertyForm');
    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (window.CKEDITOR && CKEDITOR.instances.shortDesc) CKEDITOR.instances.shortDesc.updateElement();
        const button = form.querySelector('[type=submit]');
        button.disabled = true;
        const result = await sendProperty(new FormData(form));
        button.disabled = false;
        await Swal.fire({ icon: result.status, text: result.message });
        if (result.status === 'success') location.href = 'properties.php';
    });
    document.querySelectorAll('.photo').forEach(function (button) {
        button.addEventListener('click', async function () {
            if (button.dataset.action === 'photo_delete' && !await confirmDelete('this photo')) return;
            const data = new FormData();
            data.append('action', button.dataset.action);
            data.append('photo', button.dataset.id);
            const result = await sendProperty(data);
            if (result.status !== 'success') return Swal.fire({ icon: 'error', text: result.message });
            if (button.dataset.action === 'photo_delete') return button.closest('.ph').remove();
            // swap the two pictures here, so unsaved changes in the form stay
            const main = document.querySelector('.ph img'), other = button.closest('.ph').querySelector('img');
            [main.src, other.src] = [other.src, main.src];
        });
    });
</script>
