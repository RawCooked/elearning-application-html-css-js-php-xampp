<?php
require_once __DIR__ . '/_helpers.php';
$pageTitle = $formation['title'];
$currentRoute = 'video';
require __DIR__ . '/../layouts/front_header.php';

$videoUrl = !empty($formation['video_path']) ? UPLOAD_URL . rawurlencode($formation['video_path']) : '';
$startAt  = (int) ($participation['progress_seconds'] ?? 0);
$progressPct = ((int) $formation['duration']) > 0
    ? min(100, (int) round($startAt / (int) $formation['duration'] * 100))
    : 0;
?>

<style>
    .video-shell { background: #0f172a; border-radius: 18px; overflow: hidden; box-shadow: 0 24px 50px rgba(15,23,42,.18); }
    .video-shell video { width: 100%; display: block; background: #000; }
    .side-panel { display: flex; flex-direction: column; gap: 18px; }

    .chapter-list { background: #fff; border-radius: 18px; box-shadow: var(--shadow-sm); border: 1px solid var(--border); overflow: hidden; }
    .chapter-list .panel-head { padding: 18px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
    .chapter-list .panel-head h5 { font-weight: 700; margin: 0; }
    .chapter-list ul { list-style: none; padding: 0; margin: 0; max-height: 360px; overflow-y: auto; }
    .chapter-list li { padding: 14px 20px; cursor: pointer; border-bottom: 1px solid #f1f5f9; transition: var(--transition); display: flex; align-items: center; gap: 12px; }
    .chapter-list li:last-child { border-bottom: none; }
    .chapter-list li:hover, .chapter-list li.active { background: var(--primary-50); }
    .chapter-list li .ix { width: 28px; height: 28px; border-radius: 8px; background: #f1f5f9; color: var(--muted); display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; flex-shrink: 0; transition: var(--transition); }
    .chapter-list li.active .ix { background: var(--gradient); color: #fff; }
    .chapter-list li .ttl { flex-grow: 1; font-weight: 500; color: var(--text); }
    .chapter-list li .t-time { color: var(--muted); font-size: 12px; font-weight: 600; }

    .info-panel { background: #fff; padding: 28px; border-radius: 18px; margin-top: 22px; box-shadow: var(--shadow-sm); border: 1px solid var(--border); }
    .like-btn { background: #fff; border: 2px solid var(--primary); color: var(--primary); padding: 9px 16px; border-radius: 10px; text-decoration: none; font-weight: 600; transition: var(--transition); display: inline-flex; align-items: center; gap: 6px; }
    .like-btn:hover { background: var(--primary); color: #fff; }
    .progress-info { color: var(--muted); font-size: 13px; }
    .progress-info .pill { background: var(--primary-50); color: var(--primary-dark); padding: 4px 10px; border-radius: 999px; font-weight: 600; font-size: 12px; }

    /* AI Chat panel */
    .ai-chat {
        background: #fff;
        border-radius: 18px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border);
        overflow: hidden;
        display: flex; flex-direction: column;
    }
    .ai-chat .head {
        padding: 16px 20px;
        background: var(--gradient);
        color: #fff;
        display: flex; align-items: center; gap: 12px;
    }
    .ai-chat .head .robot { width: 38px; height: 38px; border-radius: 12px; background: rgba(255,255,255,.18); display: inline-flex; align-items: center; justify-content: center; font-size: 18px; }
    .ai-chat .head h6 { margin: 0; font-weight: 700; font-size: 15px; }
    .ai-chat .head small { opacity: .85; font-size: 12px; }
    .ai-chat .body { flex-grow: 1; padding: 16px; max-height: 380px; overflow-y: auto; background: #f8fafc; }
    .ai-msg { display: flex; gap: 10px; margin-bottom: 12px; align-items: flex-end; animation: pop .25s ease-out; }
    .ai-msg.user { flex-direction: row-reverse; }
    .ai-msg .bubble {
        max-width: 78%;
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 14px;
        line-height: 1.5;
        white-space: pre-wrap;
    }
    .ai-msg.bot  .bubble { background: #fff; border: 1px solid var(--border); border-bottom-left-radius: 4px; color: var(--text); box-shadow: var(--shadow-sm); }
    .ai-msg.user .bubble { background: var(--gradient); color: #fff; border-bottom-right-radius: 4px; }
    .ai-msg .av { width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 13px; font-weight: 700; }
    .ai-msg.bot  .av { background: var(--gradient); }
    .ai-msg.user .av { background: #0f172a; }
    .typing { display: inline-flex; gap: 4px; }
    .typing span { width: 6px; height: 6px; border-radius: 50%; background: #cbd5e1; animation: blink 1.2s infinite; }
    .typing span:nth-child(2) { animation-delay: .2s; }
    .typing span:nth-child(3) { animation-delay: .4s; }
    @keyframes blink { 0%,80%,100% { opacity: .25; } 40% { opacity: 1; } }
    .ai-chat .composer { display: flex; gap: 8px; padding: 12px; border-top: 1px solid var(--border); background: #fff; }
    .ai-chat .composer input { flex-grow: 1; }
    .ai-suggest { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 14px 12px; background: #f8fafc; border-top: 1px dashed #e5e7eb; }
    .ai-suggest button {
        background: #fff; border: 1px solid var(--border);
        color: var(--primary-dark); padding: 6px 12px;
        font-size: 12px; border-radius: 999px; cursor: pointer;
        transition: var(--transition);
    }
    .ai-suggest button:hover { background: var(--primary-50); border-color: var(--primary-light); }
</style>

<div class="container" style="margin-top:30px;">
    <a href="<?= BASE_URL ?>/index.php?route=listing" class="text-muted-2 text-decoration-none"><i class="fa fa-arrow-left me-1"></i> Back to formations</a>

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <div class="video-shell">
                <?php if ($videoUrl): ?>
                    <video id="player" controls preload="metadata"
                           data-formation-id="<?= (int) $formation['id'] ?>"
                           data-start-at="<?= $startAt ?>">
                        <source src="<?= $videoUrl ?>" type="video/mp4">
                        Your browser does not support HTML5 video.
                    </video>
                <?php else: ?>
                    <div style="padding:90px;text-align:center;color:#94a3b8;background:#0f172a;">
                        <i class="fa fa-film" style="font-size:48px;"></i>
                        <p class="mt-3 mb-0">No video uploaded for this formation yet.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="info-panel">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <span class="badge-soft-primary mb-2 d-inline-block"><i class="fa fa-signal me-1"></i> <?= diff_label((int) $formation['difficulty']) ?></span>
                        <h2 style="font-weight:800;margin:0 0 6px;"><?= htmlspecialchars($formation['title']) ?></h2>
                        <p class="text-muted-2 mb-2">
                            <i class="fa fa-user"></i> <?= htmlspecialchars($formation['tutor'] ?: 'Tutor') ?>
                            &nbsp;·&nbsp;<i class="fa fa-certificate"></i> <?= htmlspecialchars($formation['certification'] ?: '—') ?>
                            &nbsp;·&nbsp;<i class="fa fa-clock"></i> <?= fmt_duration((int) $formation['duration']) ?>
                        </p>
                        <div style="color:#f59e0b;font-size:18px;"><?= render_stars((int) $formation['likes']) ?> <small class="text-muted-2 ms-1"><?= (int) $formation['likes'] ?> likes</small></div>
                    </div>
                    <a href="<?= BASE_URL ?>/index.php?route=like&id=<?= (int) $formation['id'] ?>" class="like-btn"><i class="fa fa-heart"></i> Like</a>
                </div>
                <hr>
                <p style="color:#475569;line-height:1.7;"><?= nl2br(htmlspecialchars($formation['description'])) ?></p>
                <div class="progress-info d-flex align-items-center gap-3 mt-3">
                    <div class="progress-bar-soft" style="flex-grow:1;height:10px;">
                        <div id="progressBar" style="width:<?= $progressPct ?>%"></div>
                    </div>
                    <span class="pill" id="progressInfo">Resumes at <?= fmt_duration($startAt) ?></span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="side-panel">
                <div class="chapter-list">
                    <div class="panel-head">
                        <h5><i class="fa fa-list me-1"></i> Chapters</h5>
                        <span class="badge-soft-primary"><?= count($chapters) ?></span>
                    </div>
                    <ul id="chapterList">
                        <?php if (empty($chapters)): ?>
                            <li class="text-muted-2 justify-content-center" style="cursor:default;">No chapters defined.</li>
                        <?php else: foreach ($chapters as $i => $c): ?>
                            <li data-time="<?= (int) ($c['time'] ?? 0) ?>">
                                <span class="ix"><?= $i + 1 ?></span>
                                <span class="ttl"><?= htmlspecialchars($c['title'] ?? 'Chapter ' . ($i + 1)) ?></span>
                                <span class="t-time"><?= fmt_duration((int) ($c['time'] ?? 0)) ?></span>
                            </li>
                        <?php endforeach; endif; ?>
                    </ul>
                </div>

                <div class="ai-chat">
                    <div class="head">
                        <div class="robot"><i class="fa fa-robot"></i></div>
                        <div>
                            <h6>Course Assistant</h6>
                            <small>Powered by Gemini · ask anything about this course</small>
                        </div>
                    </div>
                    <div class="body" id="chatBody">
                        <div class="ai-msg bot">
                            <div class="av"><i class="fa fa-robot"></i></div>
                            <div class="bubble">Hi! I'm your assistant for <strong><?= htmlspecialchars($formation['title']) ?></strong>. Ask me to clarify a concept, summarize a chapter, or suggest practice ideas.</div>
                        </div>
                    </div>
                    <div class="ai-suggest">
                        <button type="button" data-q="Summarize this course in 3 bullet points">Summarize</button>
                        <button type="button" data-q="What are the prerequisites for this course?">Prerequisites</button>
                        <button type="button" data-q="Give me a practice exercise for this topic">Practice idea</button>
                    </div>
                    <form class="composer" id="chatForm">
                        <input type="text" class="form-control" id="chatInput" placeholder="Ask the assistant…" autocomplete="off" maxlength="500">
                        <button type="submit" class="btn-brand"><i class="fa fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Participation insights -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="info-panel">
                <h3 style="font-weight:700;margin:0 0 4px;"><i class="fa fa-chart-line text-muted-2 me-1"></i> Your Engagement</h3>
                <p class="text-muted-2">A quick look at how you're tracking on this formation.</p>
                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <div class="text-muted-2" style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;">Progress</div>
                        <div style="font-size:28px;font-weight:800;color:var(--primary-dark);"><?= $progressPct ?>%</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted-2" style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;">Views</div>
                        <div style="font-size:28px;font-weight:800;"><?= (int) ($participation['views'] ?? 0) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted-2" style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;">Engagement</div>
                        <div style="font-size:18px;font-weight:700;color:#10b981;">
                            <?php
                                $level = $progressPct >= 75 ? 'Excellent' : ($progressPct >= 40 ? 'On track' : 'Just starting');
                                $icon  = $progressPct >= 75 ? 'fa-fire' : ($progressPct >= 40 ? 'fa-bolt' : 'fa-seedling');
                            ?>
                            <i class="fa <?= $icon ?> me-1"></i> <?= $level ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    /* ----- Video + chapters ----- */
    const player    = document.getElementById('player');
    const listItems = document.querySelectorAll('#chapterList li[data-time]');
    const info      = document.getElementById('progressInfo');
    const bar       = document.getElementById('progressBar');

    if (player) {
        const formationId = parseInt(player.dataset.formationId, 10);
        const startAt     = parseInt(player.dataset.startAt, 10) || 0;

        player.addEventListener('loadedmetadata', () => {
            if (startAt > 0 && startAt < player.duration) player.currentTime = startAt;
        });

        listItems.forEach(li => {
            li.addEventListener('click', () => {
                const t = parseInt(li.dataset.time, 10);
                if (!isNaN(t)) { player.currentTime = t; player.play(); }
            });
        });

        function highlight() {
            const t = player.currentTime;
            let active = null;
            listItems.forEach(li => {
                if (t >= parseInt(li.dataset.time, 10)) active = li;
            });
            listItems.forEach(li => li.classList.remove('active'));
            if (active) active.classList.add('active');
            if (player.duration && bar) {
                bar.style.width = Math.min(100, (t / player.duration) * 100) + '%';
            }
        }

        function save() {
            const seconds = Math.floor(player.currentTime || 0);
            if (seconds <= 0) return;
            fetch('<?= BASE_URL ?>/index.php?route=progress', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ formation_id: formationId, seconds })
            }).then(r => r.json())
              .then(() => {
                  const m = Math.floor(seconds / 60), s = seconds % 60;
                  info.textContent = 'Saved at ' + m + 'm ' + (s < 10 ? '0' : '') + s + 's';
              }).catch(() => {});
        }

        player.addEventListener('timeupdate', highlight);
        setInterval(save, 5000);
        window.addEventListener('beforeunload', save);
    }

    /* ----- AI chat ----- */
    const chatBody  = document.getElementById('chatBody');
    const chatForm  = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const FORMATION_ID = <?= (int) $formation['id'] ?>;

    function appendMessage(role, text) {
        const wrap = document.createElement('div');
        wrap.className = 'ai-msg ' + role;
        wrap.innerHTML = `
            <div class="av">${role === 'bot' ? '<i class="fa fa-robot"></i>' : '<?= htmlspecialchars(strtoupper(mb_substr($_SESSION['name'] ?? 'U', 0, 1))) ?>'}</div>
            <div class="bubble"></div>`;
        wrap.querySelector('.bubble').textContent = text;
        chatBody.appendChild(wrap);
        chatBody.scrollTop = chatBody.scrollHeight;
        return wrap;
    }
    function appendTyping() {
        const wrap = document.createElement('div');
        wrap.className = 'ai-msg bot';
        wrap.innerHTML = `
            <div class="av"><i class="fa fa-robot"></i></div>
            <div class="bubble"><span class="typing"><span></span><span></span><span></span></span></div>`;
        chatBody.appendChild(wrap);
        chatBody.scrollTop = chatBody.scrollHeight;
        return wrap;
    }

    async function sendQuestion(question) {
        appendMessage('user', question);
        const typing = appendTyping();
        try {
            const r = await fetch('<?= BASE_URL ?>/index.php?route=ai/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ formation_id: FORMATION_ID, question })
            });
            const data = await r.json();
            typing.remove();
            if (data.ok) {
                appendMessage('bot', data.reply);
            } else {
                appendMessage('bot', '⚠ ' + (data.detail || data.error || 'Sorry, the assistant is unavailable.'));
            }
        } catch (e) {
            typing.remove();
            appendMessage('bot', '⚠ Network error. Please try again.');
        }
    }

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const q = chatInput.value.trim();
        if (!q) return;
        chatInput.value = '';
        sendQuestion(q);
    });
    document.querySelectorAll('.ai-suggest button').forEach(btn => {
        btn.addEventListener('click', () => sendQuestion(btn.dataset.q));
    });
})();
</script>

<?php require __DIR__ . '/../layouts/front_footer.php'; ?>
