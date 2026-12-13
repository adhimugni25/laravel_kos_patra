"""Bangun dokumen SDD Kos Patra (.docx) dari sumber Markdown.

Jalankan dari akar proyek:
    python docs/sdd/build_sdd_docx.py
"""

from __future__ import annotations

import re
from pathlib import Path

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor, Twips
from PIL import Image

BASE = Path(__file__).resolve().parent
SOURCE = BASE / "SDD-Kos-Patra.md"
OUTPUT = BASE / "SDD-Kos-Patra.docx"

TITLE = "Rancang Bangun Sistem Informasi Pengelolaan Kosan Patra Berbasis Web"
SHORT_TITLE = "Sistem Informasi Pengelolaan Kosan Patra Berbasis Web"
VERSION = "Version: 1.0"
DATE = "Date: 9 Desember 2026"
FOOTER_LEFT = "Teknik Informatika- Semester Genap 2025-2026"
BODY_START_PAGE = 3
FIGURE_PREFIX = "Gambar 3."

MAX_IMAGE_WIDTH = Cm(14.0)
MAX_IMAGE_HEIGHT = Cm(16.5)

FONT = "Arial"


# ---------------------------------------------------------------------------
# Pembantu XML
# ---------------------------------------------------------------------------
def set_run_font(run, size=None, bold=None, italic=None, color=None):
    run.font.name = FONT
    rpr = run._element.get_or_add_rPr()
    rfonts = rpr.find(qn("w:rFonts"))
    if rfonts is None:
        rfonts = OxmlElement("w:rFonts")
        rpr.append(rfonts)
    for attr in ("w:ascii", "w:hAnsi", "w:eastAsia", "w:cs"):
        rfonts.set(qn(attr), FONT)
    if size is not None:
        run.font.size = Pt(size)
    if bold is not None:
        run.bold = bold
    if italic is not None:
        run.italic = italic
    if color is not None:
        run.font.color.rgb = color


def style_font(style, size, bold=False, italic=False):
    style.font.name = FONT
    style.font.size = Pt(size)
    style.font.bold = bold
    style.font.italic = italic
    rpr = style.element.get_or_add_rPr()
    rfonts = rpr.find(qn("w:rFonts"))
    if rfonts is None:
        rfonts = OxmlElement("w:rFonts")
        rpr.append(rfonts)
    for attr in ("w:ascii", "w:hAnsi", "w:eastAsia", "w:cs"):
        rfonts.set(qn(attr), FONT)


def add_field(paragraph, instruction, placeholder=""):
    run = paragraph.add_run()
    begin = OxmlElement("w:fldChar")
    begin.set(qn("w:fldCharType"), "begin")
    instr = OxmlElement("w:instrText")
    instr.set(qn("xml:space"), "preserve")
    instr.text = instruction
    separate = OxmlElement("w:fldChar")
    separate.set(qn("w:fldCharType"), "separate")
    text = OxmlElement("w:t")
    text.text = placeholder
    end = OxmlElement("w:fldChar")
    end.set(qn("w:fldCharType"), "end")
    run._r.append(begin)
    run._r.append(instr)
    run._r.append(separate)
    run._r.append(text)
    run._r.append(end)
    return run


def add_bottom_border(paragraph, size=8):
    ppr = paragraph._p.get_or_add_pPr()
    pbdr = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "2")
    bottom.set(qn("w:color"), "000000")
    pbdr.append(bottom)
    ppr.append(pbdr)


def shade_cell(cell, fill="E7E6E6"):
    tcpr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:val"), "clear")
    shd.set(qn("w:color"), "auto")
    shd.set(qn("w:fill"), fill)
    tcpr.append(shd)


def repeat_table_header(row):
    trpr = row._tr.get_or_add_trPr()
    header = OxmlElement("w:tblHeader")
    header.set(qn("w:val"), "true")
    trpr.append(header)


def prevent_row_split(row):
    trpr = row._tr.get_or_add_trPr()
    cant_split = OxmlElement("w:cantSplit")
    cant_split.set(qn("w:val"), "true")
    trpr.append(cant_split)


def set_page_number_start(section, start):
    sectpr = section._sectPr
    pgnum = sectpr.find(qn("w:pgNumType"))
    if pgnum is None:
        pgnum = OxmlElement("w:pgNumType")
        sectpr.append(pgnum)
    pgnum.set(qn("w:start"), str(start))


