#!/usr/bin/env python3
"""Create a sharper high-DPI version of the embedded Green Flight Lottie frames.

The Lottie layer timing, transforms, canvas dimensions, and authored frame sizes
are intentionally preserved. Only the embedded WebP pixel payloads are replaced
with 2x high-density versions so the SVG renderer can downsample them crisply.
"""
from __future__ import annotations

import argparse
import base64
import io
import json
from pathlib import Path

from PIL import Image, ImageChops, ImageEnhance, ImageFilter


def enhance_image(payload: str, expected_size: tuple[int, int], scale: int) -> tuple[str, tuple[int, int], bool]:
    header, encoded = payload.split(",", 1)
    source_bytes = base64.b64decode(encoded, validate=True)

    with Image.open(io.BytesIO(source_bytes)) as opened:
        opened.load()
        original_size = opened.size

        # Do not scale an already enhanced asset a second time.
        if original_size == (expected_size[0] * scale, expected_size[1] * scale):
            return payload, original_size, False

        if original_size != expected_size:
            raise ValueError(
                f"Embedded frame is {original_size}, expected {expected_size}; refusing to alter its geometry."
            )

        rgba = opened.convert("RGBA")
        alpha = rgba.getchannel("A")
        rgb = Image.merge("RGB", rgba.split()[:3])

        target_size = (expected_size[0] * scale, expected_size[1] * scale)
        rgb = rgb.resize(target_size, Image.Resampling.LANCZOS)
        alpha = alpha.resize(target_size, Image.Resampling.LANCZOS)

        # Gentle tonal separation helps the dark armour and reflective chain
        # highlights read more clearly without changing their underlying hues.
        rgb = ImageEnhance.Contrast(rgb).enhance(1.06)
        rgb = ImageEnhance.Color(rgb).enhance(1.035)

        sharpened = rgb.filter(
            ImageFilter.UnsharpMask(radius=1.25, percent=135, threshold=3)
        )

        # Blend sharpening only through visible pixels to avoid bright/dark
        # fringes around the transparent silhouette.
        visible_mask = alpha.point(lambda value: 255 if value > 8 else 0)
        rgb = Image.composite(sharpened, rgb, visible_mask)

        result = Image.merge("RGBA", (*rgb.split(), alpha))
        output = io.BytesIO()
        result.save(
            output,
            format="WEBP",
            lossless=True,
            quality=100,
            method=6,
            exact=True,
        )

    encoded_output = base64.b64encode(output.getvalue()).decode("ascii")
    return f"{header},{encoded_output}", target_size, True


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--input", required=True, type=Path)
    parser.add_argument("--scale", type=int, default=2)
    args = parser.parse_args()

    if args.scale < 2 or args.scale > 3:
        raise SystemExit("--scale must be 2 or 3")

    data = json.loads(args.input.read_text(encoding="utf-8"))
    changed = 0
    skipped = 0

    for asset in data.get("assets", []):
        payload = asset.get("p", "")
        if not payload.startswith("data:image/webp;base64,"):
            continue

        expected = (int(asset["w"]), int(asset["h"]))
        enhanced, pixel_size, did_change = enhance_image(payload, expected, args.scale)
        asset["p"] = enhanced
        if did_change:
            changed += 1
        else:
            skipped += 1

    if changed == 0 and skipped == 0:
        raise SystemExit("No embedded WebP frame assets were found.")

    # Preserve all animation metadata and the authored frame dimensions.
    args.input.write_text(
        json.dumps(data, ensure_ascii=False, separators=(",", ":")),
        encoding="utf-8",
    )

    print(
        f"Processed {changed} embedded WebP frames at {args.scale}x; "
        f"already enhanced/skipped: {skipped}. "
        f"Canvas {data.get('w')}x{data.get('h')}, "
        f"{data.get('fr')} fps, {data.get('op', 0) - data.get('ip', 0)} frames."
    )


if __name__ == "__main__":
    main()
