"""
Aplikasi Desktop: SIPALAB - Manajemen Inventaris Alat, Watermark Foto & Visualisasi Data
SMK Brantas Karangkates - Rekayasa Perangkat Lunak
Tampilan bersih, modern, rapi, dan minimalis.
"""

import os
import sys
import shutil
import time
from pathlib import Path

# Pastikan folder python berada dalam sys.path
SCRIPT_DIR = Path(__file__).resolve().parent
if str(SCRIPT_DIR) not in sys.path:
    sys.path.insert(0, str(SCRIPT_DIR))

import tkinter as tk
from tkinter import filedialog, messagebox, ttk
from PIL import Image, ImageTk

try:
    import mysql.connector
except ImportError:
    raise SystemExit('Paket mysql-connector-python belum terinstall. Jalankan: pip install mysql-connector-python')

import olah_gambar
import grafik
from matplotlib.figure import Figure
from matplotlib.backends.backend_tkagg import FigureCanvasTkAgg

BASE_DIR = Path(__file__).resolve().parent.parent
IMAGE_DIR = BASE_DIR / 'assets' / 'images' / 'alat'
IMAGE_DIR.mkdir(parents=True, exist_ok=True)

# Palet Warna Aplikasi SIPALAB
UI = {
    'bg': '#f8fafc',             # Background jendela utama
    'card_bg': '#ffffff',        # Background kartu / panel
    'card_border': '#e2e8f0',    # Garis tepi kartu
    'primary': '#166534',        # Forest green
    'primary_hover': '#15803d',  # Green hover
    'text_dark': '#0f172a',      # Teks utama
    'text_muted': '#64748b',     # Teks sekunder
    'text_light': '#94a3b8',     # Teks placeholder
    'btn_light': '#f1f5f9',      # Background tombol sekunder
    'border_light': '#cbd5e1',   # Garis batas elemen
}


def get_db_connection():
    """Membuka koneksi ke MySQL Database SIPALAB."""
    return mysql.connector.connect(
        host='127.0.0.1',
        user='root',
        password='',
        database='sipalab',
        autocommit=True,
    )