# ---------------------------------------------------------------------------
# Inline Markdown sederhana (hanya **tebal**)
# ---------------------------------------------------------------------------
def add_inline(paragraph, text, size=None, base_bold=False):
    parts = text.split("**")
    for index, part in enumerate(parts):
        if not part:
            continue
        run = paragraph.add_run(part)
        set_run_font(run, size=size, bold=(base_bold or index % 2 == 1))


# ---------------------------------------------------------------------------
# Header / footer
# ---------------------------------------------------------------------------
def configure_header_tabs(paragraph):
    """Hapus tab bawaan style Header lalu pasang satu tab kanan."""
    stops = paragraph.paragraph_format.tab_stops
    stops.add_tab_stop(Twips(4680), WD_TAB_ALIGNMENT.CLEAR)
    stops.add_tab_stop(Twips(9360), WD_TAB_ALIGNMENT.CLEAR)
    stops.add_tab_stop(Cm(14), WD_TAB_ALIGNMENT.RIGHT)


def build_header(section):
    header = section.header
    header.is_linked_to_previous = False

    first = header.paragraphs[0]
    configure_header_tabs(first)
    first.paragraph_format.space_after = Pt(0)
    first.paragraph_format.space_before = Pt(0)
    add_inline(first, SHORT_TITLE, size=8, base_bold=True)
    tab = first.add_run("\t")
    set_run_font(tab, size=8)
    version = first.add_run(VERSION)
    set_run_font(version, size=9, bold=True)

    second = header.add_paragraph()
    configure_header_tabs(second)
    second.paragraph_format.space_after = Pt(0)
    second.paragraph_format.space_before = Pt(0)
    tab = second.add_run("\t")
    set_run_font(tab, size=9)
    date = second.add_run(DATE)
    set_run_font(date, size=9, bold=True)

    third = header.add_paragraph()
    third.paragraph_format.space_before = Pt(4)
    third.paragraph_format.space_after = Pt(6)
    title_run = third.add_run("Software Design Documentation")
    set_run_font(title_run, size=13, bold=True)
    add_bottom_border(third)


def build_footer(section, with_page_number=True):
    footer = section.footer
    footer.is_linked_to_previous = False

    paragraph = footer.paragraphs[0]
    paragraph.paragraph_format.tab_stops.add_tab_stop(Cm(14), WD_TAB_ALIGNMENT.RIGHT)
    paragraph.paragraph_format.space_before = Pt(4)
    paragraph.paragraph_format.space_after = Pt(0)

    if not with_page_number:
        return

    left = paragraph.add_run(FOOTER_LEFT)
    set_run_font(left, size=8)
    tab = paragraph.add_run("\t")
    set_run_font(tab, size=8)
    label = paragraph.add_run("Page | ")
    set_run_font(label, size=8)
    field = add_field(paragraph, " PAGE ", "3")
    set_run_font(field, size=8)


# ---------------------------------------------------------------------------
# Cover dan daftar isi
# ---------------------------------------------------------------------------
def build_cover(doc):
    for _ in range(3):
        p = doc.add_paragraph()
        p.paragraph_format.space_after = Pt(0)

    title = doc.add_paragraph()
    title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title.paragraph_format.space_after = Pt(12)
    run = title.add_run(TITLE)
    set_run_font(run, size=16, bold=True)

    subtitle = doc.add_paragraph()
    subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER
    subtitle.paragraph_format.space_after = Pt(18)
    run = subtitle.add_run("SOFTWARE DESIGN DOCUMENTATION")
    set_run_font(run, size=16, bold=True)

    meta = doc.add_paragraph()
    meta.alignment = WD_ALIGN_PARAGRAPH.CENTER
    meta.paragraph_format.space_after = Pt(4)
    run = meta.add_run("Version 1.0")
    set_run_font(run, size=12, bold=True)

    date = doc.add_paragraph()
    date.alignment = WD_ALIGN_PARAGRAPH.CENTER
    date.paragraph_format.space_after = Pt(0)
    run = date.add_run("9 Desember 2026")
    set_run_font(run, size=12)

    for _ in range(10):
        p = doc.add_paragraph()
        p.paragraph_format.space_after = Pt(0)

    identity = [
        ("PROGRAM STUDI TEKNIK INFORMATIKA", 14),
        ("FAKULTAS ILMU KOMPUTER", 14),
        ("UNIVERSITAS KUNINGAN", 18),
        ("2026", 14),
    ]
    for index, (text, size) in enumerate(identity):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.space_before = Pt(0)
        p.paragraph_format.space_after = Pt(6 if index < 2 else 10)
        run = p.add_run(text)
        set_run_font(run, size=size, bold=True)


