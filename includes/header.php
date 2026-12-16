<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
$flash = getFlash();

$currentUri = $_SERVER['REQUEST_URI'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPALAB</title>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="shortcut icon" href="/assets/images/nahidaimut.png" type="image/png">
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="brand">
                <img src="/assets/images/nahidaimut.png" alt="Logo SIPALAB" class="brand-logo">
                <div class="brand-text">
                    <h2>SIPALAB</h2>
                    <div class="brand-dots">
                        <span class="dot dot-forest"></span>
                        <span class="dot dot-sage"></span>
                        <span class="dot dot-slate"></span>
                    </div>
                </div>
            </div>
            <nav>
                <a href="/dashboard.php" class="<?php echo str_contains($currentUri, 'dashboard.php') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="/pages/kategori/index.php" class="<?php echo str_contains($currentUri, '/kategori/') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Kategori</span>
                </a>
                <a href="/pages/alat/index.php" class="<?php echo str_contains($currentUri, '/alat/') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v7.31L4.62 19.4a2 2 0 0 0 1.76 2.6h11.24a2 2 0 0 0 1.76-2.6L14 9.31V2"></path>
                        <path d="M8.5 2h7"></path>
                    </svg>
                    <span>Alat</span>
                </a>
                <a href="/pages/peminjam/index.php" class="<?php echo str_contains($currentUri, '/peminjam/') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Peminjam</span>
                </a>
                <a href="/pages/peminjaman/index.php" class="<?php echo str_contains($currentUri, '/peminjaman/') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Peminjaman</span>
                </a>
                <a href="/pages/pengembalian/index.php" class="<?php echo str_contains($currentUri, '/pengembalian/') ? 'active' : ''; ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="1 4 1 10 7 10"></polyline>
                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                    </svg>
                    <span>Pengembalian</span>
                </a>
                <a href="/logout.php" class="logout-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-title-wrap">
                    <h1>Sistem Informasi Peminjaman Alat Laboratorium Komputer</h1>
                    <span class="topbar-sub">Portal Inventaris & Layanan Laboratorium</span>
                </div>
                <?php if (!empty($_SESSION['nama_lengkap'])): ?>
                    <div class="user-box">
                        <div class="user-avatar-badge">
                            <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                        </div>
                        <div class="user-info-text">
                            <strong><?php echo e($_SESSION['nama_lengkap']); ?></strong>
                            <span class="user-role-pill role-<?php echo strtolower(e($_SESSION['role'] ?? 'petugas')); ?>"><?php echo e($_SESSION['role']); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </header>

            <div id="dynamic-content-wrapper">
                <?php if ($flash): ?>
                    <div class="alert alert-<?php echo e($flash['type']); ?>">
                        <?php echo e($flash['message']); ?>
                    </div>
                <?php endif; ?>
