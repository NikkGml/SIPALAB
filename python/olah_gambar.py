"""
Modul Pemroses & Resize Gambar Otomatis untuk Aset Proyek SIPALAB
Mendukung:
1. Mode Resize Persegi 1:1 (Smart Square 800x800) agar foto pas sempurna di kotakan menu tabel web.
2. Mode Kanvas Persegi Bersih (Canvas Square dengan padding).
3. Mode Proporsional Asli (Fit).
4. Watermark logo sekolah (SMK Brantas Karangkates) ukuran diperbesar (44px), teks ringkas 'SIPALAB', warna oranye-navy.
"""

from pathlib import Path
from PIL import Image, ImageDraw, ImageFont, ImageOps

BASE_DIR = Path(__file__).resolve().parent.parent
DEFAULT_ALAT_DIR = BASE_DIR / 'assets' / 'images' / 'alat'
DEFAULT_RAW_DIR = BASE_DIR / 'assets' / 'images' / 'alat_raw'
LOGO_PATH = BASE_DIR / 'assets' / 'images' / 'logo_smk_brantas.png'


def get_font(size=16, bold=True):
    fonts = ['segoeuib.ttf' if bold else 'segoeui.ttf', 'arialbd.ttf' if bold else 'arial.ttf']
    for f in fonts:
        try:
            return ImageFont.truetype(f'C:/Windows/Fonts/{f}', size)
        except Exception:
            continue
    return ImageFont.load_default()


def proses_satu_gambar(
    input_path,
    output_path=None,
    target_size=(800, 800),
    mode='smart_square',
    watermark_text="SIPALAB"
):
    input_path = Path(input_path)
    if output_path is None:
        output_path = input_path
    else:
        output_path = Path(output_path)

    image = Image.open(input_path).convert('RGB')
    tw, th = target_size

    # 1. Penanganan Mode Resize
    if mode == 'smart_square':
        # Crop cerdas ke rasio 1:1 berpusat pada objek alat
        base_img = ImageOps.fit(image, (tw, th), Image.Resampling.LANCZOS, centering=(0.5, 0.45)).convert('RGBA')
    elif mode == 'canvas_square':
        # Taruh di tengah kanvas putih persegi 1:1
        base_img = Image.new('RGBA', (tw, th), (255, 255, 255, 255))
        copy_img = image.copy()
        copy_img.thumbnail((tw - 40, th - 40), Image.Resampling.LANCZOS)
        px = (tw - copy_img.width) // 2
        py = (th - copy_img.height) // 2
        base_img.paste(copy_img.convert('RGBA'), (px, py))
    else:
        # Proporsional asli (fit)
        image.thumbnail((tw, th), Image.Resampling.LANCZOS)
        base_img = image.convert('RGBA')

    # 2. Pembuatan Watermark Badge (Logo Sekolah Diperbesar + Teks Jelas)
    cur_w, cur_h = base_img.size
    overlay = Image.new('RGBA', (cur_w, cur_h), (255, 255, 255, 0))
    draw = ImageDraw.Draw(overlay)

    font_main = get_font(26, bold=True)
    font_sub = get_font(12, bold=True)
    sub_text = "SMK BRANTAS"

    w_main = int(draw.textlength(watermark_text, font=font_main))
    w_sub = int(draw.textlength(sub_text, font=font_sub))
    text_w = max(w_main, w_sub)

    logo_img = None
    logo_size = 74  # Ukuran logo diperbesar agar sangat jelas terlihat
    if LOGO_PATH.exists():
        try:
            logo_img = Image.open(LOGO_PATH).convert('RGBA')
            logo_img = logo_img.resize((logo_size, logo_size), Image.Resampling.LANCZOS)
        except Exception:
            logo_img = None

    margin = 22
    pad_x = 18
    gap = 14 if logo_img else 0
    logo_w = logo_size if logo_img else 0
    bh = 94
    bw = (pad_x * 2) + logo_w + gap + text_w

    bx1 = cur_w - margin
    by1 = cur_h - margin
    bx0 = bx1 - bw
    by0 = by1 - bh

    # Efek bayangan halus (drop shadow)
    draw.rounded_rectangle([bx0 + 2, by0 + 2, bx1 + 2, by1 + 2], radius=15, fill=(0, 0, 0, 90))

    # Warna badge bertema SMK Brantas Karangkates: Dark Navy + Border Oranye Tebal
    bg_color = (15, 23, 42, 238)
    border_color = (241, 144, 35, 255)

    draw.rounded_rectangle([bx0, by0, bx1, by1], radius=15, fill=bg_color, outline=border_color, width=3)

    # Tempel Logo Sekolah
    text_x = bx0 + pad_x
    if logo_img:
        logo_y = by0 + (bh - logo_size) // 2
        overlay.paste(logo_img, (bx0 + pad_x, logo_y), logo_img)
        text_x += logo_w + gap

    # Gambar Teks Watermark (Judul & Subjudul Sekolah)
    draw.text((text_x, by0 + 17), watermark_text, fill=(255, 255, 255, 255), font=font_main)
    draw.text((text_x, by0 + 54), sub_text, fill=(241, 144, 35, 255), font=font_sub)

    final_image = Image.alpha_composite(base_img, overlay).convert('RGB')
    output_path.parent.mkdir(parents=True, exist_ok=True)
    final_image.save(output_path, 'JPEG', quality=95, optimize=True)

    return output_path


def proses_seluruh_alat(mode='smart_square', target_size=(800, 800), watermark_text="SIPALAB"):
    # Gunakan raw folder sebagai sumber bersih agar watermark tidak bertumpuk
    source_dir = Path(DEFAULT_RAW_DIR if DEFAULT_RAW_DIR.exists() and list(DEFAULT_RAW_DIR.glob('*.*')) else DEFAULT_ALAT_DIR)
    output_folder = Path(DEFAULT_ALAT_DIR)

    if not source_dir.exists():
        return False, f"Folder sumber {source_dir} tidak ditemukan.", []

    supported_exts = {'.jpg', '.jpeg', '.png'}
    image_files = [f for f in source_dir.iterdir() if f.is_file() and f.suffix.lower() in supported_exts]

    if not image_files:
        return True, "Tidak ada file gambar alat di folder tersebut.", []

    hasil = []
    for img_file in image_files:
        try:
            out_file = output_folder / f"{img_file.stem}.jpg"
            proses_satu_gambar(
                img_file,
                out_file,
                target_size=target_size,
                mode=mode,
                watermark_text=watermark_text
            )
            hasil.append((img_file.name, True, f"Sukses ({mode}, {target_size[0]}x{target_size[1]})"))
        except Exception as e:
            hasil.append((img_file.name, False, str(e)))

    total_sukses = sum(1 for h in hasil if h[1])
    return True, f"Selesai: {total_sukses} dari {len(image_files)} foto alat berhasil di-resize ({mode}) dan diberi watermark.", hasil


if __name__ == '__main__':
    print("=== Memproses Batch Resize Persegi & Watermark SIPALAB ===")
    sukses, pesan, logs = proses_seluruh_alat()
    print(pesan)
    for name, status, ket in logs:
        print(f" - [{ 'OK' if status else 'GAGAL' }] {name}: {ket}")
