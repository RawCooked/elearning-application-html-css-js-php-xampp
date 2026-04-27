<?php
$base = BASE_URL;
$name = $_SESSION['name'] ?? 'admin';
$initial = strtoupper(mb_substr($name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/theme.css">
    <style>
        body { background: var(--bg); }
        .admin-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 24px 16px;
            position: sticky; top: 0; height: 100vh;
            display: flex; flex-direction: column;
        }
        .sidebar .logo {
            font-weight: 800; font-size: 22px;
            display: flex; align-items: center; gap: 10px;
            color: var(--text);
            margin-bottom: 28px;
            padding: 0 8px;
        }
        .sidebar .logo .mark {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--gradient);
            color: #fff; display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 6px 18px rgba(37,99,235,.35);
        }
        .sidebar .nav-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .1em; padding: 8px 12px; margin-top: 8px; }
        .sidebar a {
            display: flex; align-items: center; gap: 10px;
            color: var(--muted); text-decoration: none;
            padding: 11px 14px; border-radius: 10px;
            font-weight: 500;
            transition: var(--transition);
            margin-bottom: 4px;
        }
        .sidebar a:hover { background: var(--primary-50); color: var(--primary-dark); }
        .sidebar a.active {
            background: var(--gradient); color: #fff;
            box-shadow: 0 8px 18px rgba(37,99,235,.32);
        }
        .sidebar a i { width: 18px; text-align: center; }
        .sidebar .footer-mini { margin-top: auto; padding: 12px; color: var(--muted); font-size: 12px; }

        .admin-main {
            flex-grow: 1; min-width: 0;
            display: flex; flex-direction: column;
        }
        .admin-topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 30;
            backdrop-filter: blur(8px);
        }
        .admin-topbar .crumbs { font-size: 14px; color: var(--muted); }
        .admin-topbar .crumbs strong { color: var(--text); }
        .admin-topbar .who {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--primary-50); color: var(--primary-dark);
            padding: 8px 14px; border-radius: 999px; font-weight: 600; font-size: 14px;
        }
        .admin-topbar .who .avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--gradient); color: #fff; font-weight: 700; font-size: 12px;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .admin-content { padding: 28px; }
        .panel {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            padding: 24px;
            margin-bottom: 22px;
            animation: pop .3s ease-out both;
        }
        .panel h3 { font-weight: 700; margin: 0 0 4px; }
        .panel .subtitle { color: var(--muted); font-size: 13px; margin-bottom: 16px; }

        .stat-card {
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 22px;
            display: flex; align-items: center; gap: 16px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            position: relative; overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); }
        .stat-card .icon-bubble {
            width: 56px; height: 56px; border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff;
            background: var(--gradient);
            box-shadow: 0 8px 20px rgba(37,99,235,.32);
            flex-shrink: 0;
        }
        .stat-card.alt-1 .icon-bubble { background: linear-gradient(135deg,#22c55e,#0e7490); box-shadow: 0 8px 20px rgba(14,116,144,.32); }
        .stat-card.alt-2 .icon-bubble { background: linear-gradient(135deg,#f97316,#dc2626); box-shadow: 0 8px 20px rgba(220,38,38,.30); }
        .stat-card.alt-3 .icon-bubble { background: linear-gradient(135deg,#a855f7,#6366f1); box-shadow: 0 8px 20px rgba(99,102,241,.30); }
        .stat-card .value { font-size: 30px; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-card .label { font-size: 12px; text-transform: uppercase; color: var(--muted); letter-spacing: .08em; margin-top: 4px; }

        .table-clean { width: 100%; }
        .table-clean th { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); font-weight: 600; padding: 12px 14px; border-bottom: 1px solid var(--border); }
        .table-clean td { padding: 14px; border-bottom: 1px solid var(--border); vertical-align: middle; font-size: 14px; }
        .table-clean tr:last-child td { border-bottom: none; }
        .table-clean tbody tr { transition: background .2s; }
        .table-clean tbody tr:hover { background: var(--primary-50); }

        .progress-bar-soft { background: var(--primary-50); border-radius: 999px; height: 8px; overflow: hidden; }
        .progress-bar-soft > div { height: 100%; background: var(--gradient); border-radius: 999px; transition: width .6s ease; }

        @media (max-width: 900px) {
            .sidebar { display: none; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="logo">
            <span class="mark"><i class="fa fa-graduation-cap"></i></span>
            E-Learn
        </div>
        <div class="nav-label">Manage</div>
        <a href="<?= $base ?>/index.php?route=admin"            class="<?= ($currentRoute ?? '') === 'dashboard'  ? 'active' : '' ?>"><i class="fa fa-gauge-high"></i> Dashboard</a>
        <a href="<?= $base ?>/index.php?route=admin/formations" class="<?= ($currentRoute ?? '') === 'formations' ? 'active' : '' ?>"><i class="fa fa-graduation-cap"></i> Formations</a>
        <div class="nav-label">Public</div>
        <a href="<?= $base ?>/index.php?route=home" target="_blank"><i class="fa fa-arrow-up-right-from-square"></i> View Site</a>
        <a href="<?= $base ?>/index.php?route=logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
        <div class="footer-mini">Admin Console · v1.1</div>
    </aside>

    <section class="admin-main">
        <header class="admin-topbar">
            <div class="crumbs">
                <i class="fa fa-house text-muted-2 me-1"></i>
                Admin / <strong><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></strong>
            </div>
            <div class="who">
                <span class="avatar"><?= htmlspecialchars($initial) ?></span>
                <?= htmlspecialchars($name) ?>
                <a href="<?= $base ?>/index.php?route=logout" class="ms-2 text-muted-2"><i class="fa fa-right-from-bracket"></i></a>
            </div>
        </header>

        <div class="admin-content">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
                <?php unset($_SESSION['flash']); endif; ?>
