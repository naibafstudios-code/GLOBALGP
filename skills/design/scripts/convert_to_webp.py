"""
Conversión, Compresión y Generación Responsiva Automática a WebP (PNG/JPG/JPEG/WEBP -> WebP + srcset + media-manifest.json)

Uso:
  python scripts/convert_to_webp.py --input "<cliente>/05-assets" --output "<cliente>/wordpress-local/site/wp-content/themes/<tema>/assets/media" --quality 78 --max-width 900 --responsive
  python scripts/convert_to_webp.py --input "<ruta_blog>" --output "<media_dir>" --fit 1200x675 --quality 78 --responsive --widths 480,800
"""
import argparse
import json
from pathlib import Path
from PIL import Image, ImageOps


SUPPORTED_EXTS = {".png", ".jpg", ".jpeg", ".webp"}


def convert_image(
    src_path: Path,
    dst_path: Path,
    quality: int,
    max_width: int,
    fit_size: tuple[int, int] | None,
    responsive_widths: list[int],
) -> tuple[int, int, dict]:
    orig_bytes = src_path.stat().st_size
    with Image.open(src_path) as im:
        im.load()
        has_alpha = im.mode in ("RGBA", "LA") or (im.mode == "P" and "transparency" in im.info)
        im = im.convert("RGBA" if has_alpha else "RGB")

        if fit_size:
            im = ImageOps.fit(im, fit_size, Image.Resampling.LANCZOS)
        elif max_width and im.width > max_width:
            ratio = max_width / float(im.width)
            new_height = max(1, int(round(im.height * ratio)))
            im = im.resize((max_width, new_height), Image.Resampling.LANCZOS)

        dst_path.parent.mkdir(parents=True, exist_ok=True)
        im.save(dst_path, "WEBP", quality=quality, method=6)
        w, h = im.size

        variants = {}
        for tw in responsive_widths:
            if w > tw + 40:
                th = max(1, int(round(h * (tw / float(w)))))
                vname = f"{dst_path.stem}-{tw}w.webp"
                vpath = dst_path.parent / vname
                im.resize((tw, th), Image.Resampling.LANCZOS).save(
                    vpath, "WEBP", quality=max(70, quality - 2), method=6
                )
                variants[str(tw)] = vname

    new_bytes = dst_path.stat().st_size
    return orig_bytes, new_bytes, {"w": w, "h": h, "variants": variants}


def main():
    parser = argparse.ArgumentParser(description="Convierte y comprime imágenes a WebP optimizado con variantes srcset y media-manifest.json.")
    parser.add_argument("--input", required=True, help="Carpeta o archivo de origen.")
    parser.add_argument("--output", help="Carpeta de salida (por defecto junto al original).")
    parser.add_argument("--quality", type=int, default=78, help="Calidad WebP (0-100, default 78).")
    parser.add_argument("--max-width", type=int, default=1200, help="Ancho máximo en px (default 1200; usar 900 para tarjetas/retratos).")
    parser.add_argument("--fit", help="Recorte exacto WxH opcional (ej. 1200x675).")
    parser.add_argument("--responsive", action="store_true", help="Generar variantes responsivas (-360w, -640w, etc.) y media-manifest.json.")
    parser.add_argument("--widths", default="360,640", help="Anchos responsivos separados por coma (default 360,640; usar 480,800 para blog 16:9).")
    parser.add_argument("--recursive", action="store_true", help="Buscar en subcarpetas.")
    parser.add_argument("--delete-originals", action="store_true", help="Eliminar archivo original tras validar WebP.")
    args = parser.parse_args()

    fit_size = None
    if args.fit:
        w_str, h_str = args.fit.lower().split("x")
        fit_size = (int(w_str), int(h_str))

    responsive_widths = [int(x.strip()) for x in args.widths.split(",") if x.strip().isdigit()] if args.responsive else []

    in_path = Path(args.input)
    out_dir = Path(args.output) if args.output else (in_path.parent if in_path.is_file() else in_path)

    if in_path.is_file():
        files = [in_path]
        base_dir = in_path.parent
    else:
        pattern = "**/*" if args.recursive else "*"
        files = [
            p for p in in_path.glob(pattern)
            if p.is_file()
            and p.suffix.lower() in SUPPORTED_EXTS
            and not any(p.stem.endswith(f"-{tw}w") for tw in (360, 400, 480, 640, 800))
        ]
        base_dir = in_path

    manifest_path = out_dir / "media-manifest.json"
    manifest = {}
    if args.responsive and manifest_path.exists():
        try:
            manifest = json.loads(manifest_path.read_text(encoding="utf-8"))
        except Exception:
            manifest = {}

    total_orig = 0
    total_new = 0
    converted = 0

    for src in files:
        if args.output:
            rel = src.relative_to(base_dir)
            dst = (out_dir / rel).with_suffix(".webp")
        else:
            dst = src.with_suffix(".webp")

        orig_b, new_b, meta = convert_image(src, dst, args.quality, args.max_width, fit_size, responsive_widths)
        total_orig += orig_b
        total_new += new_b
        converted += 1
        if args.responsive:
            manifest[dst.name] = meta
        saved_pct = (1.0 - (new_b / max(1, orig_b))) * 100.0
        print(f"[WEBP OK] {src.name} -> {dst.name} ({meta['w']}x{meta['h']}) | {orig_b/1024:.1f} KB -> {new_b/1024:.1f} KB (-{saved_pct:.1f}%)")

        if args.delete_originals and dst.exists() and new_b > 0 and src.resolve() != dst.resolve():
            src.unlink()

    if args.responsive and converted > 0:
        manifest_path.write_text(json.dumps(manifest, indent=2), encoding="utf-8")
        print(f"[MANIFEST OK] {manifest_path}")

    if converted == 0:
        print("No se encontraron imágenes para convertir.")
    else:
        total_saved = (1.0 - (total_new / max(1, total_orig))) * 100.0
        print(f"\nResumen: {converted} imágenes procesadas | {total_orig/1024:.1f} KB -> {total_new/1024:.1f} KB (Ahorro total: {total_saved:.1f}%)")


if __name__ == "__main__":
    main()
