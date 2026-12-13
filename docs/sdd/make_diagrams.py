"""Membuat diagram use case dan wireframe untuk dokumen SDD Kos Patra."""

from __future__ import annotations

from pathlib import Path
from textwrap import wrap

from PIL import Image, ImageDraw, ImageFont

BASE = Path(__file__).resolve().parent
OUT = BASE / "diagrams"
OUT.mkdir(exist_ok=True)

FONT_REG = r"C:\Windows\Fonts\arial.ttf"
FONT_BOLD = r"C:\Windows\Fonts\arialbd.ttf"

INK = "#1F2937"
MUTED = "#6B7280"
LINE = "#9CA3AF"
PAPER = "#FFFFFF"
PANEL = "#F3F4F6"
NAVY = "#1F3A5F"
GREEN = "#2F7D4F"
AMBER = "#B7791F"
RED = "#B23A3A"
BLUE = "#3B6E9E"


def font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont:
    return ImageFont.truetype(FONT_BOLD if bold else FONT_REG, size)


def text(draw, xy, value, size=36, bold=False, fill=INK, anchor="la"):
    draw.text(xy, value, font=font(size, bold), fill=fill, anchor=anchor)


def wrap_text(draw, value, size, max_width, bold=False):
    fnt = font(size, bold)
    words = value.split()
    lines, current = [], ""
    for word in words:
        candidate = f"{current} {word}".strip()
        if draw.textlength(candidate, font=fnt) <= max_width or not current:
            current = candidate
        else:
            lines.append(current)
            current = word
    if current:
        lines.append(current)
    return lines


def multiline_center(draw, cx, cy, value, size, max_width, bold=False, fill=INK, line_gap=6):
    lines = wrap_text(draw, value, size, max_width, bold)
    fnt = font(size, bold)
    heights = [draw.textbbox((0, 0), line, font=fnt)[3] for line in lines]
    total = sum(heights) + line_gap * (len(lines) - 1)
    y = cy - total / 2
    for line, height in zip(lines, heights):
        draw.text((cx, y + height / 2), line, font=fnt, fill=fill, anchor="mm")
        y += height + line_gap


def box(draw, xy, fill=PANEL, outline=LINE, width=3, radius=12):
    draw.rounded_rectangle(xy, radius=radius, fill=fill, outline=outline, width=width)


def label(draw, xy, value, size=34, bold=False, fill=INK, padding=12, anchor="lt"):
    x, y = xy
    fnt = font(size, bold)
    bbox = draw.textbbox((0, 0), value, font=fnt)
    w, h = bbox[2] - bbox[0], bbox[3] - bbox[1]
    if anchor == "lt":
        draw.text((x + padding, y + padding), value, font=fnt, fill=fill)
        return (x, y, x + w + padding * 2, y + h + padding * 2)
    draw.text((x, y), value, font=fnt, fill=fill, anchor=anchor)
    return (x - w / 2, y - h / 2, x + w / 2, y + h / 2)


def chip(draw, x, y, value, size=30, fill="#E5E7EB", outline="#D1D5DB", fg=INK):
    fnt = font(size)
    bbox = draw.textbbox((0, 0), value, font=fnt)
    w, h = bbox[2] - bbox[0], bbox[3] - bbox[1]
    box(draw, (x, y, x + w + 38, y + h + 22), fill=fill, outline=outline, radius=18, width=2)
    draw.text((x + 19, y + 11), value, font=fnt, fill=fg)
    return x + w + 38


def cross_image(draw, xy, caption="FOTO", fill="#ECEEF1"):
    x0, y0, x1, y1 = xy
    draw.rectangle(xy, fill=fill, outline=LINE, width=3)
    draw.line((x0, y0, x1, y1), fill="#D5D9DF", width=3)
    draw.line((x0, y1, x1, y0), fill="#D5D9DF", width=3)
    text(draw, ((x0 + x1) / 2, (y0 + y1) / 2), caption, size=32, fill=MUTED, anchor="mm")


