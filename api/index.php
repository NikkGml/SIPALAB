<?php
/**
 * Front Controller untuk Vercel (vercel-php)
 * Mengarahkan seluruh request URL ke file PHP yang sesuai.
 */

$root = dirname(__DIR__);
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = '/' . trim($uri, '/');

$routes = [
    '/'                     => $root . '/index.php',
    '/index.php'            => $root . '/index.php',
    '/login'                => $root . '/login.php',
    '/login.php'            => $root . '/login.php',
    '/logout'               => $root . '/logout.php',
    '/logout.php'           => $root . '/logout.php',
    '/dashboard'            => $root . '/dashboard.php',
    '/dashboard.php'        => $root . '/dashboard.php',

    // Alat
    '/alat'                 => $root . '/pages/alat/index.php',
    '/pages/alat'           => $root . '/pages/alat/index.php',
    '/pages/alat/index.php' => $root . '/pages/alat/index.php',
    '/alat/tambah'          => $root . '/pages/alat/tambah.php',
    '/pages/alat/tambah.php'=> $root . '/pages/alat/tambah.php',
    '/alat/edit'            => $root . '/pages/alat/edit.php',
    '/pages/alat/edit.php'  => $root . '/pages/alat/edit.php',
    '/alat/hapus'           => $root . '/pages/alat/hapus.php',
    '/pages/alat/hapus.php' => $root . '/pages/alat/hapus.php',

    // Kategori
    '/kategori'                  => $root . '/pages/kategori/index.php',
    '/pages/kategori'            => $root . '/pages/kategori/index.php',
    '/pages/kategori/index.php'  => $root . '/pages/kategori/index.php',
    '/kategori/tambah'           => $root . '/pages/kategori/tambah.php',
    '/pages/kategori/tambah.php' => $root . '/pages/kategori/tambah.php',
    '/kategori/edit'             => $root . '/pages/kategori/edit.php',
    '/pages/kategori/edit.php'   => $root . '/pages/kategori/edit.php',
    '/kategori/hapus'            => $root . '/pages/kategori/hapus.php',
    '/pages/kategori/hapus.php'  => $root . '/pages/kategori/hapus.php',

    // Peminjam
    '/peminjam'                  => $root . '/pages/peminjam/index.php',
    '/pages/peminjam'            => $root . '/pages/peminjam/index.php',
    '/pages/peminjam/index.php'  => $root . '/pages/peminjam/index.php',
    '/peminjam/tambah'           => $root . '/pages/peminjam/tambah.php',
    '/pages/peminjam/tambah.php' => $root . '/pages/peminjam/tambah.php',
    '/peminjam/edit'             => $root . '/pages/peminjam/edit.php',
    '/pages/peminjam/edit.php'   => $root . '/pages/peminjam/edit.php',
    '/peminjam/hapus'            => $root . '/pages/peminjam/hapus.php',
    '/pages/peminjam/hapus.php'  => $root . '/pages/peminjam/hapus.php',

    // Peminjaman
    '/peminjaman'                   => $root . '/pages/peminjaman/index.php',
    '/pages/peminjaman'             => $root . '/pages/peminjaman/index.php',
    '/pages/peminjaman/index.php'   => $root . '/pages/peminjaman/index.php',
    '/peminjaman/tambah'            => $root . '/pages/peminjaman/tambah.php',
    '/pages/peminjaman/tambah.php'  => $root . '/pages/peminjaman/tambah.php',
    '/peminjaman/detail'            => $root . '/pages/peminjaman/detail.php',
    '/pages/peminjaman/detail.php'  => $root . '/pages/peminjaman/detail.php',
    '/peminjaman/proses'            => $root . '/pages/peminjaman/proses.php',
    '/pages/peminjaman/proses.php'  => $root . '/pages/peminjaman/proses.php',

    // Pengembalian
    '/pengembalian'                  => $root . '/pages/pengembalian/index.php',
    '/pages/pengembalian'            => $root . '/pages/pengembalian/index.php',
    '/pages/pengembalian/index.php'  => $root . '/pages/pengembalian/index.php',
    '/pengembalian/proses'           => $root . '/pages/pengembalian/proses.php',
    '/pages/pengembalian/proses.php' => $root . '/pages/pengembalian/proses.php',
];

if (isset($routes[$uri]) && file_exists($routes[$uri])) {
    require $routes[$uri];
    exit;
}

http_response_code(404);
echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 - Halaman Tidak Ditemukan</title>';
echo '<link rel="stylesheet" href="/assets/css/style.css"></head><body class="auth-body">';
echo '<div class="auth-card" style="text-align:center"><h1>404</h1><p>Halaman tidak ditemukan.</p>';
echo '<a href="/dashboard" class="btn btn-primary" style="margin-top:1rem">Kembali ke Dashboard</a></div></body></html>';
