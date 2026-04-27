<?php
$base = BASE_URL;
$name = $_SESSION['name'] ?? '';
$initial = $name !== '' ? strtoupper(mb_substr($name, 0, 1)) : '?';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($pageTitle ?? 'E-Learn') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/theme.css">
</head>
<body>

<nav class="app-navbar">
    <div class="container">
        <div class="navbar-inner">
            <a href="<?= $base ?>/index.php?route=home" class="brand">
                <span class="brand-mark"><i class="fa fa-graduation-cap"></i></span>
                E-<span class="gradient">Learn</span>
            </a>
            <ul class="nav-links">
                <li><a href="<?= $base ?>/index.php?route=home"    class="<?= ($currentRoute ?? '') === 'home'    ? 'active' : '' ?>"><i class="fa fa-house me-1"></i> Home</a></li>
                <li><a href="<?= $base ?>/index.php?route=listing" class="<?= ($currentRoute ?? '') === 'listing' ? 'active' : '' ?>"><i class="fa fa-layer-group me-1"></i> Formations</a></li>
            </ul>
            <div class="nav-user">
                <?php if ($name): ?>
                    <span class="who"><span class="avatar"><?= htmlspecialchars($initial) ?></span><?= htmlspecialchars($name) ?></span>
                    <a href="<?= $base ?>/index.php?route=logout" class="btn-outline-brand"><i class="fa fa-right-from-bracket"></i> Logout</a>
                <?php else: ?>
                    <a href="<?= $base ?>/login.index.php" class="btn-brand"><i class="fa fa-right-to-bracket"></i> Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if (!empty($_SESSION['flash'])): ?>
    <div class="container mt-3"><div class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></div></div>
    <?php unset($_SESSION['flash']); endif; ?>
