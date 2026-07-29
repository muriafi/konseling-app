<?php $app = require ROOT_PATH . '/config/app.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? $app['name']) ?> - <?= e($app['name']) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand-group">
            <a class="brand" href="/">
                <img src="/assets/images/ubhinus.png" alt="<?= e($app['name']) ?>" width="84">
            </a>
            <h3 class="brand-title">
                Aplikasi Konseling
            </h3>
        </div>
        <nav class="nav">
            <?php if (!empty($_SESSION['user'])): ?>
                <?php $role = $_SESSION['user']['role']; ?>
                <a class="<?= active_path('/' . $role . '/dashboard') ?>" href="/<?= e($role) ?>/dashboard">Dashboard</a> | 
                <?php if ($role === 'admin'): ?>
                    <a class="<?= active_path('/admin/counselors') ?>" href="/admin/counselors">Konselor</a> | 
                    <a class="<?= active_path('/admin/clients') ?>" href="/admin/clients">Mahasiswa</a> | 
                    <a class="<?= active_path('/admin/holidays') ?>" href="/admin/holidays">Hari Libur</a> | 
                    <a class="<?= active_path('/admin/reports') ?>" href="/admin/reports">Jadwal</a> | 
                <?php endif; ?>
                <a class="<?= active_path('/profile') ?>" href="/profile">Profile</a> | 
                <form method="post" action="/logout">
                    <?= csrf_field() ?>
                    <button class="link-button" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a href="/login">Masuk</a>
                <a class="button small " href="/register">Daftar</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="page">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
            <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <footer class="footer">
        <p>&copy; <?= date('Y') ?> <?= e($app['author']) ?></p>
    </footer>
</body>
</html>