def arrow(draw, start, end, fill=LINE, width=3):
    draw.line((start, end), fill=fill, width=width)
    import math

    angle = math.atan2(end[1] - start[1], end[0] - start[0])
    size = 12
    left = (end[0] - size * math.cos(angle - 0.5), end[1] - size * math.sin(angle - 0.5))
    right = (end[0] - size * math.cos(angle + 0.5), end[1] - size * math.sin(angle + 0.5))
    draw.polygon([end, left, right], fill=fill)


# ---------------------------------------------------------------------------
# Use case diagram
# ---------------------------------------------------------------------------
def draw_actor(draw, x, y, name):
    head_r = 17
    draw.ellipse((x - head_r, y, x + head_r, y + 2 * head_r), outline=INK, width=3, fill=PAPER)
    draw.line((x, y + 2 * head_r, x, y + 76), fill=INK, width=3)
    draw.line((x - 27, y + 42, x + 27, y + 42), fill=INK, width=3)
    draw.line((x, y + 76, x - 24, y + 108), fill=INK, width=3)
    draw.line((x, y + 76, x + 24, y + 108), fill=INK, width=3)
    text(draw, (x, y + 132), name, size=34, bold=True, fill=INK, anchor="ma")


def make_usecase():
    W, H = 2320, 1620
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)

    columns = [
        (610, "Publik & Akun", "#EAF2FB", "#3B6E9E", [
            "Melihat informasi & daftar kamar",
            "Mengajukan jadwal survei",
            "Registrasi & login",
        ], "Pengunjung"),
        (1230, "Layanan Penyewa", "#EAF7EE", "#2F7D4F", [
            "Mengelola profil & identitas",
            "Memesan kamar",
            "Melihat status sewa",
            "Melihat tagihan & jatuh tempo",
            "Mengatur WiFi bulanan",
            "Mengunggah bukti pembayaran",
            "Melihat & mengunduh kuitansi",
        ], "Penyewa"),
        (1850, "Panel Admin", "#FDF3E7", "#A86B24", [
            "Verifikasi pemesanan",
            "Menandai pembayaran lunas",
            "Mengelola kamar & penghuni",
            "Memantau tunggakan",
            "Mengelola survei",
            "Memindai QR kuitansi",
        ], "Admin"),
    ]

    # Boundary sistem dengan header
    box(d, (60, 268, 2260, 1570), fill=PAPER, outline=NAVY, width=4, radius=0)

    ellipse_w, ellipse_h = 430, 116
    first_y, gap = 500, 152

    for cx, group, fill, border, items, actor in columns:
        bus_x = cx - ellipse_w / 2 - 48
        draw_actor(d, bus_x, 56, actor)

        # Label kelompok use case
        chip_w = d.textlength(group, font=font(28, True)) + 58
        box(d, (cx - chip_w / 2, 380, cx + chip_w / 2, 436),
            fill=PAPER, outline=border, radius=22, width=3)
        text(d, (cx, 408), group, size=28, bold=True, fill=border, anchor="mm")

        last_y = first_y + (len(items) - 1) * gap

        # Bus asosiasi aktor -> seluruh use case pada kolom
        d.line((bus_x, 234, bus_x, last_y), fill="#64748B", width=3)

        for i, item in enumerate(items):
            cy = first_y + i * gap
            d.line((bus_x, cy, cx - ellipse_w / 2, cy), fill="#64748B", width=3)
            d.ellipse(
                (cx - ellipse_w / 2, cy - ellipse_h / 2, cx + ellipse_w / 2, cy + ellipse_h / 2),
                fill=fill, outline=border, width=3,
            )
            multiline_center(d, cx, cy, item, 31, ellipse_w - 56, bold=False, fill=INK)

    # Header ditutup terakhir agar bus tampak masuk ke dalam sistem
    d.rectangle((60, 268, 2260, 372), fill=NAVY)
    d.rectangle((60, 268, 2260, 372), outline=NAVY, width=4)
    text(d, (1160, 320), "Sistem Informasi Pengelolaan Kos Patra", size=36, bold=True,
         fill=PAPER, anchor="mm")

    im.save(OUT / "usecase_diagram.png", dpi=(300, 300))


