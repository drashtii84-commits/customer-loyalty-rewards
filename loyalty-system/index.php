<?php require_once __DIR__.'/includes/functions.php'; page_header('Home'); ?>
<section class="hero mb-4"><h1>Welcome to Factory Rewards</h1>
<p class="lead">Scan the QR code on your product box, collect points and redeem rewards.</p>
<a class="btn btn-light btn-lg me-2" href="<?=BASE_URL?>/auth/customer_register.php">Join Now</a>
<a class="btn btn-outline-light btn-lg" href="<?=BASE_URL?>/auth/customer_login.php">Customer Login</a></section>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-4"><h4>1. Purchase</h4><p>Get your favourite factory products and start earning rewards.</p></div>
    </div>
    <div class="col-md-4">
        <div class="card p-4"><h4>2. Scan</h4><p>Log in and scan the unique QR code on the box.</p></div>
    </div>
    <div class="col-md-4">
        <div class="card p-4"><h4>3. Redeem</h4><p>Collect points and exchange them for available rewards.</p></div>
    </div>
</div>
<?php page_footer(); ?>
