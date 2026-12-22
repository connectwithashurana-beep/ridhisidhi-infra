<?php
require_once "backend/helpers.php";
if (!rs_member($db)) {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['flash'] = ['text' => 'Please log in or create a free account to add your property.', 'ok' => false];
    $_SESSION['after_login'] = 'add-property'; // back here after login or sign up
    header('Location: ' . $BASE_URL . 'login');
    exit;
}
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";
rs_banner('Add Property');
$member = rs_member($db);
?>
<section class="rs-section rs-soft">
    <div class="container">
        <form class="rs-add" id="rsAdd" action="<?= e($BASE_URL) ?>backend/forms/property.php" method="post" enctype="multipart/form-data">
            <p>Fields marked * are required. Our team checks every property before it appears on the website.</p>

            <fieldset>
                <legend>Upload Photos</legend>
                <label class="rs-drop-photos"><i class="fa-regular fa-images"></i><b>Choose photos *</b> or drop them here. Up to 10 photos, JPG, PNG or WEBP, 5 MB each. The first one is the main photo.
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required></label>
                <div class="rs-previews" aria-live="polite"></div>
            </fieldset>

            <fieldset>
                <legend>Information</legend>
                <div class="rs-form">
                    <label class="rs-wide">Title *<input name="title" maxlength="150" placeholder="2 BHK flat near Kunadi" required></label>
                    <label class="rs-wide">Description *<textarea name="description" rows="5" maxlength="5000" required></textarea></label>
                    <label class="rs-wide">Full Address *<input name="address" maxlength="200" required></label>
                    <label>Locality<input name="locality" maxlength="100"></label>
                    <label>City *<input name="city" maxlength="100" required></label>
                    <label>State<input name="state" maxlength="60"></label>
                    <label>Pincode<input name="pincode" inputmode="numeric" pattern="[0-9]{6}" title="6 digit pincode"></label>
                </div>
            </fieldset>

            <fieldset>
                <legend>Price</legend>
                <div class="rs-form">
                    <label>Price (₹, digits only) *<input name="price" inputmode="numeric" pattern="[1-9][0-9]{0,11}" title="Digits only, for example 1600000" required></label>
                    <label>Price is *<select name="price_unit" required>
                        <option value="total">Total price</option>
                        <option value="month">Per month</option>
                        <option value="sqft">Per Sq. Ft.</option>
                    </select></label>
                </div>
            </fieldset>

            <fieldset>
                <legend>Additional Information</legend>
                <div class="rs-form">
                    <label>Property Type *<select name="type" required>
                        <option value="">Choose</option>
                        <?php foreach (rs_property_types() as $option): ?><option><?= e($option) ?></option><?php endforeach; ?>
                    </select></label>
                    <label>Property Status *<select name="place" required>
                        <option value="">Choose</option>
                        <?php foreach (rs_listing_places($categories) as $id => $label): ?><option value="<?= $id ?>"><?= e($label) ?></option><?php endforeach; ?>
                    </select></label>
                    <?php foreach (rs_property_fields() as $name => [$label, $inputType]): ?>
                        <label><?= e($label) ?><input type="<?= $inputType ?>" name="<?= $name ?>" <?= $inputType === 'number' ? 'min="0" max="999999999"' : 'maxlength="60"' ?>></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Amenities</legend>
                <div class="row g-4">
                    <?php foreach (rs_amenities() as $group => $options): ?>
                        <div class="col-lg-3 col-6" role="group" aria-label="<?= e($group) ?>">
                            <b><?= e($group) ?></b>
                            <?php foreach ($options as $option): ?>
                                <label class="rs-check"><input type="checkbox" name="amenities[]" value="<?= e($option) ?>"> <?= e($option) ?></label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Video and Virtual Tour</legend>
                <div class="rs-form">
                    <label>Video Link<input type="url" name="video" maxlength="300" placeholder="https://youtube.com/..."></label>
                    <label>360° Virtual Tour Link<input type="url" name="tour" maxlength="300" placeholder="https://"></label>
                </div>
            </fieldset>

            <fieldset>
                <legend>Floor Plan</legend>
                <div class="rs-form">
                    <label>Floor Name<input name="floor_name" maxlength="60" placeholder="Ground floor"></label>
                    <label>Floor Plan Image<input type="file" name="floor_image" accept="image/jpeg,image/png,image/webp"></label>
                    <label class="rs-wide">Floor Description<textarea name="floor_description" rows="3" maxlength="1000"></textarea></label>
                </div>
            </fieldset>

            <fieldset>
                <legend>Your Contact Details</legend>
                <p>Only our team sees these. They are not shown on the website.</p>
                <div class="rs-form">
                    <label>Your Name *<input name="name" value="<?= e(rs_plain($member['name'])) ?>" maxlength="100" autocomplete="name" required></label>
                    <label>Mobile Number *<input type="tel" name="mobile" value="<?= e($member['mobile']) ?>" pattern="(\+?91[\s\-]?|0)?[0-9]{10}" title="10 digit mobile number" autocomplete="tel" required></label>
                    <label>Email Address<input type="email" name="email" value="<?= e(rs_plain($member['email'])) ?>" maxlength="200" autocomplete="email"></label>
                </div>
            </fieldset>

            <label hidden>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label>
            <button class="rs-btn" type="submit">Add Property</button>
        </form>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