# ---------------------------------------------------------------------------
# Wireframe helpers
# ---------------------------------------------------------------------------
def nav_bar(d, active="Beranda", admin=False):
    d.rectangle((0, 0, 2000, 110), fill=PAPER)
    d.line((0, 110, 2000, 110), fill=LINE, width=2)
    box(d, (60, 30, 290, 80), fill=NAVY, outline=NAVY, radius=10)
    text(d, (175, 55), "KOS PATRA", size=30, bold=True, fill=PAPER, anchor="mm")

    if admin:
        text(d, (330, 55), "Panel Administrasi", size=30, fill=MUTED, anchor="lm")
        box(d, (1740, 28, 1940, 82), fill=PANEL, outline=LINE, radius=28)
        text(d, (1840, 55), "Admin ▾", size=27, fill=INK, anchor="mm")
        return

    menus = ["Beranda", "Kamar", "Bantuan", "Tentang"]
    x = 380
    for menu in menus:
        color = NAVY if menu == active else MUTED
        bold = menu == active
        text(d, (x, 55), menu, size=29, bold=bold, fill=color, anchor="lm")
        if bold:
            d.line((x, 78, x + d.textlength(menu, font=font(29, True)), 78), fill=NAVY, width=3)
        x += d.textlength(menu, font=font(29, bold)) + 70
    box(d, (1730, 26, 1940, 84), fill=NAVY, outline=NAVY, radius=12)
    text(d, (1835, 55), "Masuk", size=29, bold=True, fill=PAPER, anchor="mm")


def footer(d):
    d.line((0, 1230, 2000, 1230), fill=LINE, width=2)
    text(d, (80, 1270), "Kos Patra · Cijoho, Kuningan", size=25, fill=MUTED)
    text(d, (1920, 1270), "Beranda · Kamar · Bantuan", size=25, fill=MUTED, anchor="ra")


def stat_card(d, xy, title, value, caption, accent=NAVY):
    x0, y0, x1, y1 = xy
    box(d, xy, fill=PAPER, outline="#D1D5DB", radius=14, width=2)
    d.rectangle((x0, y0, x0 + 8, y1), fill=accent, outline=accent)
    text(d, (x0 + 32, y0 + 24), title, size=26, fill=MUTED)
    text(d, (x0 + 32, y0 + 68), value, size=46, bold=True, fill=INK)
    text(d, (x0 + 32, y0 + 132), caption, size=24, fill=MUTED)


def make_beranda():
    W, H = 2000, 1350
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)
    nav_bar(d, "Beranda")

    # Hero
    def fit_size(value, start, minimum, max_width):
        size = start
        while size > minimum and d.textlength(value, font=font(size, True)) > max_width:
            size -= 2
        return size

    title_size = fit_size("Dekat Kampus Kuningan", 52, 36, 640)
    text(d, (80, 170), "Kos Nyaman,", size=title_size, bold=True, fill=NAVY)
    text(d, (80, 170 + title_size + 14), "Dekat Kampus Kuningan", size=title_size,
         bold=True, fill=NAVY)

    sub_top = 170 + 2 * title_size + 48
    y = sub_top
    for line in wrap_text(
        d, "Kamar bersih, fasilitas lengkap, dan lingkungan aman untuk mahasiswa dan pekerja.",
        27, 620,
    ):
        text(d, (80, y), line, size=27, fill=MUTED)
        y += 40

    btn_y = max(y + 28, 442)
    box(d, (80, btn_y, 330, btn_y + 70), fill=NAVY, outline=NAVY, radius=12)
    text(d, (205, btn_y + 35), "Lihat Kamar", size=30, bold=True, fill=PAPER, anchor="mm")
    box(d, (355, btn_y, 585, btn_y + 70), fill=PAPER, outline=NAVY, radius=12)
    text(d, (470, btn_y + 35), "Jadwal Survei", size=28, bold=True, fill=NAVY, anchor="mm")
    cross_image(d, (780, 160, 1920, 545), "FOTO KOS / HERO")

    # Facilities
    text(d, (80, 620), "Fasilitas Utama", size=34, bold=True, fill=INK)
    facilities = ["Parkir Luas", "Keamanan 24/7", "Kantin", "Musala"]
    for i, name in enumerate(facilities):
        x0 = 80 + i * 470
        box(d, (x0, 680, x0 + 430, 810), fill=PANEL, outline="#D1D5DB", radius=14, width=2)
        d.ellipse((x0 + 30, 715, x0 + 90, 775), outline=NAVY, width=3, fill=PAPER)
        text(d, (x0 + 115, 745), name, size=27, bold=True, fill=INK, anchor="lm")

    # Room preview
    text(d, (80, 870), "Kamar Tersedia", size=34, bold=True, fill=INK)
    for i in range(3):
        x0 = 80 + i * 620
        box(d, (x0, 930, x0 + 580, 1190), fill=PAPER, outline="#D1D5DB", radius=14, width=2)
        cross_image(d, (x0 + 15, 945, x0 + 565, 1080), "FOTO KAMAR")
        text(d, (x0 + 24, 1095), f"Kamar P-{12 + i}", size=27, bold=True, fill=INK)
        text(d, (x0 + 24, 1135), "Rp450.000 / bulan", size=26, fill=NAVY)
        box(d, (x0 + 420, 1128, x0 + 560, 1174), fill="#EAF7EE", outline=GREEN, radius=10, width=2)
        text(d, (x0 + 490, 1151), "Tersedia", size=23, bold=True, fill=GREEN, anchor="mm")

    footer(d)
    im.save(OUT / "wireframe_beranda.png", dpi=(300, 300))


