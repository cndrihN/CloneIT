#!/usr/bin/env python3
"""Reference-guided detail pass for Green Flight Lottie embedded WebP artwork.

This pass does not replace the character or alter animation geometry. It works on
the existing embedded images at their current 2x pixel dimensions, using the
reference image to calibrate contrast/detail strength. Every image receives the
same deterministic settings to avoid frame-to-frame visual flicker.
"""
from __future__ import annotations

import argparse
import base64
import collections
import io
import json
from pathlib import Path

import cv2
import numpy as np
from PIL import Image, ImageDraw, ImageFont


def reference_profile(path: Path) -> dict[str, float]:
    ref = cv2.imread(str(path), cv2.IMREAD_COLOR)
    if ref is None:
        raise ValueError(f"Could not read reference image: {path}")
    gray = cv2.cvtColor(ref, cv2.COLOR_BGR2GRAY)
    q10, q50, q90 = np.percentile(gray, [10, 50, 90])
    lap = cv2.Laplacian(gray, cv2.CV_32F)
    detail = float(np.mean(np.abs(lap)))
    contrast = float(q90 - q10)

    # Match the reference's overall tonal separation without copying its colours.
    clahe_clip = float(np.clip(1.18 + contrast / 255.0 * 0.55, 1.25, 1.72))
    detail_mix = float(np.clip(0.28 + detail / 80.0, 0.30, 0.48))
    sharpen = float(np.clip(0.24 + detail / 110.0, 0.28, 0.42))
    return {
        "clahe_clip": clahe_clip,
        "detail_mix": detail_mix,
        "sharpen": sharpen,
        "reference_q10": float(q10),
        "reference_q50": float(q50),
        "reference_q90": float(q90),
        "reference_detail": detail,
    }


def enhance_rgba(image: Image.Image, profile: dict[str, float]) -> Image.Image:
    rgba = np.asarray(image.convert("RGBA"))
    rgb = rgba[:, :, :3].copy()
    alpha = rgba[:, :, 3].copy()

    bgr = cv2.cvtColor(rgb, cv2.COLOR_RGB2BGR)

    # Edge-aware local detail enhancement helps dark armour plates and chain links
    # separate while avoiding the halos produced by aggressive global sharpening.
    detailed = cv2.detailEnhance(bgr, sigma_s=8, sigma_r=0.14)
    lab = cv2.cvtColor(detailed, cv2.COLOR_BGR2LAB)
    l_chan, a_chan, b_chan = cv2.split(lab)
    clahe = cv2.createCLAHE(
        clipLimit=profile["clahe_clip"],
        tileGridSize=(4, 4),
    )
    l_local = clahe.apply(l_chan)
    local_lab = cv2.merge((l_local, a_chan, b_chan))
    local = cv2.cvtColor(local_lab, cv2.COLOR_LAB2BGR)
    bgr = cv2.addWeighted(
        bgr, 1.0 - profile["detail_mix"],
        local, profile["detail_mix"],
        0,
    )

    # Separate green cloth/hood accents from dark armour without shifting other hues.
    hsv = cv2.cvtColor(bgr, cv2.COLOR_BGR2HSV)
    hue = hsv[:, :, 0]
    sat = hsv[:, :, 1].astype(np.float32)
    val = hsv[:, :, 2].astype(np.float32)

    green_mask = (hue >= 28) & (hue <= 96) & (sat >= 34)
    sat[green_mask] = np.clip(sat[green_mask] * 1.075, 0, 255)
    val[green_mask] = np.clip(val[green_mask] * 1.018 + 1.0, 0, 255)

    # Neutral mid/high-value pixels are likely to include metallic chain highlights
    # and armour edges. A restrained tonal curve helps existing reflections read.
    metal_mask = (sat < 112) & (val > 72) & (val < 246)
    val[metal_mask] = np.clip(
        128.0 + (val[metal_mask] - 128.0) * 1.045,
        0,
        255,
    )
    hsv[:, :, 1] = np.clip(sat, 0, 255).astype(np.uint8)
    hsv[:, :, 2] = np.clip(val, 0, 255).astype(np.uint8)
    toned = cv2.cvtColor(hsv, cv2.COLOR_HSV2BGR)

    # Fine unsharp mask, applied with low strength and clipped by the original alpha.
    soft = cv2.GaussianBlur(toned, (0, 0), 0.85)
    crisp = cv2.addWeighted(
        toned,
        1.0 + profile["sharpen"],
        soft,
        -profile["sharpen"],
        0,
    )
    crisp = np.clip(crisp, 0, 255).astype(np.uint8)

    # Preserve transparent pixels and their alpha exactly.
    result_rgb = cv2.cvtColor(crisp, cv2.COLOR_BGR2RGB)
    result_rgb[alpha == 0] = rgb[alpha == 0]
    result = np.dstack((result_rgb, alpha))
    return Image.fromarray(result, mode="RGBA")


