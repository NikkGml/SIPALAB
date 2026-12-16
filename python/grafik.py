"""
Aplikasi Visualisasi Data: SIPALAB - Grafik & Statistik Laboratorium
Menggunakan Matplotlib dan MySQL untuk menampilkan data laboratorium secara visual.

Fitur:
1. Dashboard Grafik Lengkap (Grid 2x2: Kategori, Kondisi, Status Peminjaman, Top Alat)
2. Grafik Spesifik (Stok Kategori, Kondisi Alat, Status Peminjaman, Top Alat Dipinjam)
3. Ekspor / Simpan Grafik ke format file gambar (PNG)
4. Tampilan modern dan selaras dengan tema SIPALAB (Forest Green & Clean UI)
"""

import sys
import os
from pathlib import Path
import matplotlib.pyplot as plt
from matplotlib.ticker import MaxNLocator

# Cek pustaka MySQL Connector
try:
    import mysql.connector
except ImportError:
    print("[PERINGATAN] mysql-connector-python belum terinstall.")
    print("Jalankan: pip install mysql-connector-python")
    mysql = None

# Konfigurasi Path
BASE_DIR = Path(__file__).resolve().parent.parent
OUTPUT_DIR = BASE_DIR / 'assets' / 'images' / 'grafik'
OUTPUT_DIR.mkdir(parents=True, exist_ok=True)

# Konfigurasi Palet Warna SIPALAB
COLORS = {
    'primary': '#166534',       # Forest Green
    'secondary': '#15803d',     # Green
    'accent': '#22c55e',        # Light Green
    'info': '#0284c7',          # Blue
    'warning': '#f59e0b',       # Amber / Rusak Ringan
    'danger': '#ef4444',        # Red / Rusak Berat
    'muted': '#64748b',         # Slate Gray
    'light': '#f8fafc',         # Off-white
    'dark': '#0f172a',          # Dark Slate
    'palette': ['#166534', '#0d9488', '#0284c7', '#6366f1', '#f59e0b', '#ec4899', '#8b5cf6']
}


def get_db_connection():
    """Membuka koneksi ke MySQL Database SIPALAB."""
    if mysql is None:
        return None
    try:
        return mysql.connector.connect(
            host='127.0.0.1',
            user='root',
            password='',
            database='sipalab',
            autocommit=True
        )
    except Exception as err:
        print(f"[ERROR DB] Gagal terhubung ke MySQL: {err}")
        return None


# =====================================================================
# PENGAMBILAN DATA (DATABASE & FALLBACK)
# =====================================================================

def ambil_data_stok_kategori():
    """Mengambil jumlah stok alat dikelompokkan berdasarkan kategori."""
    conn = get_db_connection()
    if conn:
        try:
            cursor = conn.cursor(dictionary=True)
            cursor.execute("""
                SELECT k.nama_kategori, COALESCE(SUM(a.jumlah_stok), 0) AS total_stok
                FROM kategori_alat k
                LEFT JOIN alat a ON k.id = a.kategori_id
                GROUP BY k.id, k.nama_kategori
                ORDER BY total_stok DESC
            """)
            rows = cursor.fetchall()
            conn.close()
            if rows:
                return [r['nama_kategori'] for r in rows], [int(r['total_stok']) for r in rows]
        except Exception as e:
            print(f"[ERROR] Query Stok Kategori gagal: {e}")

    # Fallback / Dummy Data jika DB belum siap
    return ['Perangkat Input', 'Jaringan', 'Multimedia', 'Perangkat Audio', 'Kabel'], [20, 12, 8, 7, 5]


def ambil_data_kondisi_alat():
    """Mengambil sebaran kondisi alat (baik, rusak ringan, rusak berat)."""
    conn = get_db_connection()
    kondisi_dict = {'baik': 0, 'rusak ringan': 0, 'rusak berat': 0}
    if conn:
        try:
            cursor = conn.cursor(dictionary=True)
            cursor.execute("SELECT kondisi, COUNT(*) as total FROM alat GROUP BY kondisi")
            rows = cursor.fetchall()
            conn.close()
            for r in rows:
                kondisi_dict[r['kondisi'].lower()] = int(r['total'])
            return list(kondisi_dict.keys()), list(kondisi_dict.values())
        except Exception as e:
            print(f"[ERROR] Query Kondisi Alat gagal: {e}")

    return ['baik', 'rusak ringan', 'rusak berat'], [8, 0, 0]