def make_detail_pemesanan():
    W, H = 2000, 1400
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)
    nav_bar(d, "Kamar")

    text(d, (80, 145), "Beranda  /  Kamar  /  Detail Kamar", size=25, fill=MUTED)
    text(d, (80, 195), "Detail & Pemesanan Kamar", size=40, bold=True, fill=INK)

    # Gallery
    cross_image(d, (80, 265, 980, 760), "FOTO UTAMA KAMAR")
    for i in range(3):
        x0 = 80 + i * 305
        cross_image(d, (x0, 780, x0 + 285, 910), f"FOTO {i + 1}")

    # Right panel
    box(d, (1080, 265, 1920, 1240), fill=PANEL, outline="#D1D5DB", radius=16, width=2)
    text(d, (1115, 300), "Kamar P-67", size=38, bold=True, fill=INK)
    text(d, (1115, 355), "Gedung Putra · Lantai 2", size=26, fill=MUTED)
    text(d, (1115, 410), "Rp450.000", size=44, bold=True, fill=NAVY)
    text(d, (1115, 468), "per bulan", size=26, fill=MUTED)
    box(d, (1715, 405, 1880, 455), fill="#EAF7EE", outline=GREEN, radius=12, width=2)
    text(d, (1798, 430), "TERSEDIA", size=23, bold=True, fill=GREEN, anchor="mm")

    text(d, (1115, 515), "Fasilitas", size=27, bold=True, fill=INK)
    chips = ["Kasur", "Lemari", "Meja", "Kamar Mandi Dalam", "WiFi"]
    x, y = 1115, 555
    for item in chips:
        width = d.textlength(item, font=font(23)) + 34
        if x + width > 1880:
            x, y = 1115, y + 52
        box(d, (x, y, x + width, y + 42), fill=PAPER, outline="#D1D5DB", radius=12, width=2)
        text(d, (x + 17, y + 21), item, size=23, fill=INK, anchor="lm")
        x += width + 12

    text(d, (1115, 665), "Aturan Jenis Kelamin: Putra", size=25, fill=INK)

    fields = [
        ("Tanggal mulai", "2026-12-24"),
        ("Lama sewa", "1 bulan"),
        ("Metode bayar", "Transfer Bank"),
    ]
    y = 720
    for name, value in fields:
        text(d, (1115, y), name, size=24, fill=MUTED)
        box(d, (1115, y + 32, 1880, y + 86), fill=PAPER, outline=LINE, radius=10, width=2)
        text(d, (1135, y + 59), value, size=25, fill=INK, anchor="lm")
        y += 108

    # WiFi toggle
    text(d, (1115, 1045), "Layanan WiFi (Rp30.000/bulan)", size=24, fill=INK)
    box(d, (1790, 1035, 1880, 1075), fill=GREEN, outline=GREEN, radius=20, width=2)
    d.ellipse((1838, 1039, 1876, 1071), fill=PAPER)
    text(d, (1830, 1055), "Aktif", size=20, fill=GREEN, anchor="rm")

    # Upload + CTA
    box(d, (1115, 1095, 1880, 1165), fill="#EEF2F7", outline=LINE, radius=10, width=2)
    text(d, (1497, 1130), "Unggah bukti pembayaran (JPG/PNG/PDF, maks. 5 MB)",
         size=21, fill=MUTED, anchor="mm")
    box(d, (1115, 1185, 1880, 1235), fill=NAVY, outline=NAVY, radius=12)
    text(d, (1497, 1210), "Ajukan Pemesanan", size=27, bold=True, fill=PAPER, anchor="mm")

    text(d, (80, 960), "Catatan", size=28, bold=True, fill=INK)
    text(d, (80, 1005), "Pemesanan hanya dapat dilakukan setelah profil dan", size=24, fill=MUTED)
    text(d, (80, 1042), "identitas Anda lengkap. Sistem akan mengunci kamar", size=24, fill=MUTED)
    text(d, (80, 1079), "sementara sampai admin memverifikasi pembayaran.", size=24, fill=MUTED)
    footer(d)
    im.save(OUT / "wireframe_detail_pemesanan.png", dpi=(300, 300))


