"""Render seluruh sumber PlantUML SDD menjadi PNG dan tambahkan margin putih.

Jalankan dari akar proyek:
    python docs/sdd/render_plantuml.py
"""

from __future__ import annotations

import subprocess
from pathlib import Path

from PIL import Image

BASE = Path(__file__).resolve().parent
SRC = BASE / "plantuml"
JAR = Path(r"C:\Users\Adhi\AppData\Local\Temp\opencode\plantuml.jar")
PADDING = 30


def main():
    sources = sorted(SRC.glob("*.puml"))
    subprocess.run(
        ["java", "-jar", str(JAR), "-tpng", *[str(path) for path in sources]],
        check=True,
    )

    for source in sources:
        png = source.with_suffix(".png")
        image = Image.open(png).convert("RGB")
        canvas = Image.new(
            "RGB",
            (image.width + PADDING * 2, image.height + PADDING * 2),
            "#FFFFFF",
        )
        canvas.paste(image, (PADDING, PADDING))
        canvas.save(png, dpi=(150, 150))
        print(f"{png.name}: {canvas.width} x {canvas.height}")


if __name__ == "__main__":
    main()
