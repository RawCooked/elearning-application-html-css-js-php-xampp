<?php
require_once __DIR__ . '/_helpers.php';
$pageTitle = 'Home';
$currentRoute = 'home';
require __DIR__ . '/../layouts/front_header.php';
?>

<section class="page-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">Premium Online Learning</span>
                <h1>Learn anything. <br>Master everything.</h1>
                <p class="mb-4" style="font-size:18px;max-width:520px;">Browse curated formations, track your progress and chat with our AI assistant — all in one beautifully crafted platform.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= BASE_URL ?>/index.php?route=listing" class="btn-brand" style="background:#fff;color:var(--primary-dark) !important;box-shadow:0 10px 26px rgba(0,0,0,.15);"><i class="fa fa-search"></i> Browse Formations</a>
                    <a href="#popular" class="btn-outline-brand" style="background:transparent;color:#fff !important;border-color:#fff;"><i class="fa fa-fire"></i> See Popular</i></a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div style="position:relative;">
                    <div style="background:rgba(255,255,255,.12);border-radius:20px;padding:18px;backdrop-filter:blur(8px);box-shadow:0 24px 50px rgba(0,0,0,.25);transform:rotate(-2deg);">
                        <img src="https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?w=700" style="width:100%;border-radius:14px;display:block;" alt="">
                    </div>
                    <div style="position:absolute;bottom:-22px;left:-22px;background:#fff;color:#0f172a;padding:14px 18px;border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.2);font-weight:700;">
                        <i class="fa fa-star" style="color:#f59e0b;"></i> 4.8 average rating
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container" id="popular">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div class="section-heading">
            <h2>Most Popular</h2>
            <p>Top-rated formations trending right now</p>
        </div>
        <a href="<?= BASE_URL ?>/index.php?route=listing&sort=popularity" class="btn-ghost">View All <i class="fa fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4 mb-5">
        <?php foreach ($popular as $f): ?>
            <div class="col-lg-4 col-md-6">
                <?php $imgSeed = (int) $f['id']; require __DIR__ . '/_card.php'; ?>
            </div>
        <?php endforeach; ?>
        <?php if (empty($popular)): ?>
            <div class="col-12 text-center text-muted-2 py-4">No formations yet.</div>
        <?php endif; ?>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div class="section-heading">
            <h2>Featured Formations</h2>
            <p>Hand-picked picks to get you started</p>
        </div>
        <a href="<?= BASE_URL ?>/index.php?route=listing" class="btn-ghost">Explore <i class="fa fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach ($featured as $f): ?>
            <div class="col-lg-4 col-md-6">
                <?php $imgSeed = (int) $f['id'] + 2; require __DIR__ . '/_card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/_detail_modal.php'; ?>
<?php require __DIR__ . '/../layouts/front_footer.php'; ?>