def make_tagihan():
    W, H = 2000, 1400
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)
    nav_bar(d, active="")

    text(d, (80, 150), "Tagihan Saya", size=42, bold=True, fill=INK)
    text(d, (80, 210), "Pantau jatuh tempo, pilih WiFi, dan unggah bukti pembayaran.",
         size=27, fill=MUTED)

    # Summary banner
    box(d, (80, 265, 1920, 345), fill="#FFF8E7", outline="#E2C68B", radius=12, width=2)
    text(d, (110, 305), "Tagihan aktif berikutnya jatuh tempo pada 24 Desember 2026 pukul 23.59 WIB.",
         size=26, bold=True, fill="#7A5412", anchor="lm")
    text(d, (1890, 305), "Tanpa denda & pemblokiran", size=24, fill="#7A5412", anchor="rm")

    # Main billing card
    box(d, (80, 385, 1250, 1010), fill=PAPER, outline="#D1D5DB", radius=16, width=2)
    text(d, (115, 420), "Periode Desember 2026", size=36, bold=True, fill=INK)
    box(d, (1000, 410, 1215, 462), fill="#FFF8E7", outline=AMBER, radius=12, width=2)
    text(d, (1107, 436), "AKAN DATANG", size=22, bold=True, fill=AMBER, anchor="mm")
    text(d, (115, 485), "Sisa waktu pembayaran", size=25, fill=MUTED)
    text(d, (115, 525), "15 hari lagi", size=34, bold=True, fill=INK)

    text(d, (115, 605), "Rincian tagihan", size=27, bold=True, fill=INK)
    rows = [("Sewa kamar", "Rp450.000"), ("Layanan WiFi", "Rp30.000")]
    y = 650
    for name, amount in rows:
        text(d, (115, y), name, size=26, fill=INK)
        text(d, (1210, y), amount, size=26, fill=INK, anchor="ra")
        d.line((115, y + 42, 1210, y + 42), fill="#E5E7EB", width=2)
        y += 62
    text(d, (115, y + 6), "Total tagihan", size=29, bold=True, fill=INK)
    text(d, (1210, y + 6), "Rp480.000", size=34, bold=True, fill=NAVY, anchor="ra")

    # WiFi toggle
    text(d, (115, 855), "WiFi bulan ini", size=25, fill=INK)
    box(d, (1000, 845, 1090, 885), fill=GREEN, outline=GREEN, radius=20, width=2)
    d.ellipse((1048, 849, 1086, 881), fill=PAPER)
    text(d, (1160, 865), "Aktif", size=23, fill=GREEN, anchor="lm")

    box(d, (115, 925, 1215, 985), fill=NAVY, outline=NAVY, radius=12)
    text(d, (665, 955), "Unggah Bukti Pembayaran", size=27, bold=True, fill=PAPER, anchor="mm")

    # History
    box(d, (1290, 385, 1920, 1010), fill=PAPER, outline="#D1D5DB", radius=16, width=2)
    text(d, (1325, 420), "Riwayat Tagihan", size=32, bold=True, fill=INK)
    headers = ["Periode", "Total", "Status"]
    for i, head in enumerate(headers):
        text(d, (1325 + i * 195, 475), head, size=22, bold=True, fill=MUTED)
    history = [
        ("Des 2026", "Rp480.000", "Aktif", AMBER),
        ("Nov 2026", "Rp480.000", "Lunas", GREEN),
        ("Okt 2026", "Rp450.000", "Lunas", GREEN),
    ]
    y = 520
    for period, total, status, color in history:
        d.line((1325, y - 18, 1885, y - 18), fill="#E5E7EB", width=2)
        text(d, (1325, y), period, size=23, fill=INK)
        text(d, (1515, y), total, size=23, fill=INK)
        box(d, (1705, y - 6, 1865, y + 34), fill="#F3F4F6", outline=color, radius=10, width=2)
        text(d, (1785, y + 14), status, size=21, bold=True, fill=color, anchor="mm")
        y += 62
    text(d, (1325, 720), "Kuitansi dan PDF tersedia pada", size=23, fill=MUTED)
    text(d, (1325, 755), "setiap baris pembayaran yang lunas.", size=23, fill=MUTED)

    # Notes
    box(d, (80, 1040, 1920, 1210), fill=PANEL, outline="#D1D5DB", radius=14, width=2)
    text(d, (110, 1070), "Ketentuan pembayaran", size=27, bold=True, fill=INK)
    text(d, (110, 1114), "Satu tagihan terbuka pada satu waktu · WiFi dapat diubah sebelum bukti diunggah",
         size=24, fill=MUTED)
    text(d, (110, 1154), "Jatuh tempo mengikuti tanggal masuk · Keterlambatan tidak memblokir akun",
         size=24, fill=MUTED)

    footer(d)
    im.save(OUT / "wireframe_tagihan.png", dpi=(300, 300))