def ambil_data_status_peminjaman():
    """Mengambil jumlah peminjaman berdasarkan status (dipinjam, dikembalikan, terlambat)."""
    conn = get_db_connection()
    status_dict = {'dipinjam': 0, 'dikembalikan': 0, 'terlambat': 0}
    if conn:
        try:
            cursor = conn.cursor(dictionary=True)
            cursor.execute("SELECT status, COUNT(*) as total FROM peminjaman GROUP BY status")
            rows = cursor.fetchall()
            conn.close()
            for r in rows:
                status_dict[r['status'].lower()] = int(r['total'])
            return list(status_dict.keys()), list(status_dict.values())
        except Exception as e:
            print(f"[ERROR] Query Status Peminjaman gagal: {e}")

    return ['dipinjam', 'dikembalikan', 'terlambat'], [2, 0, 0]


def ambil_data_top_alat(limit=5):
    """Mengambil alat yang paling sering dipinjam."""
    conn = get_db_connection()
    if conn:
        try:
            cursor = conn.cursor(dictionary=True)
            cursor.execute(f"""
                SELECT a.nama_alat, COALESCE(SUM(dp.jumlah), 0) AS total_dipinjam
                FROM alat a
                LEFT JOIN detail_peminjaman dp ON a.id = dp.alat_id
                GROUP BY a.id, a.nama_alat
                ORDER BY total_dipinjam DESC, a.nama_alat ASC
                LIMIT {limit}
            """)
            rows = cursor.fetchall()
            conn.close()
            if rows:
                return [r['nama_alat'] for r in rows], [int(r['total_dipinjam']) for r in rows]
        except Exception as e:
            print(f"[ERROR] Query Top Alat gagal: {e}")

    return ['Router TP-Link ROG', 'Headset', 'Webcam Logitech HD', 'Keyboard Logitech', 'Kabel HDMI'], [1, 1, 0, 0, 0]


# =====================================================================
# FUNGSI PENGGAMBARAN GRAFIK (MATPLOTLIB)
# =====================================================================

def atur_tampilan_figure(fig, title="Grafik Laboratorium SIPALAB"):
    """Konfigurasi gaya umum visual figure."""
    fig.patch.set_facecolor('#ffffff')
    plt.rcParams['font.sans-serif'] = 'Segoe UI', 'DejaVu Sans', 'Arial'
    plt.rcParams['axes.edgecolor'] = '#cbd5e1'
    plt.rcParams['axes.linewidth'] = 0.8


def plot_stok_kategori(ax):
    """Subplot stok alat per kategori."""
    kategori, stok = ambil_data_stok_kategori()
    colors = COLORS['palette'][:len(kategori)]

    bars = ax.bar(kategori, stok, color=colors, width=0.55, edgecolor='#ffffff', linewidth=1.2)
    ax.set_title('Distribusi Stok per Kategori Alat', fontsize=11, fontweight='bold', pad=12, color=COLORS['dark'])
    ax.set_ylabel('Jumlah Unit Stok', fontsize=9, color=COLORS['muted'])
    ax.set_facecolor('#f8fafc')
    ax.grid(axis='y', linestyle='--', alpha=0.5, color='#94a3b8')
    ax.yaxis.set_major_locator(MaxNLocator(integer=True))
    ax.tick_params(axis='x', rotation=18, labelsize=8.5)
    ax.tick_params(axis='y', labelsize=8.5)

    # Label angka di atas bar
    for bar in bars:
        h = bar.get_height()
        ax.annotate(f'{int(h)}',
                    xy=(bar.get_x() + bar.get_width() / 2, h),
                    xytext=(0, 3),
                    textcoords="offset points",
                    ha='center', va='bottom',
                    fontsize=8.5, fontweight='bold', color=COLORS['dark'])