class SipalabApp(tk.Tk):
    def __init__(self):
        super().__init__()
        self.title('SIPALAB - Sistem Informasi & Manajemen Alat Lab')
        self.geometry('960x650')
        self.minsize(880, 580)
        self.configure(bg=UI['bg'])

        self.selected_image_path = None
        self.preview_tab2_photo = None
        self.categories = []
        self.grafik_buttons = {}
        self.active_grafik_key = 'Dashboard Lengkap (Grid 2x2)'
        self.grafik_sudah_dimuat = False

        self.setup_styles()
        self.create_header()
        self.create_navigation()
        self.create_footer()

        # Inisialisasi data
        self.refresh_db_status()
        self.load_categories()
        self.load_recent_alat()

    def setup_styles(self):
        self.style = ttk.Style()
        self.style.theme_use('clam')

        # Input Entry & Combobox
        self.style.configure('TEntry', padding=4)
        self.style.configure('TCombobox', padding=4)

        # Treeview (Tabel Data)
        self.style.configure(
            'Treeview',
            font=('Segoe UI', 9),
            rowheight=26,
            background='#ffffff',
            fieldbackground='#ffffff',
            borderwidth=0
        )
        self.style.configure(
            'Treeview.Heading',
            font=('Segoe UI', 9, 'bold'),
            background='#f1f5f9',
            foreground=UI['text_dark'],
            relief='flat',
            padding=[6, 6]
        )
        self.style.map('Treeview.Heading', background=[('active', '#e2e8f0')])

    # ==================== HEADER APLIKASI ====================
    def create_header(self):
        header = tk.Frame(self, bg=UI['card_bg'], padx=20, pady=12, highlightbackground=UI['card_border'], highlightthickness=1)
        header.pack(fill='x')

        # Brand / Logo Kiri
        brand_frame = tk.Frame(header, bg=UI['card_bg'])
        brand_frame.pack(side='left')

        tk.Label(brand_frame, text='SIPALAB', font=('Segoe UI', 14, 'bold'), bg=UI['card_bg'], fg=UI['primary']).pack(side='left')
        tk.Label(brand_frame, text='•', font=('Segoe UI', 10), bg=UI['card_bg'], fg=UI['border_light']).pack(side='left', padx=6)
        tk.Label(brand_frame, text='Sistem Inventaris & Visualisasi Laboratorium', font=('Segoe UI', 9), bg=UI['card_bg'], fg=UI['text_muted']).pack(side='left')

        # Status Koneksi Kanan
        status_frame = tk.Frame(header, bg=UI['card_bg'])
        status_frame.pack(side='right')

        self.lbl_db_status = tk.Label(
            status_frame,
            text='● Cek Database...',
            font=('Segoe UI', 8, 'bold'),
            bg='#ecfdf5',
            fg='#059669',
            padx=10,
            pady=4,
            relief='flat'
        )
        self.lbl_db_status.pack(side='left', padx=(0, 6))

        btn_refresh_db = tk.Button(
            status_frame,
            text='🔄',
            font=('Segoe UI', 8),
            bg=UI['btn_light'],
            fg=UI['text_dark'],
            relief='solid',
            borderwidth=1,
            padx=6,
            pady=2,
            cursor='hand2',
            command=self.refresh_db_status,
            title='Periksa Koneksi Database' if hasattr(tk, 'title') else None
        )
        btn_refresh_db.pack(side='left')

    def refresh_db_status(self):
        try:
            conn = get_db_connection()
            conn.close()
            self.lbl_db_status.config(text='● MySQL Terhubung', bg='#ecfdf5', fg='#059669')
            self.set_status('Database MySQL terhubung dengan baik.')
            return True
        except Exception:
            self.lbl_db_status.config(text='● MySQL Terputus', bg='#fef2f2', fg='#dc2626')
            self.set_status('Gagal terhubung ke MySQL. Pastikan XAMPP MySQL aktif.')
            return False

    # ==================== NAVIGASI MENU (FLAT & STABIL) ====================
    def create_navigation(self):
        container = tk.Frame(self, bg=UI['bg'], padx=14, pady=10)
        container.pack(fill='both', expand=True)

        # Bar Tab Navigasi (Ukuran Tetap, Flat, Tanpa Efek Membesar-Mengecil)
        nav_bar = tk.Frame(container, bg=UI['bg'])
        nav_bar.pack(fill='x', pady=(0, 10))

        self.nav_buttons = []
        self.pages = []
        self.active_tab_idx = 0

        menu_items = [
            ('📦  Data Alat', 0),
            ('🖼️  Watermark Foto', 1),
            ('📊  Visualisasi Grafik', 2),
        ]

        for text, idx in menu_items:
            is_active = (idx == 0)
            btn = tk.Button(
                nav_bar,
                text=text,
                font=('Segoe UI', 9, 'bold'),
                relief='flat',
                borderwidth=0,
                bg=UI['primary'] if is_active else '#e2e8f0',
                fg='#ffffff' if is_active else UI['text_muted'],
                padx=20,
                pady=7,
                cursor='hand2',
                command=lambda i=idx: self.ganti_tab(i)
            )
            btn.pack(side='left', padx=(0, 8))
            self.nav_buttons.append(btn)

        # Kontainer Halaman
        self.content_area = tk.Frame(container, bg=UI['bg'])
        self.content_area.pack(fill='both', expand=True)

        # Halaman 1: Data Alat
        self.tab_alat = tk.Frame(self.content_area, bg=UI['bg'])
        self.pages.append(self.tab_alat)
        self.setup_tab_alat()

        # Halaman 2: Watermark Foto
        self.tab_gambar = tk.Frame(self.content_area, bg=UI['bg'])
        self.pages.append(self.tab_gambar)
        self.setup_tab_gambar()

        # Halaman 3: Grafik & Statistik
        self.tab_grafik = tk.Frame(self.content_area, bg=UI['bg'])
        self.pages.append(self.tab_grafik)
        self.setup_tab_grafik()

        # Tampilkan tab awal (Data Alat)
        self.tab_alat.pack(fill='both', expand=True)

    def ganti_tab(self, target_idx):
        if target_idx == self.active_tab_idx:
            return

        self.active_tab_idx = target_idx

        # Sembunyikan halaman lain, tampilkan halaman yang dipilih
        for i, page in enumerate(self.pages):
            if i == target_idx:
                page.pack(fill='both', expand=True)
            else:
                page.pack_forget()

        # Update warna tombol navigasi (Ukuran dan padding tetap persis sama, tidak membesar atau mengecil)
        for i, btn in enumerate(self.nav_buttons):
            if i == target_idx:
                btn.config(bg=UI['primary'], fg='#ffffff')
            else:
                btn.config(bg='#e2e8f0', fg=UI['text_muted'])

        # Muat ulang data sesuai tab
        if target_idx == 0:
            self.load_categories()
            self.load_recent_alat()
        elif target_idx == 2:
            if not getattr(self, 'grafik_sudah_dimuat', False):
                self.render_grafik()

    # ==================== TAB 1: FORM INPUT & TABEL ALAT ====================
    def setup_tab_alat(self):
        main_box = tk.Frame(self.tab_alat, bg=UI['bg'])
        main_box.pack(fill='both', expand=True)

        # ----------------- Kolom Kiri: Form Input -----------------
        form_card = tk.Frame(main_box, bg=UI['card_bg'], padx=18, pady=16, highlightbackground=UI['card_border'], highlightthickness=1)
        form_card.pack(side='left', fill='y', padx=(0, 10))

        tk.Label(form_card, text='Tambah Alat Baru', font=('Segoe UI', 11, 'bold'), bg=UI['card_bg'], fg=UI['text_dark']).pack(anchor='w')
        tk.Label(form_card, text='Isi informasi alat untuk inventaris lab', font=('Segoe UI', 8), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w', pady=(1, 10))

        # Kode Alat
        tk.Label(form_card, text='Kode Alat', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        self.entry_kode = ttk.Entry(form_card, width=30)
        self.entry_kode.pack(fill='x', pady=(2, 8))

        # Nama Alat
        tk.Label(form_card, text='Nama Alat', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        self.entry_nama = ttk.Entry(form_card, width=30)
        self.entry_nama.pack(fill='x', pady=(2, 8))

        # Kategori
        tk.Label(form_card, text='Kategori', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        self.combo_kategori = ttk.Combobox(form_card, state='readonly', width=28)
        self.combo_kategori.pack(fill='x', pady=(2, 8))

        # Kondisi
        tk.Label(form_card, text='Kondisi Fisik', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        self.combo_kondisi = ttk.Combobox(form_card, state='readonly', values=['baik', 'rusak ringan', 'rusak berat'], width=28)
        self.combo_kondisi.current(0)
        self.combo_kondisi.pack(fill='x', pady=(2, 8))

        # Stok
        tk.Label(form_card, text='Jumlah Unit Stok', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        self.entry_stok = ttk.Entry(form_card, width=30)
        self.entry_stok.insert(0, '1')
        self.entry_stok.pack(fill='x', pady=(2, 8))

        # Foto Alat
        tk.Label(form_card, text='Foto Alat (Opsional)', font=('Segoe UI', 8, 'bold'), bg=UI['card_bg'], fg=UI['text_muted']).pack(anchor='w')
        img_row = tk.Frame(form_card, bg=UI['card_bg'])
        img_row.pack(fill='x', pady=(2, 14))

        btn_browse = tk.Button(
            img_row,
            text='Pilih File...',
            bg=UI['btn_light'],
            fg=UI['text_dark'],
            font=('Segoe UI', 8, 'bold'),
            relief='solid',
            borderwidth=1,
            padx=8,
            pady=2,
            cursor='hand2',
            command=self.pilih_gambar
        )
        btn_browse.pack(side='left')

        self.lbl_file_name = tk.Label(img_row, text='Belum dipilih', font=('Segoe UI', 8), bg=UI['card_bg'], fg=UI['text_light'])
        self.lbl_file_name.pack(side='left', padx=(8, 0))

        # Tombol Aksi (Simpan & Reset)
        btn_box = tk.Frame(form_card, bg=UI['card_bg'])
        btn_box.pack(fill='x', pady=(4, 0))

        btn_save = tk.Button(
            btn_box,
            text='💾 Simpan Alat',
            bg=UI['primary'],
            fg='#ffffff',
            font=('Segoe UI', 9, 'bold'),
            relief='flat',
            pady=6,
            cursor='hand2',
            command=self.simpan_alat
        )
        btn_save.pack(side='left', fill='x', expand=True, padx=(0, 6))

        btn_reset = tk.Button(
            btn_box,
            text='↺ Reset',
            bg=UI['btn_light'],
            fg=UI['text_muted'],
            font=('Segoe UI', 9),
            relief='solid',
            borderwidth=1,
            pady=6,
            padx=12,
            cursor='hand2',
            command=self.clear_form
        )
        btn_reset.pack(side='left')

        # ----------------- Kolom Kanan: Tabel Data -----------------
        table_card = tk.Frame(main_box, bg=UI['card_bg'], padx=16, pady=16, highlightbackground=UI['card_border'], highlightthickness=1)
        table_card.pack(side='right', fill='both', expand=True)

        top_table = tk.Frame(table_card, bg=UI['card_bg'])
        top_table.pack(fill='x', pady=(0, 10))

        left_title = tk.Frame(top_table, bg=UI['card_bg'])
        left_title.pack(side='left')

        tk.Label(left_title, text='Data Inventaris Alat', font=('Segoe UI', 11, 'bold'), bg=UI['card_bg'], fg=UI['text_dark']).pack(side='left')
        self.lbl_counter_alat = tk.Label(
            left_title,
            text='Total: -',
            font=('Segoe UI', 8, 'bold'),
            bg='#ecfdf5',
            fg='#059669',
            padx=8,
            pady=2
        )
        self.lbl_counter_alat.pack(side='left', padx=(8, 0))

        btn_refresh = tk.Button(
            top_table,
            text='🔄 Segarkan',
            bg=UI['btn_light'],
            fg=UI['text_dark'],
            font=('Segoe UI', 8, 'bold'),
            relief='solid',
            borderwidth=1,
            padx=8,
            pady=3,
            cursor='hand2',
            command=self.load_recent_alat
        )
        btn_refresh.pack(side='right')

        # Frame Treeview
        tree_frame = tk.Frame(table_card, bg=UI['card_bg'])
        tree_frame.pack(fill='both', expand=True)

        tree_scroll = ttk.Scrollbar(tree_frame)
        tree_scroll.pack(side='right', fill='y')

        columns = ('kode', 'nama', 'stok', 'kondisi')
        self.tree_alat = ttk.Treeview(tree_frame, columns=columns, show='headings', yscrollcommand=tree_scroll.set)
        tree_scroll.config(command=self.tree_alat.yview)

        self.tree_alat.heading('kode', text='Kode')
        self.tree_alat.heading('nama', text='Nama Alat')
        self.tree_alat.heading('stok', text='Stok')
        self.tree_alat.heading('kondisi', text='Kondisi')

        self.tree_alat.column('kode', width=90, anchor='center')
        self.tree_alat.column('nama', width=240, anchor='w')
        self.tree_alat.column('stok', width=60, anchor='center')
        self.tree_alat.column('kondisi', width=110, anchor='center')

        # Zebra striping
        self.tree_alat.tag_configure('odd', background='#ffffff')
        self.tree_alat.tag_configure('even', background='#f8fafc')

        self.tree_alat.pack(fill='both', expand=True)

    def load_categories(self):
        try:
            conn = get_db_connection()
            cur = conn.cursor()
            cur.execute('SELECT id, nama_kategori FROM kategori_alat ORDER BY id ASC')
            rows = cur.fetchall()
            conn.close()
            self.categories = rows
            self.combo_kategori['values'] = [f"{r[0]} - {r[1]}" for r in rows]
            if rows and not self.combo_kategori.get():
                self.combo_kategori.current(0)
        except Exception:
            pass

    def load_recent_alat(self):
        for item in self.tree_alat.get_children():
            self.tree_alat.delete(item)
        total = 0
        try:
            conn = get_db_connection()
            cur = conn.cursor()
            query = "SELECT kode_alat, nama_alat, jumlah_stok, kondisi FROM alat ORDER BY id DESC"
            cur.execute(query)
            rows = cur.fetchall()
            for idx, row in enumerate(rows):
                tag = 'even' if idx % 2 == 0 else 'odd'
                self.tree_alat.insert('', 'end', values=row, tags=(tag,))
                total += 1
            conn.close()
            self.lbl_counter_alat.config(text=f'Total: {total} Alat')
        except Exception:
            self.lbl_counter_alat.config(text='Total: -')

    def pilih_gambar(self):
        filetypes = [('Gambar', '*.jpg;*.jpeg;*.png'), ('Semua File', '*.*')]
        filepath = filedialog.askopenfilename(title='Pilih Foto Alat', filetypes=filetypes)
        if filepath:
            self.selected_image_path = filepath
            nama = os.path.basename(filepath)
            # Potong teks jika terlalu panjang
            disp_name = (nama[:18] + '...') if len(nama) > 20 else nama
            self.lbl_file_name.config(text=disp_name, fg=UI['primary'])

    def simpan_alat(self):
        kode = self.entry_kode.get().strip()
        nama = self.entry_nama.get().strip()
        kat_val = self.combo_kategori.get().strip()
        kondisi = self.combo_kondisi.get().strip() or 'baik'
        stok_val = self.entry_stok.get().strip()

        if not kode or not nama or not kat_val or not stok_val:
            messagebox.showwarning('Validasi', 'Kode, Nama, Kategori, dan Stok wajib diisi.')
            return

        try:
            kat_id = int(kat_val.split(' - ')[0])
            stok_int = int(stok_val)
            if stok_int < 0:
                raise ValueError()
        except ValueError:
            messagebox.showwarning('Validasi', 'Format kategori atau stok tidak valid.')
            return

        rel_img_path = None
        if self.selected_image_path and os.path.exists(self.selected_image_path):
            new_filename = f"{int(time.time())}_{os.path.basename(self.selected_image_path)}"
            dest = IMAGE_DIR / new_filename
            try:
                shutil.copyfile(self.selected_image_path, dest)
                rel_img_path = f"assets/images/alat/{new_filename}"
                olah_gambar.proses_satu_gambar(dest, dest)
            except Exception as e:
                messagebox.showerror('Gagal', f'Gagal memproses gambar: {e}')
                return

        try:
            conn = get_db_connection()
            cur = conn.cursor()
            cur.execute('SELECT id FROM alat WHERE kode_alat = %s', (kode,))
            if cur.fetchone():
                conn.close()
                messagebox.showwarning('Duplikat', f'Kode alat "{kode}" sudah terdaftar.')
                return

            cur.execute(
                'INSERT INTO alat (kode_alat, nama_alat, kategori_id, kondisi, jumlah_stok, gambar_alat) VALUES (%s, %s, %s, %s, %s, %s)',
                (kode, nama, kat_id, kondisi, stok_int, rel_img_path)
            )
            conn.close()

            messagebox.showinfo('Sukses', f'Data alat "{nama}" berhasil disimpan!')
            self.clear_form()
            self.load_recent_alat()
            self.set_status(f'Alat "{nama}" berhasil ditambahkan ke database.')
        except Exception as err:
            messagebox.showerror('Error', f'Kesalahan database: {err}')

    def clear_form(self):
        self.selected_image_path = None
        self.entry_kode.delete(0, tk.END)
        self.entry_nama.delete(0, tk.END)
        self.entry_stok.delete(0, tk.END)
        self.entry_stok.insert(0, '1')
        self.lbl_file_name.config(text='Belum dipilih', fg=UI['text_light'])
        if hasattr(self, 'categories') and self.categories:
            self.combo_kategori.current(0)
        self.combo_kondisi.current(0)

    # ==================== TAB 2: WATERMARK FOTO OTOMATIS ====================
    def setup_tab_gambar(self):
        container = tk.Frame(self.tab_gambar, bg=UI['card_bg'], padx=22, pady=18, highlightbackground=UI['card_border'], highlightthickness=1)
        container.pack(fill='both', expand=True)

        # Header Tab 2
        tk.Label(container, text='Otomasi Watermark & Resize Foto', font=('Segoe UI', 12, 'bold'), bg=UI['card_bg'], fg=UI['text_dark']).pack(anchor='w')
        tk.Label(
            container,
            text='Menstandarkan rasio foto ke persegi (1:1) dan menyematkan logo SMK Brantas serta teks identitas SIPALAB.',
            font=('Segoe UI', 9),
            bg=UI['card_bg'],
            fg=UI['text_muted']
        ).pack(anchor='w', pady=(2, 14))

        # Tombol Aksi
        btn_bar = tk.Frame(container, bg=UI['card_bg'])
        btn_bar.pack(anchor='w', pady=(0, 16))

        btn_batch = tk.Button(
            btn_bar,
            text='⚡ Proses Semua Foto Alat',
            bg=UI['primary'],
            fg='#ffffff',
            font=('Segoe UI', 9, 'bold'),
            relief='flat',
            padx=16,
            pady=7,
            cursor='hand2',
            command=self.jalankan_batch_gambar
        )
        btn_batch.pack(side='left', padx=(0, 10))

        btn_single = tk.Button(
            btn_bar,
            text='📁 Uji 1 Foto...',
            bg=UI['btn_light'],
            fg=UI['text_dark'],
            font=('Segoe UI', 9, 'bold'),
            relief='solid',
            borderwidth=1,
            padx=14,
            pady=6,
            cursor='hand2',
            command=self.uji_satu_gambar
        )
        btn_single.pack(side='left')

        # Kotak Pratinjau Foto
        preview_box = tk.Frame(container, bg='#f8fafc', padx=16, pady=14, relief='solid', borderwidth=1)
        preview_box.pack(fill='both', expand=True)

        self.lbl_tab2_status = tk.Label(
            preview_box,
            text='Status: Siap memproses foto. Silakan pilih tombol aksi di atas.',
            font=('Segoe UI', 9),
            bg='#f8fafc',
            fg=UI['text_muted']
        )
        self.lbl_tab2_status.pack(anchor='w', pady=(0, 10))

        self.lbl_preview_tab2 = tk.Label(
            preview_box,
            text='[ Pratinjau hasil foto akan ditampilkan di sini ]',
            bg='#ffffff',
            fg=UI['text_light'],
            relief='solid',
            borderwidth=1
        )
        self.lbl_preview_tab2.pack(fill='both', expand=True)

    def jalankan_batch_gambar(self):
        self.lbl_tab2_status.config(text='Sedang memproses seluruh foto...', fg='#0284c7')
        self.update()

        sukses, pesan, logs = olah_gambar.proses_seluruh_alat()
        total_ok = sum(1 for _, st, _ in logs if st)
        status_text = f"✅ Selesai: {total_ok} foto berhasil diberi watermark & di-resize!"
        self.lbl_tab2_status.config(text=status_text, fg='#16a34a')
        self.set_status(pesan)

        sample = IMAGE_DIR / 'headset.jpg'
        if not sample.exists():
            files = list(IMAGE_DIR.glob('*.jpg'))
            sample = files[0] if files else None

        if sample and sample.exists():
            self.tampilkan_thumbnail_tab2(sample)

        messagebox.showinfo('Selesai', pesan)

    def uji_satu_gambar(self):
        filepath = filedialog.askopenfilename(title='Pilih Foto', filetypes=[('Gambar', '*.jpg;*.jpeg;*.png')])
        if not filepath:
            return
        try:
            out = olah_gambar.proses_satu_gambar(filepath)
            nama_file = os.path.basename(filepath)
            self.lbl_tab2_status.config(text=f'✅ Berhasil memproses: {nama_file}', fg='#16a34a')
            self.tampilkan_thumbnail_tab2(out)
            messagebox.showinfo('Sukses', f'Foto "{nama_file}" berhasil diberi watermark & di-resize!')
        except Exception as e:
            messagebox.showerror('Error', f'Gagal memproses gambar: {e}')

    def tampilkan_thumbnail_tab2(self, path):
        try:
            img = Image.open(path)
            img.thumbnail((260, 260), Image.Resampling.LANCZOS)
            self.preview_tab2_photo = ImageTk.PhotoImage(img)
            self.lbl_preview_tab2.config(image=self.preview_tab2_photo, text='')
        except Exception:
            pass

    # ==================== TAB 3: GRAFIK & STATISTIK ====================
    def setup_tab_grafik(self):
        container = tk.Frame(self.tab_grafik, bg=UI['card_bg'], padx=16, pady=12, highlightbackground=UI['card_border'], highlightthickness=1)
        container.pack(fill='both', expand=True)

        # Bar Kontrol Atas (Pilihan Grafik & Tombol Aksi)
        toolbar_frame = tk.Frame(container, bg=UI['card_bg'])
        toolbar_frame.pack(fill='x', pady=(0, 10))

        left_selector = tk.Frame(toolbar_frame, bg=UI['card_bg'])
        left_selector.pack(side='left', fill='x', expand=True)

        tk.Label(left_selector, text='Pilih Grafik:', font=('Segoe UI', 9, 'bold'), bg=UI['card_bg'], fg=UI['text_dark']).pack(side='left', padx=(0, 8))

        self.grafik_buttons = {}
        self.active_grafik_key = 'Dashboard Lengkap (Grid 2x2)'

        grafik_btn_items = [
            ('Dashboard Lengkap (Grid 2x2)', '📊 Dashboard (4-in-1)'),
            ('Distribusi Stok per Kategori', '📦 Stok Kategori'),
            ('Kondisi Alat Laboratorium', '🛠️ Kondisi Alat'),
            ('Status Transaksi Peminjaman', '🔄 Status Pinjam'),
            ('Top 5 Alat Sering Dipinjam', '⭐ Top 5 Alat'),
        ]

        for key, label_text in grafik_btn_items:
            is_active = (key == self.active_grafik_key)
            btn = tk.Button(
                left_selector,
                text=label_text,
                font=('Segoe UI', 8, 'bold'),
                relief='flat',
                borderwidth=0,
                bg=UI['primary'] if is_active else '#e2e8f0',
                fg='#ffffff' if is_active else UI['text_dark'],
                padx=11,
                pady=5,
                cursor='hand2',
                command=lambda k=key: self.pilih_grafik_langsung(k)
            )
            btn.pack(side='left', padx=(0, 6))
            self.grafik_buttons[key] = btn

        # Tombol Aksi Kanan
        right_actions = tk.Frame(toolbar_frame, bg=UI['card_bg'])
        right_actions.pack(side='right')

        btn_refresh_grafik = tk.Button(
            right_actions,
            text='🔄 Segarkan',
            bg=UI['btn_light'],
            fg=UI['text_dark'],
            font=('Segoe UI', 8, 'bold'),
            relief='solid',
            borderwidth=1,
            padx=8,
            pady=3,
            cursor='hand2',
            command=self.render_grafik
        )
        btn_refresh_grafik.pack(side='left', padx=(0, 6))

        btn_save_grafik = tk.Button(
            right_actions,
            text='💾 Simpan PNG',
            bg=UI['primary'],
            fg='#ffffff',
            font=('Segoe UI', 8, 'bold'),
            relief='flat',
            padx=10,
            pady=3,
            cursor='hand2',
            command=self.simpan_grafik_aktif
        )
        btn_save_grafik.pack(side='left', padx=(0, 6))

        btn_popup_grafik = tk.Button(
            right_actions,
            text='🗗 Jendela Pop-up',
            bg=UI['btn_light'],
            fg=UI['text_muted'],
            font=('Segoe UI', 8),
            relief='solid',
            borderwidth=1,
            padx=8,
            pady=3,
            cursor='hand2',
            command=self.buka_jendela_grafik_eksternal
        )
        btn_popup_grafik.pack(side='left')

        # Frame Canvas Matplotlib
        self.chart_frame = tk.Frame(container, bg=UI['card_bg'])
        self.chart_frame.pack(fill='both', expand=True)

        self.grafik_fig = Figure(figsize=(8.5, 4.8), dpi=100, facecolor='#ffffff')
        self.canvas_grafik = FigureCanvasTkAgg(self.grafik_fig, master=self.chart_frame)
        self.canvas_grafik.get_tk_widget().pack(fill='both', expand=True)

    def pilih_grafik_langsung(self, key):
        self.active_grafik_key = key
        for k, btn in self.grafik_buttons.items():
            if k == key:
                btn.config(bg=UI['primary'], fg='#ffffff')
            else:
                btn.config(bg='#e2e8f0', fg=UI['text_dark'])
        self.render_grafik()

    def render_grafik(self):
        self.grafik_fig.clf()
        pilihan = getattr(self, 'active_grafik_key', 'Dashboard Lengkap (Grid 2x2)')

        if pilihan == 'Dashboard Lengkap (Grid 2x2)':
            axes = self.grafik_fig.subplots(2, 2)
            grafik.atur_tampilan_figure(self.grafik_fig)
            self.grafik_fig.suptitle(
                'SIPALAB - Ringkasan Visual Data Laboratorium\nSMK Brantas Karangkates',
                fontsize=11, fontweight='bold', color=grafik.COLORS['primary'], y=0.98
            )
            grafik.plot_stok_kategori(axes[0, 0])
            grafik.plot_kondisi_alat(axes[0, 1])
            grafik.plot_status_peminjaman(axes[1, 0])
            grafik.plot_top_alat(axes[1, 1])
            self.grafik_fig.tight_layout(rect=[0.02, 0.02, 0.98, 0.92])
        elif pilihan == 'Distribusi Stok per Kategori':
            ax = self.grafik_fig.add_subplot(111)
            grafik.atur_tampilan_figure(self.grafik_fig)
            grafik.plot_stok_kategori(ax)
            self.grafik_fig.tight_layout()
        elif pilihan == 'Kondisi Alat Laboratorium':
            ax = self.grafik_fig.add_subplot(111)
            grafik.atur_tampilan_figure(self.grafik_fig)
            grafik.plot_kondisi_alat(ax)
            self.grafik_fig.tight_layout()
        elif pilihan == 'Status Transaksi Peminjaman':
            ax = self.grafik_fig.add_subplot(111)
            grafik.atur_tampilan_figure(self.grafik_fig)
            grafik.plot_status_peminjaman(ax)
            self.grafik_fig.tight_layout()
        elif pilihan == 'Top 5 Alat Sering Dipinjam':
            ax = self.grafik_fig.add_subplot(111)
            grafik.atur_tampilan_figure(self.grafik_fig)
            grafik.plot_top_alat(ax)
            self.grafik_fig.tight_layout()

        self.canvas_grafik.draw()
        self.grafik_sudah_dimuat = True
        self.set_status(f'Grafik "{pilihan}" berhasil dimuat.')

    def simpan_grafik_aktif(self):
        pilihan = getattr(self, 'active_grafik_key', 'Dashboard Lengkap (Grid 2x2)')
        nama_file_default = f"{pilihan.lower().replace(' ', '_').replace('(', '').replace(')', '').replace(':', '')}.png"
        filepath = filedialog.asksaveasfilename(
            title='Simpan Gambar Grafik',
            initialdir=str(grafik.OUTPUT_DIR),
            initialfile=nama_file_default,
            filetypes=[('PNG Image', '*.png'), ('JPEG Image', '*.jpg'), ('PDF Document', '*.pdf')]
        )
        if filepath:
            try:
                self.grafik_fig.savefig(filepath, dpi=300, bbox_inches='tight', facecolor=self.grafik_fig.get_facecolor())
                messagebox.showinfo('Sukses', f'Grafik berhasil disimpan ke:\n{filepath}')
                self.set_status('Grafik berhasil disimpan.')
            except Exception as e:
                messagebox.showerror('Error', f'Gagal menyimpan grafik: {e}')

    def buka_jendela_grafik_eksternal(self):
        pilihan = getattr(self, 'active_grafik_key', 'Dashboard Lengkap (Grid 2x2)')
        if pilihan == 'Dashboard Lengkap (Grid 2x2)':
            grafik.tampilkan_dashboard()
        elif pilihan == 'Distribusi Stok per Kategori':
            grafik.tampilkan_grafik_kategori()
        elif pilihan == 'Kondisi Alat Laboratorium':
            grafik.tampilkan_grafik_kondisi()
        elif pilihan == 'Status Transaksi Peminjaman':
            grafik.tampilkan_grafik_status()
        elif pilihan == 'Top 5 Alat Sering Dipinjam':
            grafik.tampilkan_grafik_top_alat()

    # ==================== FOOTER STATUS BAR ====================
    def create_footer(self):
        footer = tk.Frame(self, bg=UI['card_bg'], padx=16, pady=6, highlightbackground=UI['card_border'], highlightthickness=1)
        footer.pack(fill='x', side='bottom')

        self.lbl_status_msg = tk.Label(footer, text='Status: Siap', font=('Segoe UI', 8), bg=UI['card_bg'], fg=UI['text_muted'])
        self.lbl_status_msg.pack(side='left')

        lbl_school = tk.Label(footer, text='SMK Brantas Karangkates • Rekayasa Perangkat Lunak', font=('Segoe UI', 8), bg=UI['card_bg'], fg=UI['text_light'])
        lbl_school.pack(side='right')

    def set_status(self, msg):
        self.lbl_status_msg.config(text=f"Status: {msg}")


if __name__ == '__main__':
    app = SipalabApp()
    app.mainloop()
