<?php
/**
 * Renders a clickable formation card. Variables required:
 *   $f       (formation row)
 *   $imgSeed (int — used to pick the placeholder)
 */
$stars = min(5, max(1, (int) floor(((int) $f['likes']) / 5) + 1));
?>
<div class="formation-card"
     data-bs-toggle="modal"
     data-bs-target="#detailModal"
     onclick='openDetail(<?= json_encode($f, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
    <div class="img-wrap">
        <span class="diff-pill diff-<?= (int) $f['difficulty'] ?>"><?= diff_label((int) $f['difficulty']) ?></span>
        <span class="price-pill">$<?= number_format((float) $f['price'], 2) ?></span>
        <img src="<?= placeholder_image($imgSeed ?? (int) $f['id']) ?>" alt="">
    </div>
    <div class="body">
        <div class="meta">
            <span><i class="fa fa-user"></i> <?= htmlspecialchars($f['tutor'] ?: 'Tutor') ?></span>
            <span><i class="fa fa-clock"></i> <?= fmt_duration((int) $f['duration']) ?></span>
        </div>
        <h4><?= htmlspecialchars($f['title']) ?></h4>
        <div class="stars">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <i class="<?= $i < $stars ? 'fa fa-star' : 'fa-regular fa-star empty' ?>"></i>
            <?php endfor; ?>
            <span class="text-muted-2 ms-1"><?= (int) $f['likes'] ?> likes</span>
        </div>
        <p class="desc"><?= htmlspecialchars(mb_strimwidth($f['description'], 0, 110, '…')) ?></p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="badge-soft-primary"><i class="fa fa-info-circle me-1"></i> View Details</span>
            <span class="text-muted-2" style="font-size:12px;"><i class="fa fa-arrow-right"></i></span>
        </div>
    </div>
</div>
