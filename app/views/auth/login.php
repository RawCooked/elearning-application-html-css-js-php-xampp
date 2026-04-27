<?php $base = BASE_URL; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login · E-Learn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/theme.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #60a5fa 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before, body::after {
            content: ''; position: absolute; border-radius: 50%;
            background: rgba(255,255,255,.08);
            animation: float 14s ease-in-out infinite;
        }
        body::before { width: 460px; height: 460px; top: -180px; left: -120px; }
        body::after  { width: 360px; height: 360px; bottom: -160px; right: -100px; animation-delay: -7s; }
        @keyframes float {
            0%,100% { transform: translate(0,0) scale(1); }
            50%     { transform: translate(20px,30px) scale(1.06); }
        }
        .login-shell {
            background: rgba(255,255,255,.98);
            backdrop-filter: blur(10px);
            border-radius: 22px;
            padding: 44px 40px;
            width: 100%; max-width: 460px;
            box-shadow: 0 30px 80px rgba(15,23,42,.35);
            position: relative; z-index: 1;
            animation: slideUp .5s cubic-bezier(.2,.8,.2,1);
        }
        .login-shell .crest {
            width: 72px; height: 72px; border-radius: 22px;
            background: var(--gradient);
            color: #fff; font-size: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 14px 30px rgba(37,99,235,.45);
            margin-bottom: 18px;
        }
        .login-shell h1 { font-weight: 800; color: var(--text); font-size: 28px; margin-bottom: 6px; }
        .login-shell h1 span { background: var(--gradient); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .login-shell p.lead-sub { color: var(--muted); margin-bottom: 26px; }
        .login-shell .form-control { padding: 13px 16px; }
        .btn-login {
            width: 100%; padding: 13px; border-radius: 12px;
            font-weight: 700; border: none; cursor: pointer;
            transition: var(--transition);
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login.primary { background: var(--gradient); color: #fff; box-shadow: 0 10px 24px rgba(37,99,235,.35); }
        .btn-login.primary:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(37,99,235,.45); }
        .btn-login.dark { background: #0f172a; color: #fff; }
        .btn-login.dark:hover { background: #1e3a8a; transform: translateY(-2px); }
        .divider { display: flex; align-items: center; margin: 22px 0; color: #cbd5e1; font-size: 12px; text-transform: uppercase; letter-spacing: .14em; }
        .divider::before, .divider::after { content: ''; flex: 1; border-top: 1px solid #e2e8f0; }
        .divider span { padding: 0 14px; }
        .flash-err { padding: 11px 14px; border-radius: 10px; background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>

<div class="login-shell">
    <div class="text-center">
        <div class="crest"><i class="fa fa-graduation-cap"></i></div>
    </div>
    <h1>Welcome to <span>E-Learn</span></h1>
    <p class="lead-sub">Choose how you'd like to enter the platform.</p>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="flash-err"><?= htmlspecialchars($_SESSION['flash']) ?></div>
        <?php unset($_SESSION['flash']); endif; ?>

    <form method="post" action="<?= $base ?>/index.php?route=login">
        <input type="hidden" name="mode" value="client">
        <div class="mb-3">
            <label class="form-label fw-semibold">Your name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Sophie"
                   required maxlength="80" pattern="[A-Za-z0-9 _\-]+" autofocus>
            <div class="form-text">Existing names are reused — new ones are created instantly.</div>
        </div>
        <button type="submit" class="btn-login primary"><i class="fa fa-user"></i> Continue as Client</button>
    </form>

    <div class="divider"><span>or</span></div>

    <form method="post" action="<?= $base ?>/index.php?route=login">
        <input type="hidden" name="mode" value="admin">
        <button type="submit" class="btn-login dark"><i class="fa fa-user-shield"></i> Login as Admin</button>
    </form>

    <p class="text-center mt-4 mb-0" style="color:var(--muted);font-size:13px;">
        <i class="fa fa-shield-halved me-1"></i>
        Sessions are private. No password required.
    </p>
</div>

</body>
</html>