def plot_kondisi_alat(ax):
    """Subplot donat chart kondisi alat."""
    label_raw, nilai = ambil_data_kondisi_alat()
    labels = [l.title() for l in label_raw]
    warna_map = [COLORS['secondary'], COLORS['warning'], COLORS['danger']]

    total = sum(nilai)
    if total == 0:
        ax.text(0.5, 0.5, 'Belum ada data alat', ha='center', va='center', color=COLORS['muted'])
        ax.set_title('Kondisi Alat Laboratorium', fontsize=11, fontweight='bold', pad=12, color=COLORS['dark'])
        return

    # Donut Chart
    wedges, texts, autotexts = ax.pie(
        nilai,
        labels=labels,
        autopct=lambda p: f'{p:.1f}%' if p > 0 else '',
        startangle=140,
        colors=warna_map,
        pctdistance=0.75,
        wedgeprops=dict(width=0.45, edgecolor='#ffffff', linewidth=2)
    )

    for at in autotexts:
        at.set_color('#ffffff')
        at.set_fontweight('bold')
        at.set_fontsize(8.5)

    for t in texts:
        t.set_fontsize(8.5)
        t.set_color(COLORS['dark'])

    ax.set_title(f'Kondisi Alat (Total: {total} Unit)', fontsize=11, fontweight='bold', pad=12, color=COLORS['dark'])


def plot_status_peminjaman(ax):
    """Subplot status transaksi peminjaman."""
    status_raw, nilai = ambil_data_status_peminjaman()
    labels = [s.title() for s in status_raw]
    warna = [COLORS['info'], COLORS['accent'], COLORS['danger']]

    bars = ax.bar(labels, nilai, color=warna, width=0.48, edgecolor='#ffffff', linewidth=1.2)
    ax.set_title('Status Transaksi Peminjaman', fontsize=11, fontweight='bold', pad=12, color=COLORS['dark'])
    ax.set_ylabel('Jumlah Transaksi', fontsize=9, color=COLORS['muted'])
    ax.set_facecolor('#f8fafc')
    ax.grid(axis='y', linestyle='--', alpha=0.5, color='#94a3b8')
    ax.yaxis.set_major_locator(MaxNLocator(integer=True))
    ax.tick_params(axis='x', labelsize=9)
    ax.tick_params(axis='y', labelsize=8.5)

    for bar in bars:
        h = bar.get_height()
        ax.annotate(f'{int(h)}',
                    xy=(bar.get_x() + bar.get_width() / 2, h),
                    xytext=(0, 3),
                    textcoords="offset points",
                    ha='center', va='bottom',
                    fontsize=9, fontweight='bold', color=COLORS['dark'])


def plot_top_alat(ax):
    """Subplot horizontal bar chart top 5 alat paling sering dipinjam."""
    alat, dipinjam = ambil_data_top_alat(5)

    # Urutkan dari bawah ke atas agar nilai terbesar ada di atas
    alat_rev = alat[::-1]
    dipinjam_rev = dipinjam[::-1]

    bars = ax.barh(alat_rev, dipinjam_rev, color=COLORS['secondary'], height=0.55, edgecolor='#ffffff')
    ax.set_title('Top 5 Alat Paling Sering Dipinjam', fontsize=11, fontweight='bold', pad=12, color=COLORS['dark'])
    ax.set_xlabel('Frekuensi Dipinjam', fontsize=9, color=COLORS['muted'])
    ax.set_facecolor('#f8fafc')
    ax.grid(axis='x', linestyle='--', alpha=0.5, color='#94a3b8')
    ax.xaxis.set_major_locator(MaxNLocator(integer=True))
    ax.tick_params(axis='y', labelsize=8.5)
    ax.tick_params(axis='x', labelsize=8.5)

    for bar in bars:
        w = bar.get_width()
        ax.annotate(f' {int(w)}x',
                    xy=(w, bar.get_y() + bar.get_height() / 2),
                    xytext=(3, 0),
                    textcoords="offset points",
                    ha='left', va='center',
                    fontsize=8.5, fontweight='bold', color=COLORS['dark'])


