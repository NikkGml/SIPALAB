<?php
/**
 * Front Controller untuk Vercel (vercel-php)
 * Menangani seluruh route asli SIPALAB (baik / maupun /...)
 */

$root = dirname(__DIR__);
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = preg_replace('#^/sipalab(?=/|$)#', '', $uri);
$uri = '/' . trim($uri, '/');

$routes = [
    '/'                                => $root . '/index.php',
    '/index.php'                       => $root . '/index.php',
    '/login'                           => $root . '/login.php',
    '/login.php'                       => $root . '/login.php',
    '/logout'                          => $root . '/logout.php',
    '/logout.php'                      => $root . '/logout.php',
    '/dashboard'                       => $root . '/dashboard.php',
    '/dashboard.php'                   => $root . '/dashboard.php',

    // Kategori
    '/pages/kategori'                  => $root . '/pages/kategori/index.php',
    '/pages/kategori/index.php'        => $root . '/pages/kategori/index.php',
    '/pages/kategori/tambah.php'       => $root . '/pages/kategori/tambah.php',
    '/pages/kategori/edit.php'         => $root . '/pages/kategori/edit.php',
    '/pages/kategori/hapus.php'        => $root . '/pages/kategori/hapus.php',

    // Alat
    '/pages/alat'                      => $root . '/pages/alat/index.php',
    '/pages/alat/index.php'            => $root . '/pages/alat/index.php',
    '/pages/alat/tambah.php'           => $root . '/pages/alat/tambah.php',
    '/pages/alat/edit.php'             => $root . '/pages/alat/edit.php',
    '/pages/alat/hapus.php'            => $root . '/pages/alat/hapus.php',

    // Peminjam
    '/pages/peminjam'                  => $root . '/pages/peminjam/index.php',
    '/pages/peminjam/index.php'        => $root . '/pages/peminjam/index.php',
    '/pages/peminjam/tambah.php'       => $root . '/pages/peminjam/tambah.php',
    '/pages/peminjam/edit.php'         => $root . '/pages/peminjam/edit.php',
    '/pages/peminjam/hapus.php'        => $root . '/pages/peminjam/hapus.php',

    // Peminjaman
    '/pages/peminjaman'                => $root . '/pages/peminjaman/index.php',
    '/pages/peminjaman/index.php'      => $root . '/pages/peminjaman/index.php',
    '/pages/peminjaman/tambah.php'     => $root . '/pages/peminjaman/tambah.php',
    '/pages/peminjaman/detail.php'     => $root . '/pages/peminjaman/detail.php',
    '/pages/peminjaman/proses.php'     => $root . '/pages/peminjaman/proses.php',

    // Pengembalian
    '/pages/pengembalian'              => $root . '/pages/pengembalian/index.php',
    '/pages/pengembalian/index.php'    => $root . '/pages/pengembalian/index.php',
    '/pages/pengembalian/proses.php'   => $root . '/pages/pengembalian/proses.php',
];

if (isset($routes[$uri]) && file_exists($routes[$uri])) {
    require $routes[$uri];
    exit;
}

http_response_code(404);
echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 - SIPALAB</title>';
echo '<link rel="stylesheet" href="/assets/css/style.css"></head><body style="display:grid;place-items:center;min-height:100vh;">';
echo '<div class="panel" style="text-align:center;max-width:420px;"><h2>404 - Halaman Tidak Ditemukan</h2>';
echo '<p style="margin:12px 0;color:#64748b;">URL tidak tersedia.</p>';
echo '<a href="/dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a></div></body></html>';
