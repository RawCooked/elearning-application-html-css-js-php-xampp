<?php
require_once __DIR__ . '/../front/_helpers.php';
$pageTitle = 'Formations';
$currentRoute = 'formations';
require __DIR__ . '/../layouts/admin_header.php';
?>

<style>
    .v-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 22px; }
    .v-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        animation: pop .35s ease-out both;
        display: flex; flex-direction: column;
    }
    .v-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-hover); border-color: var(--primary-light); }
    .v-card .thumb {
        height: 150px; background: linear-gradient(135deg,#dbeafe,#eff6ff);
        display: flex; align-items: center; justify-content: center;
        color: var(--primary); font-size: 42px;
        position: relative; overflow: hidden;
    }
    .v-card .thumb video { width: 100%; height: 100%; object-fit: cover; }
    .v-card .thumb .pill {
        position: absolute; top: 10px; left: 10px;
        font-size: 11px; padding: 3px 9px; border-radius: 999px;
        color:#fff; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
    }
    .v-card .body { padding: 16px 18px 18px; flex-grow: 1; display: flex; flex-direction: column; }
    .v-card h5 { font-size: 16px; margin: 0 0 4px; color: var(--text); }
    .v-card .meta { color: var(--muted); font-size: 12.5px; display: flex; gap: 12px; flex-wrap: wrap; }
    .v-card .actions { margin-top: auto; padding-top: 14px; display: flex; gap: 8px; }
    .v-card .actions .btn-mini { font-size: 12px; padding: 6px 12px; border-radius: 8px; border: none; cursor: pointer; transition: var(--transition); display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
    .btn-mini-edit   { background: var(--primary-50); color: var(--primary-dark); }
    .btn-mini-edit:hover { background: var(--primary); color: #fff; }
    .btn-mini-del    { background: #fef2f2; color: #b91c1c; }
    .btn-mini-del:hover { background: #ef4444; color: #fff; }

    /* Chapter UI */
    .chapter-list { display: flex; flex-direction: column; gap: 10px; }
    .chapter-row {
        background: var(--primary-50);
        border: 1px solid #c7dafe;
        border-radius: 12px;
        padding: 12px 14px;
        display: grid;
        grid-template-columns: 28px 1fr 110px 110px 36px;
        gap: 10px;
        align-items: center;
        animation: pop .25s ease-out;
    }
    .chapter-row .num { font-weight: 700; color: var(--primary-dark); text-align: center; }
    .chapter-row .form-control { background: #fff; }
    .chapter-row .remove-btn {
        background: #fee2e2; color: #b91c1c; border: none;
        width: 36px; height: 36px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: var(--transition);
    }
    .chapter-row .remove-btn:hover { background: #ef4444; color: #fff; }
    .add-chapter-btn {
        margin-top: 12px;
        background: transparent; border: 2px dashed var(--primary-light);
        color: var(--primary-dark); padding: 10px 14px; border-radius: 12px;
        font-weight: 600; cursor: pointer;
        width: 100%; transition: var(--transition);
    }
    .add-chapter-btn:hover { background: var(--primary-50); border-color: var(--primary); }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 style="font-weight:800;margin:0;">Formations</h1>
        <p class="text-muted-2 mb-0">Create, edit and publish learning content.</p>
    </div>
    <button class="btn-brand" data-bs-toggle="modal" data-bs-target="#formationModal" onclick="openCreateModal()">
        <i class="fa fa-plus"></i> New Formation
    </button>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 style="margin:0;">Cloud of Videos</h3>
            <p class="subtitle">Click a card to edit its details and chapters.</p>
        </div>
        <span class="badge-soft-primary"><?= count($formations) ?> total</span>
    </div>
    <div class="v-grid">
        <?php foreach ($formations as $f): ?>
            <div class="v-card">
                <div class="thumb">
                    <span class="pill diff-<?= (int) $f['difficulty'] ?>"><?= diff_label((int) $f['difficulty']) ?></span>
                    <?php if (!empty($f['video_path'])): ?>
                        <video src="<?= UPLOAD_URL . rawurlencode($f['video_path']) ?>" muted preload="metadata"></video>
                    <?php else: ?>
                        <i class="fa fa-film"></i>
                    <?php endif; ?>
                </div>
                <div class="body">
                    <h5><?= htmlspecialchars($f['title']) ?></h5>
                    <div class="meta">
                        <span><i class="fa fa-user"></i> <?= htmlspecialchars($f['tutor'] ?: '—') ?></span>
                        <span><i class="fa fa-clock"></i> <?= fmt_duration((int) $f['duration']) ?></span>
                    </div>
                    <div class="meta mt-1">
                        <span><i class="fa fa-heart" style="color:#ef4444;"></i> <?= (int) $f['likes'] ?></span>
                        <span><i class="fa fa-eye"></i> <?= (int) $f['total_views'] ?></span>
                        <span style="color:var(--primary-dark);font-weight:700;">$<?= number_format((float) $f['price'], 2) ?></span>
                    </div>
                    <div class="actions">
                        <button class="btn-mini btn-mini-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#formationModal"
                                onclick='openEditModal(<?= json_encode($f, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                            <i class="fa fa-pen"></i> Edit
                        </button>
                        <button class="btn-mini btn-mini-del"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                onclick="prepareDelete(<?= (int) $f['id'] ?>, '<?= htmlspecialchars(addslashes($f['title']), ENT_QUOTES) ?>')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($formations)): ?>
            <div class="text-muted-2" style="grid-column:1/-1;text-align:center;padding:40px;">
                <i class="fa fa-folder-open" style="font-size:36px;color:#cbd5e1;"></i>
                <p class="mt-3">No formations yet — click "New Formation" to begin.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create / Edit modal -->
<div class="modal fade" id="formationModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="post" action="<?= BASE_URL ?>/index.php?route=admin/formation/save" enctype="multipart/form-data">
                <div class="modal-header brand-header">
                    <h5 class="modal-title" id="modalTitle"><i class="fa fa-plus me-2"></i>New Formation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="f_id" value="">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Title</label>
                            <input type="text" name="title" id="f_title" class="form-control" required maxlength="200">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Price (USD)</label>
                            <input type="number" step="0.01" min="0" name="price" id="f_price" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="f_description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Difficulty</label>
                            <select name="difficulty" id="f_difficulty" class="form-select" required>
                                <option value="1">1 — Beginner</option>
                                <option value="2">2 — Intermediate</option>
                                <option value="3">3 — Advanced</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tutor</label>
                            <input type="text" name="tutor" id="f_tutor" class="form-control" maxlength="150">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Duration (seconds)</label>
                            <input type="number" min="0" name="duration" id="f_duration" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Certification</label>
                            <input type="text" name="certification" id="f_certification" class="form-control" maxlength="200">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Video (MP4)</label>
                            <input type="file" name="video" class="form-control" accept="video/mp4">
                            <small class="text-muted-2" id="f_currentVideo"></small>
                        </div>
                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0"><i class="fa fa-list-ol me-1"></i> Chapters</label>
                                <small class="text-muted-2">Times are in seconds (e.g. 90 = 1m 30s)</small>
                            </div>
                            <div class="chapter-list" id="chapterList"></div>
                            <button type="button" class="add-chapter-btn" onclick="addChapter()">
                                <i class="fa fa-plus"></i> Add Chapter
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-brand"><i class="fa fa-floppy-disk"></i> Save Formation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#fef2f2;color:#b91c1c;border-radius:var(--radius-lg) var(--radius-lg) 0 0;border:none;">
                <h5 class="modal-title"><i class="fa fa-triangle-exclamation me-2"></i>Delete Formation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="d_title"></strong>?
                This will also remove every participation linked to it.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
                <a id="d_link" href="#" class="btn-brand" style="background:linear-gradient(135deg,#ef4444,#b91c1c);box-shadow:0 8px 18px rgba(239,68,68,.32);">
                    <i class="fa fa-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function chapterRowHTML(num, title, start, end) {
    return `
        <div class="chapter-row">
            <div class="num">${num}</div>
            <input type="text"   name="chapter_title[]" class="form-control" placeholder="Chapter title" value="${title || ''}" required>
            <input type="number" name="chapter_start[]" class="form-control" placeholder="Start (s)"     value="${start ?? ''}" min="0">
            <input type="number" name="chapter_end[]"   class="form-control" placeholder="End (s)"       value="${end   ?? ''}" min="0">
            <button type="button" class="remove-btn" onclick="this.closest('.chapter-row').remove(); renumberChapters();"><i class="fa fa-xmark"></i></button>
        </div>`;
}
function renumberChapters() {
    document.querySelectorAll('#chapterList .chapter-row .num').forEach((el, i) => el.textContent = i + 1);
}
function addChapter(title, start, end) {
    const list = document.getElementById('chapterList');
    list.insertAdjacentHTML('beforeend', chapterRowHTML(list.children.length + 1, title, start, end));
}
function clearChapters() { document.getElementById('chapterList').innerHTML = ''; }

function openCreateModal() {
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus me-2"></i>New Formation';
    document.getElementById('f_id').value = '';
    document.getElementById('f_title').value = '';
    document.getElementById('f_description').value = '';
    document.getElementById('f_price').value = '';
    document.getElementById('f_difficulty').value = '1';
    document.getElementById('f_tutor').value = '';
    document.getElementById('f_duration').value = '';
    document.getElementById('f_certification').value = '';
    document.getElementById('f_currentVideo').textContent = '';
    clearChapters();
    addChapter('Introduction', 0, 60);
}

function openEditModal(f) {
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pen me-2"></i>Edit · ' + f.title;
    document.getElementById('f_id').value = f.id;
    document.getElementById('f_title').value = f.title;
    document.getElementById('f_description').value = f.description;
    document.getElementById('f_price').value = f.price;
    document.getElementById('f_difficulty').value = f.difficulty;
    document.getElementById('f_tutor').value = f.tutor || '';
    document.getElementById('f_duration').value = f.duration;
    document.getElementById('f_certification').value = f.certification || '';
    document.getElementById('f_currentVideo').textContent = f.video_path
        ? ('Current: ' + f.video_path + ' (leave empty to keep)')
        : 'No video uploaded yet.';
    clearChapters();
    let chapters = [];
    try { chapters = JSON.parse(f.chapters || '[]'); } catch (e) { chapters = []; }
    if (!chapters.length) addChapter('', 0, 0);
    else chapters.forEach(c => addChapter(c.title, c.time ?? 0, c.end ?? 0));
}

function prepareDelete(id, title) {
    document.getElementById('d_title').textContent = title;
    document.getElementById('d_link').href = '<?= BASE_URL ?>/index.php?route=admin/formation/delete&id=' + id;
}
</script>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>