# =====================================================================
# TAMPILAN DASHBOARD LENGKAP & FUNGSI EKSPOR
# =====================================================================

def tampilkan_dashboard(simpan_file=False):
    """Menampilkan dashboard 4 grafik dalam satu jendela Matplotlib."""
    fig, axes = plt.subplots(2, 2, figsize=(12, 7.8))
    atur_tampilan_figure(fig, 'SIPALAB Dashboard')

    fig.suptitle('SIPALAB - Ringkasan Visual Data Laboratorium\nSMK Brantas Karangkates',
                 fontsize=14, fontweight='bold', color=COLORS['primary'], y=0.98)

    plot_stok_kategori(axes[0, 0])
    plot_kondisi_alat(axes[0, 1])
    plot_status_peminjaman(axes[1, 0])
    plot_top_alat(axes[1, 1])

    plt.tight_layout(rect=[0.02, 0.03, 0.98, 0.93])

    if simpan_file:
        file_target = OUTPUT_DIR / 'dashboard_laboratorium.png'
        fig.savefig(file_target, dpi=300, facecolor=fig.get_facecolor(), bbox_inches='tight')
        print(f"[SUKSES] Dashboard grafik tersimpan di: {file_target}")

    plt.show()


def tampilkan_grafik_kategori(simpan_file=False):
    """Menampilkan grafik tunggal: Stok per Kategori."""
    fig, ax = plt.subplots(figsize=(7.5, 5))
    atur_tampilan_figure(fig)
    plot_stok_kategori(ax)
    plt.tight_layout()

    if simpan_file:
        file_target = OUTPUT_DIR / 'grafik_stok_kategori.png'
        fig.savefig(file_target, dpi=300, bbox_inches='tight')
        print(f"[SUKSES] Grafik tersimpan di: {file_target}")

    plt.show()


def tampilkan_grafik_kondisi(simpan_file=False):
    """Menampilkan grafik tunggal: Kondisi Alat."""
    fig, ax = plt.subplots(figsize=(6.5, 5))
    atur_tampilan_figure(fig)
    plot_kondisi_alat(ax)
    plt.tight_layout()

    if simpan_file:
        file_target = OUTPUT_DIR / 'grafik_kondisi_alat.png'
        fig.savefig(file_target, dpi=300, bbox_inches='tight')
        print(f"[SUKSES] Grafik tersimpan di: {file_target}")

    plt.show()


def tampilkan_grafik_status(simpan_file=False):
    """Menampilkan grafik tunggal: Status Peminjaman."""
    fig, ax = plt.subplots(figsize=(6.5, 5))
    atur_tampilan_figure(fig)
    plot_status_peminjaman(ax)
    plt.tight_layout()

    if simpan_file:
        file_target = OUTPUT_DIR / 'grafik_status_peminjaman.png'
        fig.savefig(file_target, dpi=300, bbox_inches='tight')
        print(f"[SUKSES] Grafik tersimpan di: {file_target}")

    plt.show()


def tampilkan_grafik_top_alat(simpan_file=False):
    """Menampilkan grafik tunggal: Top Alat."""
    fig, ax = plt.subplots(figsize=(7.5, 5))
    atur_tampilan_figure(fig)
    plot_top_alat(ax)
    plt.tight_layout()

    if simpan_file:
        file_target = OUTPUT_DIR / 'grafik_top_alat.png'
        fig.savefig(file_target, dpi=300, bbox_inches='tight')
        print(f"[SUKSES] Grafik tersimpan di: {file_target}")

    plt.show()


