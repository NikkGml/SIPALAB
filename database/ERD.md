# Entity Relationship Diagram (ERD) - SIPALAB
**Sistem Informasi Peminjaman Alat Laboratorium Komputer**

Dokumen ini berisi pemodelan data relasional lengkap (ERD visual, diagram Mermaid, dan kamus data) untuk memenuhi Poin 1 Perancangan Database Relasional.

---

## 1. Visual Diagram ERD (Tema SIPALAB Dendro)

Berikut adalah diagram relasi entitas visual dengan resolusi tinggi yang telah digenerate:

![ERD Diagram SIPALAB](/assets/images/erd_sipalab.png)

> **File Asset Gambar:** [`assets/images/erd_sipalab.png`](file:///c:/xampp/htdocs/assets/images/erd_sipalab.png) (Dapat langsung disalin / disisipkan ke laporan Microsoft Word)

---

## 2. Diagram Relasi Konseptual (Mermaid ERD)

```mermaid
erDiagram
    users ||--o{ peminjaman : "mencatat (user_id)"
    peminjam ||--o{ peminjaman : "meminjam (peminjam_id)"
    peminjaman ||--|{ detail_peminjaman : "memiliki detail (peminjaman_id)"
    alat ||--o{ detail_peminjaman : "dipinjam dalam (alat_id)"
    kategori_alat ||--o{ alat : "mengelompokkan (kategori_id)"

    users {
        int id PK
        varchar username UK
        varchar password
        varchar nama_lengkap
        enum role
        datetime created_at
    }

    kategori_alat {
        int id PK
        varchar nama_kategori UK
        varchar deskripsi
    }

    alat {
        int id PK
        varchar kode_alat UK
        varchar nama_alat
        int kategori_id FK
        enum kondisi
        int jumlah_stok
        varchar gambar_alat
        text deskripsi
        datetime created_at
    }

    peminjam {
        int id PK
        varchar nis_nip UK
        varchar nama
        varchar kelas_jabatan
        varchar no_hp
    }

    peminjaman {
        int id PK
        int peminjam_id FK
        int user_id FK
        date tanggal_pinjam
        date tanggal_kembali_rencana
        date tanggal_kembali_aktual
        enum status
    }

    detail_peminjaman {
        int id PK
        int peminjaman_id FK
        int alat_id FK
        int jumlah
        enum kondisi_saat_kembali
    }
```

---

## 3. Penjelasan Relasi dan Kardinalitas

1. **`kategori_alat` ke `alat` (One-to-Many / 1 : M)**
   - Satu kategori alat dapat menaungi banyak alat laboratorium.
   - Satu alat wajib terhubung ke tepat satu kategori (`kategori_id` sebagai Foreign Key ke `kategori_alat.id`).

2. **`users` ke `peminjaman` (One-to-Many / 1 : M)**
   - Satu user (admin/petugas) dapat melayani dan mencatat banyak transaksi peminjaman.
   - Setiap transaksi peminjaman mencatat petugas yang memprosesnya (`user_id` sebagai Foreign Key ke `users.id`).

3. **`peminjam` ke `peminjaman` (One-to-Many / 1 : M)**
   - Satu siswa/guru (peminjam) dapat melakukan peminjaman beberapa kali di waktu yang berbeda.
   - Setiap transaksi peminjaman merujuk ke satu peminjam (`peminjam_id` sebagai Foreign Key ke `peminjam.id`).

4. **`peminjaman` ke `detail_peminjaman` (One-to-Many / 1 : M)**
   - Satu transaksi peminjaman bisa meminjam lebih dari satu jenis alat (header-detail structure).
   - Relasi ini dihubungkan melalui `peminjaman_id`.

5. **`alat` ke `detail_peminjaman` (One-to-Many / 1 : M)**
   - Satu data alat dapat terdaftar dalam banyak rincian peminjaman yang berbeda.
   - Relasi Many-to-Many (M : M) antara **`peminjaman`** dan **`alat`** diselesaikan secara normalisasi menggunakan junction table **`detail_peminjaman`**.

---

## 4. Struktur Kamus Data (Data Dictionary)

### A. Tabel `users`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `username` | VARCHAR(50) | Unique, nama akun untuk login |
| `password` | VARCHAR(255) | Hash password bcrypt (`password_hash`) |
| `nama_lengkap` | VARCHAR(100) | Nama lengkap petugas / admin |
| `role` | ENUM('admin','petugas') | Hak akses sistem |
| `created_at` | DATETIME | Waktu akun dibuat |

### B. Tabel `kategori_alat`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `nama_kategori` | VARCHAR(50) | Unique, contoh: Jaringan, Multimedia, dsb |
| `deskripsi` | VARCHAR(255) | Keterangan kategori |

### C. Tabel `alat`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `kode_alat` | VARCHAR(20) | Unique, kode inventaris (misal: ALT001) |
| `nama_alat` | VARCHAR(100) | Nama barang/alat |
| `kategori_id` | INT | Foreign Key mengarah ke `kategori_alat.id` |
| `kondisi` | ENUM('baik','rusak ringan','rusak berat') | Kondisi fisik barang |
| `jumlah_stok` | INT | Jumlah stok barang tersedia di lab |
| `gambar_alat` | VARCHAR(255) | Path file gambar aset |
| `deskripsi` | TEXT | Spesifikasi / catatan alat |
| `created_at` | DATETIME | Timestamp input data |

### D. Tabel `peminjam`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `nis_nip` | VARCHAR(20) | Unique, nomor induk siswa atau pegawai |
| `nama` | VARCHAR(100) | Nama lengkap siswa/guru peminjam |
| `kelas_jabatan` | VARCHAR(50) | Kelas siswa (misal: XII RPL 1) atau jabatan guru |
| `no_hp` | VARCHAR(15) | Nomor WhatsApp/kontak peminjam |

### E. Tabel `peminjaman`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `peminjam_id` | INT | Foreign Key mengarah ke `peminjam.id` |
| `user_id` | INT | Foreign Key mengarah ke `users.id` (petugas) |
| `tanggal_pinjam` | DATE | Tanggal peminjaman dilakukan |
| `tanggal_kembali_rencana` | DATE | Rencana batas tanggal pengembalian |
| `tanggal_kembali_aktual` | DATE (NULL) | Tanggal barang benar-benar dikembalikan |
| `status` | ENUM('dipinjam','dikembalikan','terlambat') | Status alur peminjaman |

### F. Tabel `detail_peminjaman`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INT | Primary Key, Auto Increment |
| `peminjaman_id` | INT | Foreign Key mengarah ke `peminjaman.id` |
| `alat_id` | INT | Foreign Key mengarah ke `alat.id` |
| `jumlah` | INT | Jumlah unit alat yang dipinjam |
| `kondisi_saat_kembali` | ENUM('baik','rusak ringan','rusak berat') | Kondisi saat barang dikembalikan |

---

## 5. Akun Pengguna Bawaan (Default Accounts)

Sesuai ketentuan studi kasus SIPALAB, sistem menyediakan dua role pengguna:

| Role | Username | Password Default | Nama Lengkap | Keterangan |
|---|---|---|---|---|
| `admin` | `admin` | `admin123` | Administrator | Akses penuh inventaris & sistem |
| `petugas` | `petugas` | `petugas123` | Petugas Lab | Melayani pencatatan pinjam & kembali |

