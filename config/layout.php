<?php
/**
 * Layout Template SIPALAB (Sidebar + Topbar + Content Wrapper)
 */

function render_header(string $title, string $activeMenu, array $user): void
{
    $flash = get_flash();
    $menuItems = [
        'dashboard'    => ['label' => 'Dashboard', 'href' => '/dashboard', 'icon' => '📊'],
        'alat'         => ['label' => 'Data Alat', 'href' => '/alat', 'icon' => '🔬'],
        'kategori'     => ['label' => 'Kategori', 'href' => '/kategori', 'icon' => '🏷️'],
        'peminjam'     => ['label' => 'Data Peminjam', 'href' => '/peminjam', 'icon' => '👥'],
        'peminjaman'   => ['label' => 'Peminjaman', 'href' => '/peminjaman', 'icon' => '📋'],
        'pengembalian' => ['label' => 'Pengembalian', 'href' => '/pengembalian', 'icon' => '↩️'],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — SIPALAB</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-badge">🧪</div>
            <div>
                <div class="brand-title">SIPALAB</div>
                <div class="brand-sub">Lab Management</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($menuItems as $key => $item): ?>
                <a href="<?= e($item['href']) ?>" class="nav-link <?= $activeMenu === $key ? 'active' : '' ?>">
                    <span class="nav-icon"><?= $item['icon'] ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar"><?= strtoupper(substr($user['nama_lengkap'] ?? 'A', 0, 1)) ?></div>
                <div class="user-info">
                    <div class="user-name"><?= e($user['nama_lengkap']) ?></div>
                    <div class="user-role"><?= e(ucfirst($user['role'])) ?></div>
                </div>
            </div>
            <a href="/logout" class="btn btn-outline btn-sm btn-block" style="margin-top:0.75rem;">Keluar</a>
        </div>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">☰</button>
                <h1 class="page-title"><?= e($title) ?></h1>
            </div>
            <div class="topbar-right">
                <span class="badge badge-info">Demo Portofolio • PHP + SQLite</span>
            </div>
        </header>

        <main class="content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
        </main>
        <footer class="footer">
            SIPALAB &copy; <?= date('Y') ?> — Sistem Informasi Peminjaman Alat Laboratorium
        </footer>
    </div>
</div>
<script src="/assets/js/script.js"></script>
</body>
</html>
    <?php
}