def make_admin_dashboard():
    W, H = 2000, 1300
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)

    # Sidebar
    d.rectangle((0, 0, 360, H), fill=NAVY)
    text(d, (40, 45), "KOS PATRA", size=30, bold=True, fill=PAPER)
    text(d, (40, 85), "Panel Admin", size=22, fill="#CBD5E1")
    menu = ["Dashboard", "Kamar", "Penghuni", "Pemesanan", "Pembayaran",
            "Tagihan", "Survei", "Scan QR", "Pengaturan"]
    y = 155
    for i, item in enumerate(menu):
        active = i == 0
        if active:
            d.rectangle((20, y - 22, 340, y + 34), fill="#2E5077")
        text(d, (44, y), item, size=25, bold=active, fill=PAPER if active else "#CBD5E1", anchor="lm")
        y += 78

    # Top bar
    d.rectangle((360, 0, W, 100), fill=PAPER)
    d.line((360, 100, W, 100), fill=LINE, width=2)
    text(d, (400, 50), "Dashboard", size=36, bold=True, fill=INK, anchor="lm")
    text(d, (1765, 50), "Admin", size=26, fill=INK, anchor="rm")
    d.ellipse((1800, 24, 1852, 76), fill=PANEL, outline=LINE, width=2)

    # Stats
    stats = [
        ("Kamar tersedia", "12", "dari 48 kamar", GREEN),
        ("Penghuni aktif", "30", "tersebar di 3 gedung", NAVY),
        ("Pendapatan lunas", "Rp14,4 jt", "Desember 2026", BLUE),
        ("Total tunggakan", "Rp1,8 jt", "4 tagihan terlambat", RED),
    ]
    for i, (title, value, caption, accent) in enumerate(stats):
        x0 = 400 + i * 390
        stat_card(d, (x0, 135, x0 + 350, 300), title, value, caption, accent)

    # Chart
    box(d, (400, 335, 1240, 720), fill=PAPER, outline="#D1D5DB", radius=14, width=2)
    text(d, (430, 365), "Pendapatan Bulanan", size=29, bold=True, fill=INK)
    baseline = 670
    heights = [160, 210, 185, 260, 300, 275]
    labels = ["Jul", "Agu", "Sep", "Okt", "Nov", "Des"]
    for i, (h, month) in enumerate(zip(heights, labels)):
        x0 = 465 + i * 125
        d.rectangle((x0, baseline - h, x0 + 70, baseline), fill="#9DB4CF", outline=NAVY, width=2)
        text(d, (x0 + 35, baseline + 18), month, size=22, fill=MUTED, anchor="ma")
    d.line((440, baseline, 1220, baseline), fill=LINE, width=2)

    # Pending bookings
    box(d, (1280, 335, 1920, 720), fill=PAPER, outline="#D1D5DB", radius=14, width=2)
    text(d, (1310, 365), "Pemesanan Menunggu", size=28, bold=True, fill=INK)
    rows = [("Adhi", "P-67", "24 Des"), ("Rina", "G-12", "23 Des"), ("Budi", "P-05", "22 Des")]
    y = 420
    for name, room, date in rows:
        d.line((1310, y - 16, 1890, y - 16), fill="#E5E7EB", width=2)
        text(d, (1310, y), name, size=23, fill=INK)
        text(d, (1500, y), room, size=23, fill=MUTED)
        text(d, (1650, y), date, size=23, fill=MUTED)
        text(d, (1890, y), "Tinjau", size=21, bold=True, fill=NAVY, anchor="ra")
        y += 62

    # Surveys
    box(d, (400, 755, 1240, 1050), fill=PAPER, outline="#D1D5DB", radius=14, width=2)
    text(d, (430, 785), "Survei Pending", size=28, bold=True, fill=INK)
    for i, (name, date) in enumerate([("Sinta", "25 Des 10.00"), ("Dewi", "26 Des 13.00"), ("Rafi", "27 Des 09.00")]):
        y = 840 + i * 62
        d.line((430, y - 16, 1210, y - 16), fill="#E5E7EB", width=2)
        text(d, (430, y), name, size=23, fill=INK)
        text(d, (700, y), date, size=23, fill=MUTED)
        text(d, (1210, y), "Selesai", size=21, bold=True, fill=GREEN, anchor="ra")

    # Shortcuts
    box(d, (1280, 755, 1920, 1050), fill=PANEL, outline="#D1D5DB", radius=14, width=2)
    text(d, (1310, 785), "Akses Cepat", size=28, bold=True, fill=INK)
    actions = ["Tambah Kamar", "Tambah Penghuni", "Verifikasi Pembayaran", "Pantau Tunggakan"]
    y = 845
    for action in actions:
        box(d, (1310, y, 1890, y + 46), fill=PAPER, outline=LINE, radius=10, width=2)
        text(d, (1340, y + 23), action, size=23, fill=NAVY, anchor="lm")
        y += 60

    im.save(OUT / "wireframe_admin_dashboard.png", dpi=(300, 300))


