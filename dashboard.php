<?php
require __DIR__ . '/includes/functions.php';
requireLogin();

$totalAlat = $conn->query('SELECT COUNT(*) AS total FROM alat')->fetch_assoc()['total'];
$totalStok = $conn->query('SELECT COALESCE(SUM(jumlah_stok), 0) AS total FROM alat')->fetch_assoc()['total'];
$alatDipinjam = $conn->query("SELECT COALESCE(SUM(dp.jumlah), 0) AS total FROM detail_peminjaman dp INNER JOIN peminjaman p ON p.id = dp.peminjaman_id WHERE p.status = 'dipinjam'")->fetch_assoc()['total'];
$alatRusak = $conn->query("SELECT COUNT(*) AS total FROM alat WHERE kondisi IN ('rusak ringan', 'rusak berat')")->fetch_assoc()['total'];
$totalPeminjam = $conn->query('SELECT COUNT(*) AS total FROM peminjam')->fetch_assoc()['total'];
$totalTransaksi = $conn->query('SELECT COUNT(*) AS total FROM peminjaman')->fetch_assoc()['total'];

$chartData = [
    'Dipinjam' => (int) $alatDipinjam,
    'Rusak' => (int) $alatRusak,
    'Peminjam' => (int) $totalPeminjam,
    'Transaksi' => (int) $totalTransaksi,
];
$chartMax = max(1, ...array_values($chartData));