def build_toc(doc):
    heading = doc.add_paragraph()
    heading.alignment = WD_ALIGN_PARAGRAPH.CENTER
    heading.paragraph_format.space_after = Pt(18)
    run = heading.add_run("DAFTAR ISI")
    set_run_font(run, size=14, bold=True)

    toc = doc.add_paragraph()
    toc.paragraph_format.space_after = Pt(0)
    field = add_field(
        toc,
        ' TOC \\o "1-3" \\h \\z \\u ',
        "Sistem akan mengisi daftar isi setelah dokumen diperbarui.",
    )
    set_run_font(field, size=11)

    note = doc.add_paragraph()
    note.paragraph_format.space_before = Pt(12)
    run = note.add_run(
        "Catatan: daftar isi diperbarui otomatis saat dokumen dibuka di Microsoft Word. "
        "Bila belum diperbarui, klik kanan pada daftar isi lalu pilih Update Field."
    )
    set_run_font(run, size=9, italic=True)


# ---------------------------------------------------------------------------
# Parser Markdown
# ---------------------------------------------------------------------------
HEADING = re.compile(r"^(#{1,3})\s+(.*)$")
ORDERED = re.compile(r"^(\d+)\.\s+(.*)$")
BULLET = re.compile(r"^[-*]\s+(.*)$")
IMAGE = re.compile(r"^!\[(.*?)\]\((.+?)\)$")


def parse_markdown(text):
    lines = text.splitlines()
    if lines and lines[0].strip() == "---":
        for index in range(1, len(lines)):
            if lines[index].strip() == "---":
                lines = lines[index + 1 :]
                break

    blocks = []
    index = 0
    while index < len(lines):
        line = lines[index].rstrip()
        stripped = line.strip()

        if not stripped:
            index += 1
            continue

        heading = HEADING.match(stripped)
        if heading:
            blocks.append(("heading", len(heading.group(1)), heading.group(2).strip()))
            index += 1
            continue

        image = IMAGE.match(stripped)
        if image:
            blocks.append(("image", image.group(1).strip(), image.group(2).strip()))
            index += 1
            continue

        if stripped.startswith("|"):
            table_lines = []
            while index < len(lines) and lines[index].strip().startswith("|"):
                table_lines.append(lines[index].strip())
                index += 1
            blocks.append(("table", table_lines))
            continue

        ordered = ORDERED.match(stripped)
        if ordered:
            items = []
            while index < len(lines):
                match = ORDERED.match(lines[index].strip())
                if not match:
                    break
                items.append((int(match.group(1)), match.group(2).strip()))
                index += 1
            blocks.append(("ordered", items))
            continue

        bullet = BULLET.match(stripped)
        if bullet:
            items = []
            while index < len(lines):
                match = BULLET.match(lines[index].strip())
                if not match:
                    break
                items.append(match.group(1).strip())
                index += 1
            blocks.append(("bullet", items))
            continue

        paragraph = [stripped]
        index += 1
        while index < len(lines):
            following = lines[index].strip()
            if (
                not following
                or HEADING.match(following)
                or IMAGE.match(following)
                or following.startswith("|")
                or ORDERED.match(following)
                or BULLET.match(following)
            ):
                break
            paragraph.append(following)
            index += 1
        blocks.append(("paragraph", " ".join(paragraph)))

    return blocks


def split_table_row(line):
    cells = line.strip().strip("|").split("|")
    return [cell.strip() for cell in cells]


def is_separator_row(cells):
    return all(re.fullmatch(r":?-{2,}:?", cell.replace(" ", "")) for cell in cells)


def table_widths(header, columns):
    """Lebar kolom menyesuaikan isi tabel, total tetap 14 cm."""
    header = [cell.strip().lower() for cell in header]

    if columns == 3:
        # Tabel karakteristik user: kolom kebutuhan utama butuh ruang lebih.
        if header[:2] == ["pengguna", "karakteristik"]:
            return [Cm(2.5), Cm(6.3), Cm(5.2)]
        # Tabel kebutuhan fungsional: kode singkat, uraian panjang, aktor sedang.
        if header[0] == "kode":
            return [Cm(2.0), Cm(9.5), Cm(2.5)]
        # Tabel komponen arsitektur: uraian tanggung jawab paling panjang.
        if header[0] == "lapisan":
            return [Cm(2.6), Cm(4.4), Cm(7.0)]
    if columns == 4:
        if header[0] == "kode":
            return [Cm(1.6), Cm(4.0), Cm(2.6), Cm(5.8)]
    if columns == 2:
        if header[0] == "kelas":
            return [Cm(3.6), Cm(10.4)]
        return [Cm(4.4), Cm(9.6)]
    return [Cm(14 / columns)] * columns


