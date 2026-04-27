<?php
// Detail modal markup + JS used on home/listing pages.
$base = BASE_URL;
?>
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header brand-header">
                <h5 class="modal-title" id="dm_title">Formation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img id="dm_image" src="" alt="" style="width:100%;height:240px;object-fit:cover;display:block;">
                <div class="p-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge-soft-primary" id="dm_difficulty"></span>
                        <span class="badge-soft-primary" id="dm_tutor"></span>
                        <span class="badge-soft-primary" id="dm_duration"></span>
                        <span class="badge-soft-primary" id="dm_cert"></span>
                    </div>
                    <p id="dm_description" style="color:var(--muted);line-height:1.7;"></p>
                    <div class="d-flex align-items-center gap-3 my-3">
                        <div id="dm_stars" style="color:#f59e0b;font-size:18px;"></div>
                        <span class="text-muted-2" id="dm_likes"></span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted-2 d-block">Price</small>
                            <h3 style="margin:0;color:var(--primary-dark);font-weight:800;" id="dm_price"></h3>
                        </div>
                        <a id="dm_enroll" href="#" class="btn-brand"><i class="fa fa-play"></i> Enroll & Watch</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const PLACEHOLDERS = [
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900',
    'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=900',
    'https://images.unsplash.com/photo-1518770660439-4636190af475?w=900',
    'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=900',
    'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=900',
    'https://images.unsplash.com/photo-1551434678-e076c223a692?w=900'
];
const DIFF_LABELS = { 1: 'Beginner', 2: 'Intermediate', 3: 'Advanced' };

function fmtDur(s) {
    s = parseInt(s, 10) || 0;
    if (s <= 0) return '—';
    const m = Math.floor(s / 60), r = s % 60;
    return m + 'm ' + (r < 10 ? '0' : '') + r + 's';
}

function openDetail(f) {
    document.getElementById('dm_title').textContent       = f.title;
    document.getElementById('dm_image').src               = PLACEHOLDERS[(parseInt(f.id,10) || 0) % PLACEHOLDERS.length];
    document.getElementById('dm_description').textContent = f.description;
    document.getElementById('dm_difficulty').innerHTML    = '<i class="fa fa-signal me-1"></i>' + (DIFF_LABELS[f.difficulty] || '—');
    document.getElementById('dm_tutor').innerHTML         = '<i class="fa fa-user me-1"></i>' + (f.tutor || 'Tutor');
    document.getElementById('dm_duration').innerHTML      = '<i class="fa fa-clock me-1"></i>' + fmtDur(f.duration);
    document.getElementById('dm_cert').innerHTML          = '<i class="fa fa-certificate me-1"></i>' + (f.certification || 'Certificate');
    document.getElementById('dm_likes').textContent       = (parseInt(f.likes,10) || 0) + ' likes';
    document.getElementById('dm_price').textContent       = '$' + parseFloat(f.price || 0).toFixed(2);
    document.getElementById('dm_enroll').href             = '<?= $base ?>/index.php?route=enroll&id=' + f.id;

    const likes = parseInt(f.likes, 10) || 0;
    const stars = Math.min(5, Math.max(1, Math.floor(likes / 5) + 1));
    let html = '';
    for (let i = 0; i < 5; i++) html += i < stars ? '<i class="fa fa-star"></i>' : '<i class="fa-regular fa-star" style="color:#cbd5e1;"></i>';
    document.getElementById('dm_stars').innerHTML = html;
}
</script>