$grafikDir = __DIR__ . '/assets/images/grafik/';
$grafikItems = [
    [
        'id' => 'dashboard',
        'title' => 'Dashboard Lengkap (4-in-1)',
        'file' => '/assets/images/grafik/dashboard_laboratorium.png',
        'icon' => '📊',
        'time' => file_exists($grafikDir . 'dashboard_laboratorium.png') ? filemtime($grafikDir . 'dashboard_laboratorium.png') : time(),
    ],
    [
        'id' => 'kategori',
        'title' => 'Stok per Kategori',
        'file' => '/assets/images/grafik/grafik_stok_kategori.png',
        'icon' => '📦',
        'time' => file_exists($grafikDir . 'grafik_stok_kategori.png') ? filemtime($grafikDir . 'grafik_stok_kategori.png') : time(),
    ],
    [
        'id' => 'kondisi',
        'title' => 'Kondisi Alat',
        'file' => '/assets/images/grafik/grafik_kondisi_alat.png',
        'icon' => '🛠️',
        'time' => file_exists($grafikDir . 'grafik_kondisi_alat.png') ? filemtime($grafikDir . 'grafik_kondisi_alat.png') : time(),
    ],
    [
        'id' => 'status',
        'title' => 'Status Peminjaman',
        'file' => '/assets/images/grafik/grafik_status_peminjaman.png',
        'icon' => '🔄',
        'time' => file_exists($grafikDir . 'grafik_status_peminjaman.png') ? filemtime($grafikDir . 'grafik_status_peminjaman.png') : time(),
    ],
    [
        'id' => 'top',
        'title' => 'Top 5 Alat Populer',
        'file' => '/assets/images/grafik/grafik_top_alat.png',
        'icon' => '⭐',
        'time' => file_exists($grafikDir . 'grafik_top_alat.png') ? filemtime($grafikDir . 'grafik_top_alat.png') : time(),
    ],
];
$activeGrafik = $grafikItems[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIPALAB</title>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="shortcut icon" href="/assets/images/nahidaimut.png" type="image/png">
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar Navigation -->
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
                <a href="/dashboard.php" class="active">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="/pages/kategori/index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Kategori</span>
                </a>
                <a href="/pages/alat/index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 2v7.31L4.62 19.4a2 2 0 0 0 1.76 2.6h11.24a2 2 0 0 0 1.76-2.6L14 9.31V2"></path>
                        <path d="M8.5 2h7"></path>
                    </svg>
                    <span>Alat</span>
                </a>
                <a href="/pages/peminjam/index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Peminjam</span>
                </a>
                <a href="/pages/peminjaman/index.php">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Peminjaman</span>
                </a>
                <a href="/pages/pengembalian/index.php">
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

        <!-- Main Content -->
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-title-wrap">
                    <h1>Sistem Informasi Peminjaman Alat Laboratorium Komputer</h1>
                    <span class="topbar-sub">Portal Inventaris & Layanan Laboratorium</span>
                </div>
                <div class="user-box">
                    <div class="user-avatar-badge">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1)); ?>
                    </div>
                    <div class="user-info-text">
                        <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <span class="user-role-pill role-<?php echo strtolower(htmlspecialchars($_SESSION['role'] ?? 'petugas', ENT_QUOTES, 'UTF-8')); ?>"><?php echo htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>
            </header>

            <div id="dynamic-content-wrapper">
                <div class="content-box">
                    <div class="page-header">
                        <h2>Dashboard</h2>
                    </div>
                    <!-- Stat Cards Grid in Sage & Mint Palette -->
                    <div class="card-grid">
                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Total Alat</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31L4.62 19.4a2 2 0 0 0 1.76 2.6h11.24a2 2 0 0 0 1.76-2.6L14 9.31V2"></path></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $totalAlat, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Total Stok</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $totalStok, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Alat Dipinjam</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $alatDipinjam, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Alat Rusak</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $alatRusak, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Total Peminjam</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $totalPeminjam, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-header">
                            <span>Total Transaksi</span>
                            <div class="stat-card-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path></svg>
                            </div>
                        </div>
                        <strong><?php echo htmlspecialchars((string) $totalTransaksi, ENT_QUOTES, 'UTF-8'); ?></strong>
                    </div>
                </div>

                <!-- Chart Panel Ringkas: Indikator Cepat -->
                <div class="panel">
                    <h3>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.2"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line></svg>
                        Ringkasan Indikator Cepat
                    </h3>
                    <div class="chart-wrap">
                        <?php foreach ($chartData as $label => $value): ?>
                            <div class="chart-row">
                                <span><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></span>
                                <div class="chart-bar-bg">
                                    <div class="chart-bar" style="width: <?php echo ($value / $chartMax) * 100; ?>%;"></div>
                                </div>
                                <strong><?php echo htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Panel Visualisasi Grafik Laboratorium -->
                <div class="grafik-panel">
                    <div class="grafik-header-row">
                        <div class="grafik-heading">
                            <h3>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="20" x2="18" y2="10"></line>
                                    <line x1="12" y1="20" x2="12" y2="4"></line>
                                    <line x1="6" y1="20" x2="6" y2="14"></line>
                                </svg>
                                Visualisasi Data & Grafik Laboratorium
                            </h3>
                            <p>Statistik visual inventaris alat dan aktivitas peminjaman laboratorium</p>
                        </div>
                        <div class="grafik-sync-badge">
                            <span class="dot"></span> Terintegrasi dengan Sistem SIPALAB
                        </div>
                    </div>

                    <!-- Tombol Tab Pilihan Grafik -->
                    <div class="grafik-tabs-nav">
                        <?php foreach ($grafikItems as $idx => $g): ?>
                            <button type="button"
                                    class="grafik-tab-btn <?php echo $idx === 0 ? 'active' : ''; ?>"
                                    onclick="switchGrafik(this, '<?php echo htmlspecialchars($g['file'] . '?v=' . $g['time'], ENT_QUOTES, 'UTF-8'); ?>', '<?php echo htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8'); ?>')"
                                    data-src="<?php echo htmlspecialchars($g['file'] . '?v=' . $g['time'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-title="<?php echo htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                <span><?php echo $g['icon']; ?></span> <?php echo htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Kotak Pratinjau Gambar Grafik -->
                    <div class="grafik-preview-box">
                        <div class="grafik-img-container">
                            <img id="grafik-active-image"
                                 src="<?php echo htmlspecialchars($activeGrafik['file'] . '?v=' . $activeGrafik['time'], ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="Grafik Laboratorium SIPALAB"
                                 loading="lazy">
                        </div>

                        <div class="grafik-footer-bar">
                            <div class="grafik-active-info">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                <span id="grafik-active-title"><?php echo htmlspecialchars($activeGrafik['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="grafik-actions-wrap">
                                <a id="grafik-btn-full"
                                   href="<?php echo htmlspecialchars($activeGrafik['file'] . '?v=' . $activeGrafik['time'], ENT_QUOTES, 'UTF-8'); ?>"
                                   target="_blank"
                                   class="btn-grafik-action btn-secondary"
                                   title="Buka gambar grafik dalam resolusi asli">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 3h6v6"></path><path d="M10 14L21 3"></path><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path></svg>
                                    Ukuran Penuh
                                </a>
                                <a id="grafik-btn-download"
                                   href="<?php echo htmlspecialchars($activeGrafik['file'] . '?v=' . $activeGrafik['time'], ENT_QUOTES, 'UTF-8'); ?>"
                                   download
                                   class="btn-grafik-action btn-primary"
                                   title="Unduh file gambar grafik (PNG)">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                    Unduh PNG
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </main>
    </div>
    <script>
    function switchGrafik(btn, src, title) {
        var imgEl = document.getElementById('grafik-active-image');
        var titleEl = document.getElementById('grafik-active-title');
        var downloadBtn = document.getElementById('grafik-btn-download');
        var fullviewBtn = document.getElementById('grafik-btn-full');

        if (imgEl && src) {
            imgEl.style.opacity = '0.25';
            var preload = new Image();
            preload.onload = function() {
                imgEl.src = src;
                imgEl.style.opacity = '1';
            };
            preload.onerror = function() {
                imgEl.src = src;
                imgEl.style.opacity = '1';
            };
            preload.src = src;
        }

        if (titleEl && title) {
            titleEl.textContent = title;
        }
        if (downloadBtn && src) {
            downloadBtn.href = src;
        }
        if (fullviewBtn && src) {
            fullviewBtn.href = src;
        }

        var allButtons = document.querySelectorAll('.grafik-tab-btn');
        for (var i = 0; i < allButtons.length; i++) {
            allButtons[i].classList.remove('active');
        }
        if (btn) {
            btn.classList.add('active');
        }
    }
    </script>
    <script src="/assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
