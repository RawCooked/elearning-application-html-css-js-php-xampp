<?php
require_once __DIR__ . '/../front/_helpers.php';
$pageTitle = 'Dashboard';
$currentRoute = 'dashboard';
require __DIR__ . '/../layouts/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 style="font-weight:800;margin:0;">Welcome back 👋</h1>
        <p class="text-muted-2 mb-0">Here's what's happening on your platform today.</p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?route=admin/formations" class="btn-brand"><i class="fa fa-plus"></i> Manage Formations</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="icon-bubble"><i class="fa fa-graduation-cap"></i></div>
            <div>
                <div class="value"><?= (int) $stats['formations'] ?></div>
                <div class="label">Total Formations</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card alt-1">
            <div class="icon-bubble"><i class="fa fa-users"></i></div>
            <div>
                <div class="value"><?= (int) $stats['clients'] ?></div>
                <div class="label">Total Users</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card alt-2">
            <div class="icon-bubble"><i class="fa fa-eye"></i></div>
            <div>
                <div class="value"><?= (int) $stats['views'] ?></div>
                <div class="label">Total Views</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card alt-3">
            <div class="icon-bubble"><i class="fa fa-chart-line"></i></div>
            <div>
                <div class="value"><?= (int) $stats['avg_progress'] ?>%</div>
                <div class="label">Avg. Progress</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="panel h-100">
            <h3>Difficulty Mix</h3>
            <p class="subtitle">How your catalog is balanced.</p>
            <canvas id="difficultyChart" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel h-100">
            <h3>Views per Formation</h3>
            <p class="subtitle">Top performers ranked by total views.</p>
            <canvas id="viewsChart" height="120"></canvas>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="panel">
            <h3>Engagement Trend</h3>
            <p class="subtitle">New enrollments and average progress over the last 7 days.</p>
            <canvas id="trendChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel">
            <h3>Where Users Stop</h3>
            <p class="subtitle">Distribution of progress across all participations.</p>
            <canvas id="progressChart" height="180"></canvas>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="panel d-flex align-items-center gap-3">
            <div class="icon-bubble" style="width:64px;height:64px;border-radius:18px;background:linear-gradient(135deg,#f43f5e,#ec4899);display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:24px;box-shadow:0 10px 24px rgba(236,72,153,.32);">
                <i class="fa fa-heart"></i>
            </div>
            <div>
                <div class="text-muted-2" style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;">Most Liked</div>
                <div style="font-size:20px;font-weight:700;"><?= htmlspecialchars($highlights['most_liked']['title'] ?? '—') ?></div>
                <div class="text-muted-2"><?= (int) ($highlights['most_liked']['likes'] ?? 0) ?> likes · <?= htmlspecialchars($highlights['most_liked']['tutor'] ?? '—') ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel d-flex align-items-center gap-3">
            <div class="icon-bubble" style="width:64px;height:64px;border-radius:18px;background:linear-gradient(135deg,#06b6d4,#2563eb);display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:24px;box-shadow:0 10px 24px rgba(6,182,212,.32);">
                <i class="fa fa-fire"></i>
            </div>
            <div>
                <div class="text-muted-2" style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;">Most Viewed</div>
                <div style="font-size:20px;font-weight:700;"><?= htmlspecialchars($highlights['most_viewed']['title'] ?? '—') ?></div>
                <div class="text-muted-2"><?= (int) ($highlights['most_viewed']['total_views'] ?? 0) ?> views · <?= htmlspecialchars($highlights['most_viewed']['tutor'] ?? '—') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <h3>Formation Performance</h3>
    <p class="subtitle">Quick overview of every formation's traction.</p>
    <div class="table-responsive">
        <table class="table-clean">
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Views</th>
                    <th>Likes</th>
                    <th>Avg. Progress</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($performance as $row): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                        <td><i class="fa fa-eye text-muted-2 me-1"></i> <?= (int) $row['total_views'] ?></td>
                        <td><i class="fa fa-heart" style="color:#ef4444;"></i> <?= (int) $row['likes'] ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress-bar-soft" style="flex-grow:1;">
                                    <div style="width:<?= (int) $row['avg_progress_pct'] ?>%"></div>
                                </div>
                                <span style="font-size:12px;color:var(--muted);min-width:36px;text-align:right;"><?= (int) $row['avg_progress_pct'] ?>%</span>
                            </div>
                        </td>
                        <td><a class="btn-ghost" href="<?= BASE_URL ?>/index.php?route=admin/formations"><i class="fa fa-pen"></i> Edit</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($performance)): ?>
                    <tr><td colspan="5" class="text-center text-muted-2 py-4">No formations yet — create one to see analytics.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const blue       = '#2563eb';
    const blueDark   = '#1e40af';
    const blueLight  = '#60a5fa';
    const blueSoft   = 'rgba(37,99,235,.12)';
    Chart.defaults.font.family = "Inter, system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    // -- Donut: difficulty mix --
    const diffData = <?= json_encode(array_values($charts['difficulty'])) ?>;
    new Chart(document.getElementById('difficultyChart'), {
        type: 'doughnut',
        data: {
            labels: ['Beginner','Intermediate','Advanced'],
            datasets: [{ data: diffData,
                backgroundColor: ['#10b981','#f59e0b','#ef4444'],
                borderWidth: 0, hoverOffset: 8 }]
        },
        options: { plugins: { legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true } } }, cutout: '62%' }
    });

    // -- Bar: views per formation --
    const vlabels = <?= json_encode(array_map(fn($r) => mb_strimwidth($r['title'], 0, 18, '…'), $charts['views'])) ?>;
    const vvalues = <?= json_encode(array_map(fn($r) => (int) $r['total_views'], $charts['views'])) ?>;
    new Chart(document.getElementById('viewsChart'), {
        type: 'bar',
        data: { labels: vlabels, datasets: [{ label: 'Views', data: vvalues,
            backgroundColor: blue, borderRadius: 8, hoverBackgroundColor: blueDark }] },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { precision: 0 } }
            }
        }
    });

    // -- Line: enrollments + progress trend --
    const tLabels    = <?= json_encode($charts['timeline']['labels']) ?>;
    const tEnroll    = <?= json_encode($charts['timeline']['enrollments']) ?>;
    const tProgress  = <?= json_encode($charts['timeline']['progress']) ?>;
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: tLabels,
            datasets: [
                { label: 'Enrollments', data: tEnroll,
                  borderColor: blue, backgroundColor: blueSoft,
                  fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: blue },
                { label: 'Avg. Progress (%)', data: tProgress,
                  borderColor: '#a855f7', backgroundColor: 'rgba(168,85,247,.10)',
                  fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#a855f7',
                  borderDash: [5,4] }
            ]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            scales: { y: { beginAtZero: true, grid: { color: '#eef2f7' } }, x: { grid: { display: false } } }
        }
    });

    // -- Bar: progress distribution buckets --
    const buckets = <?= json_encode($charts['progress_buckets']) ?>;
    new Chart(document.getElementById('progressChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(buckets).map(k => k + '%'),
            datasets: [{
                label: 'Participants',
                data: Object.values(buckets),
                backgroundColor: [blueLight, blue, blueDark, '#0f172a'],
                borderRadius: 10
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { precision: 0 } }, x: { grid: { display: false } } }
        }
    });
})();
</script>

<?php require __DIR__ . '/../layouts/admin_footer.php'; ?>
