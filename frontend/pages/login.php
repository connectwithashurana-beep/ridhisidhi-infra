<?php
require_once "backend/helpers.php";
if (rs_member($db)) {
    header('Location: ' . $BASE_URL . 'account');
    exit;
}
$flash = $_SESSION['flash'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['flash'], $_SESSION['old']);
$register = $url === 'register';
include "frontend/layout/header.php";
include "frontend/layout/navbar.php";
?>
<section class="rs-section rs-soft">
    <div class="container">
        <div class="rs-login">
            <div class="rs-login-side" style="background-image:linear-gradient(rgba(20,22,28,.35),rgba(20,22,28,.8)),url('<?= e($BASE_URL) ?>frontend/assets/images/real21.jfif')">
                <h2>Your property journey, in one place</h2>
                <ul>
                    <li><i class="fa-solid fa-house"></i> List and track your properties</li>
                    <li><i class="fa-solid fa-heart"></i> Save the homes you like</li>
                    <li><i class="fa-solid fa-message"></i> Follow your enquiries</li>
                </ul>
            </div>
            <div class="rs-login-form">
                <h1><?= $register ? 'Create your account' : 'Welcome back' ?></h1>
                <nav class="rs-tabs" aria-label="Account">
                    <a href="<?= e($BASE_URL) ?>login" <?= $register ? '' : 'aria-current="page"' ?>>Login</a>
                    <a href="<?= e($BASE_URL) ?>register" <?= $register ? 'aria-current="page"' : '' ?>>Register</a>
                </nav>
                <?php rs_flash($flash); ?>
                <form class="rs-form" action="<?= e($BASE_URL) ?>backend/forms/account.php" method="post">
                    <input type="hidden" name="action" value="<?= $register ? 'register' : 'login' ?>">
                    <?php if ($register): ?>
                        <label class="rs-wide">Full Name<input name="name" maxlength="100" autocomplete="name" value="<?= e($old['name'] ?? '') ?>" required></label>
                        <label class="rs-wide">Mobile Number<input type="tel" name="mobile" pattern="(\+?91[\s\-]?|0)?[0-9]{10}" title="10 digit mobile number" autocomplete="tel" value="<?= e($old['mobile'] ?? '') ?>" required></label>
                    <?php endif; ?>
                    <label class="rs-wide">Email Address<input type="email" name="email" maxlength="180" autocomplete="email" value="<?= e($old['email'] ?? '') ?>" required></label>
                    <label class="<?= $register ? '' : 'rs-wide' ?>">Password<input type="password" name="password" maxlength="72" <?= $register ? 'minlength="8" autocomplete="new-password"' : 'autocomplete="current-password"' ?> required></label>
                    <?php if ($register): ?>
                        <label>Password Again<input type="password" name="repeat" minlength="8" maxlength="72" autocomplete="new-password" required></label>
                        <label hidden>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label>
                    <?php endif; ?>
                    <button class="rs-btn rs-wide" type="submit"><?= $register ? 'Create Account' : 'Login' ?></button>
                </form>
                <?php if (!$register): ?><p class="mt-3 mb-0">Forgot your password? <a class="rs-link" href="https://wa.me/91<?= e($phone) ?>?text=<?= rawurlencode('Hello, I forgot my website password.') ?>" target="_blank" rel="noopener">Ask us to reset it</a></p><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include "frontend/layout/footer.php"; ?>