def collect_assets(node: dict, found: list[dict]) -> None:
    for asset in node.get("assets", []) if isinstance(node, dict) else []:
        if isinstance(asset, dict):
            payload = asset.get("p", "")
            if isinstance(payload, str) and payload.startswith("data:image/webp;base64,"):
                found.append(asset)
            collect_assets(asset, found)


def make_contact_sheet(items: list[tuple[str, Image.Image, Image.Image]], output: Path) -> None:
    if not items:
        return
    cols = 4
    cell_w, cell_h = 300, 190
    rows = (len(items) + cols - 1) // cols
    sheet = Image.new("RGB", (cols * cell_w, rows * cell_h), (18, 18, 18))
    draw = ImageDraw.Draw(sheet)

    for index, (asset_id, before, after) in enumerate(items):
        x = (index % cols) * cell_w
        y = (index // cols) * cell_h
        draw.text((x + 8, y + 5), f"{asset_id}  |  before / after", fill=(235, 235, 235))
        thumb_w, thumb_h = 140, 150
        for offset, img in ((4, before), (cell_w // 2 + 4, after)):
            preview = img.copy()
            preview.thumbnail((thumb_w, thumb_h), Image.Resampling.LANCZOS)
            px = x + offset + (thumb_w - preview.width) // 2
            py = y + 27 + (thumb_h - preview.height) // 2
            sheet.paste(preview, (px, py), preview if preview.mode == "RGBA" else None)
        draw.text((x + 55, y + 177), "BEFORE", fill=(180, 180, 180))
        draw.text((x + 205, y + 177), "AFTER", fill=(180, 220, 170))

    output.parent.mkdir(parents=True, exist_ok=True)
    sheet.save(output, format="PNG", optimize=True)


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--input", required=True, type=Path)
    parser.add_argument("--reference", required=True, type=Path)
    parser.add_argument("--preview-dir", required=True, type=Path)
    args = parser.parse_args()

    data = json.loads(args.input.read_text(encoding="utf-8"))
    profile = reference_profile(args.reference)
    assets: list[dict] = []
    collect_assets(data, assets)
    if not assets:
        raise SystemExit("No embedded WebP assets found in the Lottie.")

    changed = 0
    unchanged = 0
    before_after: list[tuple[str, Image.Image, Image.Image]] = []
    manifest_assets = []

    for index, asset in enumerate(assets):
        payload = asset["p"]
        header, encoded = payload.split(",", 1)
        raw = base64.b64decode(encoded, validate=True)
        with Image.open(io.BytesIO(raw)) as opened:
            opened.load()
            before = opened.convert("RGBA")
            after = enhance_rgba(before, profile)

        out = io.BytesIO()
        after.save(out, format="WEBP", lossless=True, quality=100, method=6, exact=True)
        encoded_after = base64.b64encode(out.getvalue()).decode("ascii")
        replacement = f"{header},{encoded_after}"

        if replacement != payload:
            asset["p"] = replacement
            changed += 1
        else:
            unchanged += 1

        asset_id = str(asset.get("id", f"asset_{index:02d}"))
        before_after.append((asset_id, before, after))
        manifest_assets.append({
            "id": asset_id,
            "logical_size": [asset.get("w"), asset.get("h")],
            "pixel_size": list(after.size),
            "before_bytes": len(raw),
            "after_bytes": len(out.getvalue()),
        })

    args.input.write_text(
        json.dumps(data, ensure_ascii=False, separators=(",", ":")),
        encoding="utf-8",
    )

    args.preview_dir.mkdir(parents=True, exist_ok=True)
    make_contact_sheet(before_after, args.preview_dir / "green-flight-before-after.png")
    manifest = {
        "animation": data.get("nm"),
        "canvas": [data.get("w"), data.get("h")],
        "fps": data.get("fr"),
        "frames": data.get("op", 0) - data.get("ip", 0),
        "embedded_webp_assets": len(assets),
        "changed": changed,
        "unchanged": unchanged,
        "reference_profile": profile,
        "assets": manifest_assets,
    }
    (args.preview_dir / "manifest.json").write_text(
        json.dumps(manifest, indent=2),
        encoding="utf-8",
    )

    print(
        f"Reference-guided detail pass complete: {changed} changed, "
        f"{unchanged} unchanged, {len(assets)} embedded WebP assets; "
        f"canvas {data.get('w')}x{data.get('h')}, {data.get('fr')} FPS, "
        f"{manifest['frames']} frames. Contact sheet and manifest saved."
    )


if __name__ == "__main__":
    main()