def add_table(doc, table_lines):
    rows = [split_table_row(line) for line in table_lines]
    rows = [row for row in rows if not is_separator_row(row)]
    if not rows:
        return

    columns = max(len(row) for row in rows)
    table = doc.add_table(rows=len(rows), cols=columns)
    table.style = "Table Grid"
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False

    widths = table_widths(rows[0], columns)

    layout = OxmlElement("w:tblLayout")
    layout.set(qn("w:type"), "fixed")
    table._tbl.tblPr.append(layout)

    for column_index, width in enumerate(widths):
        table.columns[column_index].width = width

    for row_index, row in enumerate(rows):
        for column_index in range(columns):
            cell = table.cell(row_index, column_index)
            cell.width = widths[column_index]
            cell.text = ""
            paragraph = cell.paragraphs[0]
            paragraph.paragraph_format.space_before = Pt(2)
            paragraph.paragraph_format.space_after = Pt(2)
            paragraph.paragraph_format.line_spacing = 1.0
            paragraph.alignment = WD_ALIGN_PARAGRAPH.LEFT
            text = row[column_index] if column_index < len(row) else ""
            add_inline(paragraph, text, size=10, base_bold=row_index == 0)
            if row_index == 0:
                # Jangan biarkan baris judul tabel tertinggal sendirian di dasar halaman.
                paragraph.paragraph_format.keep_with_next = True
                shade_cell(cell)

    for row in table.rows:
        prevent_row_split(row)

    repeat_table_header(table.rows[0])

    spacer = doc.add_paragraph()
    spacer.paragraph_format.space_before = Pt(0)
    spacer.paragraph_format.space_after = Pt(2)


def add_figure(doc, caption, relative_path, number):
    path = BASE / relative_path
    with Image.open(path) as image:
        width_px, height_px = image.size

    width_emu = MAX_IMAGE_WIDTH
    height_emu = int(width_emu * height_px / width_px)
    if height_emu > MAX_IMAGE_HEIGHT:
        height_emu = MAX_IMAGE_HEIGHT
        width_emu = int(height_emu * width_px / height_px)

    paragraph = doc.add_paragraph()
    paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
    paragraph.paragraph_format.space_before = Pt(8)
    paragraph.paragraph_format.space_after = Pt(4)
    paragraph.paragraph_format.line_spacing = 1.0
    paragraph.paragraph_format.keep_with_next = True
    run = paragraph.add_run()
    run.add_picture(str(path), width=width_emu, height=height_emu)

    caption_paragraph = doc.add_paragraph()
    caption_paragraph.alignment = WD_ALIGN_PARAGRAPH.CENTER
    caption_paragraph.paragraph_format.space_before = Pt(0)
    caption_paragraph.paragraph_format.space_after = Pt(12)
    caption_paragraph.paragraph_format.line_spacing = 1.0
    run = caption_paragraph.add_run(f"{FIGURE_PREFIX}{number} {caption}")
    set_run_font(run, size=10, italic=True)


