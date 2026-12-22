<?php
require "../layout/admin_page.php";

$categories = rs_children($db);
$places = rs_listing_places($categories);
$properties = [];
foreach ($categories as $rows) {
    foreach ($rows as $row) {
        if (!rs_is_group($row, $categories)) $properties[] = $row;
    }
}
usort($properties, function ($a, $b) { return $b['userid'] <=> $a['userid']; });

$live = count(array_filter($properties, function ($row) { return $row['m_stets'] == 1; }));
$closed = count(array_filter($properties, function ($row) { return in_array(rs_fact($row, 'Status'), ['Sold', 'Rented'], true); }));
$counts = [
    'All properties' => count($properties),
    'Live on website' => $live,
    'Hidden or waiting' => count($properties) - $live,
    'Sold or rented' => $closed,
    'New enquiries' => count($db->selectData('user_enquery', ['stets' => 0])),
];
?>
<style>#propertyTable th, #propertyTable td { padding: 8px 10px !important; }</style>
<div class="container">
    <div class="page-inner">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold m-0">Properties</h3>
            <a class="btn btn-primary" href="property-form.php"><i class="fas fa-plus"></i> Add property</a>
        </div>
        <div class="row">
            <?php foreach ($counts as $label => $count): ?>
                <div class="col-6 col-lg"><div class="card card-body"><b class="fs-3"><?= $count ?></b><?= $label ?></div></div>
            <?php endforeach; ?>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <select class="form-select w-auto" id="bulkAction" aria-label="Action for selected properties">
                        <option value="">With selected...</option>
                        <option value="live">Show on website</option>
                        <option value="hide">Hide from website</option>
                        <option value="feature">Add to Trending</option>
                        <option value="unfeature">Remove from Trending</option>
                        <option value="available">Mark as available</option>
                        <option value="booked">Mark as booked</option>
                        <option value="sold">Mark as sold</option>
                        <option value="rented">Mark as rented</option>
                        <option value="delete">Delete</option>
                    </select>
                    <button class="btn btn-secondary" id="bulkApply" type="button">Apply</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped" id="propertyTable">
                        <thead><tr>
                            <th><input type="checkbox" id="selectAll" aria-label="Select all on this page"></th>
                            <th>Photo</th><th>Property</th><th>Price</th><th>Status</th><th>Live</th><th>Trending</th><th>In menu</th><th>Actions</th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($properties as $row): $id = (int)$row['userid']; $title = e(rs_plain($row['title'])); $status = rs_fact($row, 'Status'); ?>
                            <tr>
                                <td><input type="checkbox" class="pick" value="<?= $id ?>" aria-label="Select <?= $title ?>"></td>
                                <td><img src="<?= e(rs_upload($row['img'])) ?>" alt="" width="80" height="56" style="object-fit:cover;border-radius:6px" loading="lazy"></td>
                                <td><a href="property-form.php?id=<?= $id ?>"><b><?= $title ?></b></a><br><small><?= e($places[(int)$row['p_id']] ?? 'Not listed under a menu') ?></small>
                                    <?php $missing = array_filter(['price' => 'price', 'location' => 'location', 'type' => 'type', 'size' => 'size'], function ($field) use ($row) { return rs_fact($row, rs_admin_facts()[$field]) === ''; });
                                    if ($missing): ?><br><a class="badge bg-warning text-dark" href="property-form.php?id=<?= $id ?>">Add <?= implode(', ', $missing) ?></a><?php endif; ?></td>
                                <td><?= e(rs_fact($row, rs_admin_facts()['price']) ?: 'Contact for Price') ?></td>
                                <td><select class="form-select form-select-sm w-auto act" data-id="<?= $id ?>" aria-label="Status of <?= $title ?>">
                                    <?php foreach (['available' => 'Available', 'booked' => 'Booked', 'sold' => 'Sold', 'rented' => 'Rented'] as $value => $label): ?>
                                        <option value="<?= $value ?>" <?= $label === $status ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select></td>
                                <?php foreach (['m_stets' => ['live', 'hide'], 'f_stets' => ['feature', 'unfeature'], 'h_stets' => ['menu', 'unmenu']] as $column => [$on, $off]): ?>
                                    <td><div class="form-check form-switch"><input type="checkbox" role="switch" class="form-check-input act" data-id="<?= $id ?>" data-on="<?= $on ?>" data-off="<?= $off ?>" <?= $row[$column] == 1 ? 'checked' : '' ?> aria-label="<?= $on ?>: <?= $title ?>"></div></td>
                                <?php endforeach; ?>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-warning" href="property-form.php?id=<?= $id ?>" aria-label="Edit <?= $title ?>"><i class="fas fa-edit"></i></a>
                                    <?php if ($row['m_stets'] == 1): ?><a class="btn btn-sm btn-info" href="<?= e($BASE_URL . rawurlencode($row['main_url'])) ?>" target="_blank" rel="noopener" aria-label="View <?= $title ?> on the website"><i class="fas fa-eye"></i></a><?php endif; ?>
                                    <button class="btn btn-sm btn-danger del" type="button" data-id="<?= $id ?>" aria-label="Delete <?= $title ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "../layout/footer.php"; ?>
<script src="../assets/js/property.js"></script>
<script>
    const table = $('#propertyTable').DataTable({ order: [], columnDefs: [{ orderable: false, targets: [0, 1, 4, 5, 6, 7, 8] }] });

    async function applyAction(action, ids) {
        if (action === 'delete' && !await confirmDelete(ids.length + (ids.length === 1 ? ' property' : ' properties') + ' and all photos')) return;
        const data = new FormData();
        data.append('action', action);
        ids.forEach(id => data.append('ids[]', id));
        const result = await sendProperty(data);
        // reload either way: a failed switch must not keep showing the new value
        await Swal.fire({ icon: result.status, text: result.message, timer: result.status === 'success' ? 1000 : undefined });
        location.reload();
    }

    $('#propertyTable').on('change', '.act', function () {
        applyAction(this.type === 'checkbox' ? (this.checked ? this.dataset.on : this.dataset.off) : this.value, [this.dataset.id]);
    }).on('click', '.del', function () {
        applyAction('delete', [this.dataset.id]);
    });
    $('#selectAll').on('change', function () {
        $('#propertyTable .pick').prop('checked', this.checked);
    });
    // Ticks on one page of the table must not be applied unseen from another page
    table.on('page.dt search.dt length.dt', function () {
        table.$('.pick').prop('checked', false);
        $('#selectAll').prop('checked', false);
    });
    $('#bulkApply').on('click', function () {
        const ids = $('#propertyTable .pick:checked').map((i, box) => box.value).get();
        const action = $('#bulkAction').val();
        if (!ids.length || !action) return Swal.fire({ icon: 'info', text: 'Select at least one property and an action.' });
        applyAction(action, ids);
    });
</script>