def simpan_semua_grafik():
    """Menyimpan seluruh grafik ke format PNG secara otomatis tanpa pop-up window."""
    print("[INFO] Sedang memproses dan menyimpan seluruh grafik...")

    # 1. Dashboard 2x2
    fig, axes = plt.subplots(2, 2, figsize=(12, 7.8))
    atur_tampilan_figure(fig)
    fig.suptitle('SIPALAB - Ringkasan Visual Data Laboratorium\nSMK Brantas Karangkates',
                 fontsize=14, fontweight='bold', color=COLORS['primary'], y=0.98)
    plot_stok_kategori(axes[0, 0])
    plot_kondisi_alat(axes[0, 1])
    plot_status_peminjaman(axes[1, 0])
    plot_top_alat(axes[1, 1])
    plt.tight_layout(rect=[0.02, 0.03, 0.98, 0.93])
    p1 = OUTPUT_DIR / 'dashboard_laboratorium.png'
    fig.savefig(p1, dpi=300, bbox_inches='tight')
    plt.close(fig)

    # 2. Stok Kategori
    fig, ax = plt.subplots(figsize=(7.5, 5))
    atur_tampilan_figure(fig)
    plot_stok_kategori(ax)
    plt.tight_layout()
    p2 = OUTPUT_DIR / 'grafik_stok_kategori.png'
    fig.savefig(p2, dpi=300, bbox_inches='tight')
    plt.close(fig)

    # 3. Kondisi Alat
    fig, ax = plt.subplots(figsize=(6.5, 5))
    atur_tampilan_figure(fig)
    plot_kondisi_alat(ax)
    plt.tight_layout()
    p3 = OUTPUT_DIR / 'grafik_kondisi_alat.png'
    fig.savefig(p3, dpi=300, bbox_inches='tight')
    plt.close(fig)

    # 4. Status Peminjaman
    fig, ax = plt.subplots(figsize=(6.5, 5))
    atur_tampilan_figure(fig)
    plot_status_peminjaman(ax)
    plt.tight_layout()
    p4 = OUTPUT_DIR / 'grafik_status_peminjaman.png'
    fig.savefig(p4, dpi=300, bbox_inches='tight')
    plt.close(fig)

    # 5. Top Alat
    fig, ax = plt.subplots(figsize=(7.5, 5))
    atur_tampilan_figure(fig)
    plot_top_alat(ax)
    plt.tight_layout()
    p5 = OUTPUT_DIR / 'grafik_top_alat.png'
    fig.savefig(p5, dpi=300, bbox_inches='tight')
    plt.close(fig)

    print(f"[OK] Seluruh grafik berhasil disimpan di folder: {OUTPUT_DIR}")


# =====================================================================
# MENU UTAMA INTERAKTIF
# =====================================================================

def main():
    # Cek opsi argumen CLI
    if '--save' in sys.argv:
        simpan_semua_grafik()
        return
    elif '--dashboard' in sys.argv:
        tampilkan_dashboard(simpan_file=False)
        return

    while True:
        print("\n" + "=" * 54)
        print("    SIPALAB - VISUALISASI DATA & GRAFIK (MATPLOTLIB)")
        print("           SMK Brantas Karangkates")
        print("=" * 54)
        print(" [1] Tampilkan Dashboard Grafik Lengkap (Grid 2x2)")
        print(" [2] Tampilkan Grafik Stok per Kategori Alat")
        print(" [3] Tampilkan Grafik Kondisi Alat (Donut Chart)")
        print(" [4] Tampilkan Grafik Status Transaksi Peminjaman")
        print(" [5] Tampilkan Grafik Top 5 Alat Sering Dipinjam")
        print(" [6] Simpan Seluruh Grafik ke File Gambar (PNG)")
        print(" [0] Keluar")
        print("=" * 54)

        pilihan = input("Pilih menu [0-6]: ").strip()

        if pilihan == '1':
            tampilkan_dashboard()
        elif pilihan == '2':
            tampilkan_grafik_kategori()
        elif pilihan == '3':
            tampilkan_grafik_kondisi()
        elif pilihan == '4':
            tampilkan_grafik_status()
        elif pilihan == '5':
            tampilkan_grafik_top_alat()
        elif pilihan == '6':
            simpan_semua_grafik()
        elif pilihan == '0':
            print("Sampai jumpa!")
            break
        else:
            print("[!] Pilihan tidak valid. Silakan coba lagi.")


if __name__ == '__main__':
    main()
