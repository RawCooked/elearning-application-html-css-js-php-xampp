<?php
require_once __DIR__ . '/_helpers.php';
$pageTitle = 'Formations';
$currentRoute = 'listing';
require __DIR__ . '/../layouts/front_header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">Catalog</span>
        <h1>All Formations</h1>
        <p>Search, filter and find the next course you'll love.</p>
    </div>
</section>

<div class="container">
    <form class="filter-bar" method="get" action="<?= BASE_URL ?>/index.php">
        <input type="hidden" name="route" value="listing">
        <div class="row g-3 align-items-end">
            <div class="col-lg-4">
                <label>Search</label>
                <div class="position-relative">
                    <i class="fa fa-search position-absolute" style="left:14px;top:50%;transform:translateY(-50%);color:var(--muted);"></i>
                    <input type="text" name="q" class="form-control" placeholder="Search by title…" value="<?= htmlspecialchars($filters['q']) ?>" style="padding-left:38px;">
                </div>
            </div>
            <div class="col-lg-3">
                <label>Difficulty</label>
                <select name="difficulty" class="form-select">
                    <option value="">All levels</option>
                    <option value="1" <?= $filters['difficulty'] == '1' ? 'selected' : '' ?>>Beginner</option>
                    <option value="2" <?= $filters['difficulty'] == '2' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="3" <?= $filters['difficulty'] == '3' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>
            <div class="col-lg-3">
                <label>Sort By</label>
                <select name="sort" class="form-select">
                    <option value=""           <?= $filters['sort'] === ''           ? 'selected' : '' ?>>Newest</option>
                    <option value="price_asc"  <?= $filters['sort'] === 'price_asc'  ? 'selected' : '' ?>>Price · Low to High</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price · High to Low</option>
                    <option value="popularity" <?= $filters['sort'] === 'popularity' ? 'selected' : '' ?>>Popularity</option>
                </select>
            </div>
            <div class="col-lg-2">
                <button class="btn-brand w-100 justify-content-center" type="submit"><i class="fa fa-filter"></i> Filter</button>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted-2"><strong style="color:var(--text);"><?= count($formations) ?></strong> formation<?= count($formations) === 1 ? '' : 's' ?> found</span>
    </div>

    <div class="row g-4">
        <?php foreach ($formations as $f): ?>
            <div class="col-lg-4 col-md-6">
                <?php $imgSeed = (int) $f['id']; require __DIR__ . '/_card.php'; ?>
            </div>
        <?php endforeach; ?>
        <?php if (empty($formations)): ?>
            <div class="col-12 text-center py-5">
                <i class="fa fa-magnifying-glass" style="font-size:42px;color:#cbd5e1;"></i>
                <h4 class="mt-3">No formations matched your filters</h4>
                <p class="text-muted-2">Try a broader search or different sort.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/_detail_modal.php'; ?>
<?php require __DIR__ . '/../layouts/front_footer.php'; ?>