def make_admin_tagihan():
    W, H = 2000, 1250
    im = Image.new("RGB", (W, H), PAPER)
    d = ImageDraw.Draw(im)

    d.rectangle((0, 0, 360, H), fill=NAVY)
    text(d, (40, 45), "KOS PATRA", size=30, bold=True, fill=PAPER)
    text(d, (40, 85), "Panel Admin", size=22, fill="#CBD5E1")
    menu = ["Dashboard", "Kamar", "Penghuni", "Pemesanan", "Pembayaran",
            "Tagihan", "Survei", "Scan QR", "Pengaturan"]
    y = 155
    for i, item in enumerate(menu):
        active = item == "Tagihan"
        if active:
            d.rectangle((20, y - 22, 340, y + 34), fill="#2E5077")
        text(d, (44, y), item, size=25, bold=active, fill=PAPER if active else "#CBD5E1", anchor="lm")
        y += 78

    text(d, (400, 55), "Tagihan & Tunggakan", size=36, bold=True, fill=INK, anchor="lm")
    text(d, (400, 105), "Pantau tagihan aktif, tunggakan, dan jatuh tempo seluruh penghuni.",
         size=24, fill=MUTED)

    stats = [
        ("Tagihan terlambat", "4", "perlu ditindaklanjuti", RED),
        ("Total tunggakan", "Rp1,8 jt", "dari 4 tagihan", AMBER),
        ("Jatuh tempo 7 hari", "5", "tagihan akan jatuh tempo", BLUE),
        ("Tagihan terbuka", "9", "seluruh penghuni aktif", NAVY),
    ]
    for i, (title, value, caption, accent) in enumerate(stats):
        x0 = 400 + i * 390
        stat_card(d, (x0, 150, x0 + 350, 315), title, value, caption, accent)

    # Filter bar
    box(d, (400, 345, 1920, 435), fill=PANEL, outline="#D1D5DB", radius=12, width=2)
    filters = ["Status: Semua", "Bulan: Desember", "Tahun: 2026", "Cari nama / kamar"]
    x = 425
    for item in filters:
        w = d.textlength(item, font=font(23)) + 40
        box(d, (x, 365, x + w, 415), fill=PAPER, outline=LINE, radius=10, width=2)
        text(d, (x + 20, 390), item, size=23, fill=INK, anchor="lm")
        x += w + 15

    # Table
    box(d, (400, 465, 1920, 1150), fill=PAPER, outline="#D1D5DB", radius=12, width=2)
    cols = [("Penghuni", 425), ("Kamar", 800), ("Periode", 980), ("Jatuh Tempo", 1180),
            ("Total", 1400), ("Status", 1580), ("Aksi", 1800)]
    for head, x in cols:
        text(d, (x, 495), head, size=22, bold=True, fill=MUTED)
    d.line((425, 535, 1895, 535), fill=LINE, width=2)

    rows = [
        ("Adhi", "P-67", "Des 2026", "24 Des 2026", "Rp480.000", "Lunas", GREEN),
        ("Rina", "G-12", "Des 2026", "20 Des 2026", "Rp450.000", "Terlambat 3 hari", RED),
        ("Budi", "P-05", "Des 2026", "22 Des 2026", "Rp450.000", "Menunggu", AMBER),
        ("Sinta", "G-08", "Des 2026", "28 Des 2026", "Rp480.000", "Akan datang", BLUE),
        ("Dewi", "P-11", "Nov 2026", "24 Nov 2026", "Rp450.000", "Terlambat 29 hari", RED),
    ]
    y = 565
    for row in rows:
        d.line((425, y - 16, 1895, y - 16), fill="#E5E7EB", width=2)
        for (head, x), value in zip(cols[:5], row[:5]):
            text(d, (x, y), value, size=23, fill=INK)
        status = row[5]
        color = row[6]
        box(d, (1580, y - 8, 1745, y + 34), fill="#F9FAFB", outline=color, radius=9, width=2)
        text(d, (1662, y + 13), status, size=19, bold=True, fill=color, anchor="mm")
        text(d, (1885, y), "Detail", size=22, bold=True, fill=NAVY, anchor="ra")
        y += 78

    text(d, (400, 1185), "Menampilkan 5 dari 9 tagihan terbuka", size=22, fill=MUTED)
    text(d, (1890, 1185), "‹  1  2  ›", size=22, fill=MUTED, anchor="ra")

    im.save(OUT / "wireframe_admin_tagihan.png", dpi=(300, 300))


if __name__ == "__main__":
    make_usecase()
    make_beranda()
    make_detail_pemesanan()
    make_tagihan()
    make_admin_dashboard()
    make_admin_tagihan()
    print("Diagram PIL selesai dibuat di", OUT)