def build_body(doc, blocks):
    first_h1 = True
    figure_number = 0
    for block in blocks:
        kind = block[0]

        if kind == "heading":
            level = block[1]
            text = block[2]
            paragraph = doc.add_paragraph(style=f"Heading {level}")
            if level == 1:
                if not first_h1:
                    paragraph.paragraph_format.page_break_before = True
                first_h1 = False
            add_inline(paragraph, text)
            continue

        if kind == "paragraph":
            paragraph = doc.add_paragraph()
            text = block[1]
            add_inline(paragraph, text)
            if text.startswith("**") and text.endswith("**") and text.count("**") == 2:
                paragraph.paragraph_format.keep_with_next = True
                paragraph.paragraph_format.space_before = Pt(8)
            continue

        if kind == "bullet":
            for item in block[1]:
                paragraph = doc.add_paragraph()
                paragraph.paragraph_format.left_indent = Cm(0.75)
                paragraph.paragraph_format.first_line_indent = Cm(-0.5)
                paragraph.paragraph_format.space_after = Pt(3)
                paragraph.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
                paragraph.paragraph_format.tab_stops.add_tab_stop(Cm(0.75))
                marker = paragraph.add_run("\u2022\t")
                set_run_font(marker, size=11)
                add_inline(paragraph, item)
            continue

        if kind == "ordered":
            for number, item in block[1]:
                paragraph = doc.add_paragraph()
                paragraph.paragraph_format.left_indent = Cm(0.75)
                paragraph.paragraph_format.first_line_indent = Cm(-0.75)
                paragraph.paragraph_format.space_after = Pt(3)
                paragraph.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
                marker = paragraph.add_run(f"{number}.\t")
                set_run_font(marker, size=11)
                paragraph.paragraph_format.tab_stops.add_tab_stop(Cm(0.75))
                add_inline(paragraph, item)
            continue

        if kind == "table":
            add_table(doc, block[1])
            continue

        if kind == "image":
            figure_number += 1
            add_figure(doc, block[1], block[2], figure_number)
            continue


# ---------------------------------------------------------------------------
# Penyusunan dokumen
# ---------------------------------------------------------------------------
def configure_styles(doc):
    normal = doc.styles["Normal"]
    style_font(normal, 11)
    normal.paragraph_format.line_spacing = 1.5
    normal.paragraph_format.space_after = Pt(6)
    normal.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

    heading1 = doc.styles["Heading 1"]
    style_font(heading1, 14, bold=True)
    heading1.font.color.rgb = RGBColor(0, 0, 0)
    heading1.paragraph_format.space_before = Pt(0)
    heading1.paragraph_format.space_after = Pt(12)
    heading1.paragraph_format.keep_with_next = True
    heading1.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
    heading1.paragraph_format.line_spacing = 1.5

    heading2 = doc.styles["Heading 2"]
    style_font(heading2, 12, bold=True)
    heading2.font.color.rgb = RGBColor(0, 0, 0)
    heading2.paragraph_format.space_before = Pt(12)
    heading2.paragraph_format.space_after = Pt(6)
    heading2.paragraph_format.keep_with_next = True
    heading2.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
    heading2.paragraph_format.line_spacing = 1.5

    heading3 = doc.styles["Heading 3"]
    style_font(heading3, 11, bold=True, italic=True)
    heading3.font.color.rgb = RGBColor(0, 0, 0)
    heading3.paragraph_format.space_before = Pt(10)
    heading3.paragraph_format.space_after = Pt(4)
    heading3.paragraph_format.keep_with_next = True
    heading3.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
    heading3.paragraph_format.line_spacing = 1.5


def configure_page(section):
    section.page_width = Cm(21)
    section.page_height = Cm(29.7)
    section.top_margin = Cm(3)
    section.bottom_margin = Cm(3)
    section.left_margin = Cm(4)
    section.right_margin = Cm(3)
    section.header_distance = Cm(1.5)
    section.footer_distance = Cm(1.5)


def main():
    text = SOURCE.read_text(encoding="utf-8")
    blocks = parse_markdown(text)

    doc = Document()
    configure_styles(doc)
    configure_page(doc.sections[0])

    properties = doc.core_properties
    properties.title = TITLE
    properties.subject = "Software Design Documentation"
    properties.author = "Program Studi Teknik Informatika, Universitas Kuningan"
    properties.comments = "SDD Sistem Informasi Pengelolaan Kosan Patra"

    # Bagian 1: sampul
    build_cover(doc)

    # Bagian 2: daftar isi
    toc_section = doc.add_section(WD_SECTION.NEW_PAGE)
    configure_page(toc_section)
    build_header(toc_section)
    build_footer(toc_section, with_page_number=False)
    build_toc(doc)

    # Bagian 3: isi dokumen
    body_section = doc.add_section(WD_SECTION.NEW_PAGE)
    configure_page(body_section)
    build_header(body_section)
    build_footer(body_section, with_page_number=True)
    set_page_number_start(body_section, BODY_START_PAGE)
    build_body(doc, blocks)

    # Minta Word memperbarui field (daftar isi dan nomor halaman) saat dibuka.
    settings = doc.settings.element
    update = OxmlElement("w:updateFields")
    update.set(qn("w:val"), "true")
    settings.append(update)

    doc.save(OUTPUT)
    print(f"Selesai: {OUTPUT}")
    print(f"Blok konten: {len(blocks)}")


if __name__ == "__main__":
    main()
