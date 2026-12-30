#!/usr/bin/env python3
"""Integrate the reference-guided Green Flight character master into a Lottie.

Replaces the 13 late-stage green-only body frames with one transparent master
character WebP, reusing the original 13 timing slices and entrance offsets.
The first 102 frames, canvas, frame rate, duration and layer order remain.
"""
from __future__ import annotations
import argparse, base64, hashlib, json
from pathlib import Path
from PIL import Image


def main() -> None:
    ap = argparse.ArgumentParser()
    ap.add_argument('--input', required=True, type=Path)
    ap.add_argument('--character', required=True, type=Path)
    ap.add_argument('--output', required=True, type=Path)
    ap.add_argument('--manifest', required=True, type=Path)
    ap.add_argument('--preview', required=True, type=Path)
    args = ap.parse_args()

    data = json.loads(args.input.read_text(encoding='utf-8'))
    with Image.open(args.character) as im:
        im.load()
        if im.mode != 'RGBA':
            raise ValueError('Character WebP must be RGBA with transparency.')
        width, height = im.size
    raw = args.character.read_bytes()
    encoded = base64.b64encode(raw).decode('ascii')
    new_id = 'img_28'
    replaced_ids = {f'img_{i}' for i in range(15, 28)}
    assets = data.get('assets', [])
    ids = {a.get('id') for a in assets}
    if not replaced_ids.issubset(ids):
        raise ValueError('Expected original assets img_15 through img_27.')
    if new_id in ids:
        raise ValueError('img_28 already exists; refusing duplicate insert.')

    data['assets'] = [a for a in assets if a.get('id') not in replaced_ids]
    data['assets'].append({
        'id': new_id, 'w': width, 'h': height, 'u': '',
        'p': 'data:image/webp;base64,' + encoded, 'e': 1
    })
    body = [l for l in data.get('layers', []) if l.get('refId') in replaced_ids]
    if len(body) != 13:
        raise ValueError(f'Expected 13 late-stage image layers, found {len(body)}.')

    # New 767x800 master is displayed at 125% (958.75x1000), centered and
    # aligned to the lower edge at the end of the entrance, retaining the old
    # 128px upward movement across the original frame intervals.
    display_scale = 125.0
    final_y = 1080 - height * (display_scale / 100.0)
    center_x = (1080 - width * (display_scale / 100.0)) / 2
    old_final_y = 192
    shift = old_final_y - final_y
    intervals = []
    for layer in body:
        p = layer.get('ks', {}).get('p', {}).get('k')
        if not isinstance(p, list) or len(p) < 2:
            raise ValueError(f"Missing static position on {layer.get('nm')}")
        intervals.append([layer.get('ip'), layer.get('op')])
        layer['refId'] = new_id
        layer['nm'] = 'reference-guided green hooded armour fighter'
        layer['ks']['p']['k'] = [round(center_x, 3), round(p[1] - shift, 3), 0]
        layer['ks']['s']['k'] = [display_scale, display_scale, 100]

    body_sorted = sorted(body, key=lambda l: l['ip'])
    if body_sorted[0]['ip'] != 102 or body_sorted[-1]['op'] != 316:
        raise ValueError('Unexpected late-stage frame coverage.')
    for first, second in zip(body_sorted, body_sorted[1:]):
        if first['op'] != second['ip']:
            raise ValueError('Gap or overlap detected in late-stage layer intervals.')

    available = {a['id'] for a in data['assets']}
    missing = [
        l.get('refId') for l in data['layers']
        if l.get('ty') == 2 and l.get('refId') not in available
    ]
    if missing:
        raise ValueError(f'Unresolved image asset refs: {missing}')

    args.output.parent.mkdir(parents=True, exist_ok=True)
    args.output.write_text(
        json.dumps(data, ensure_ascii=False, separators=(',', ':')),
        encoding='utf-8'
    )

    # Final-pose still for visual verification in the workflow artifact.
    with Image.open(args.character) as im:
        im = im.convert('RGBA').resize(
            (round(width * 1.25), round(height * 1.25)),
            Image.Resampling.LANCZOS
        )
    final = Image.new('RGBA', (1080, 1080), (0, 0, 0, 0))
    final.alpha_composite(im, (round(center_x), round(final_y)))
    args.preview.parent.mkdir(parents=True, exist_ok=True)
    final.save(args.preview)

    manifest = {
        'result': 'validated',
        'character_asset_id': new_id,
        'character_asset_size': [width, height],
        'character_asset_bytes': len(raw),
        'character_asset_sha256': hashlib.sha256(raw).hexdigest(),
        'replaced_assets': sorted(replaced_ids),
        'reused_timing_layers': len(body),
        'late_stage_intervals': intervals,
        'removed_asset_count': len(replaced_ids),
        'asset_count': len(data['assets']),
        'layer_count': len(data['layers']),
        'canvas': [data['w'], data['h']],
        'fps': data['fr'],
        'frame_count': data['op'] - data['ip'],
        'input_frames_preserved': [0, 102],
        'character_frames': [102, 316],
        'display_scale_percent': display_scale,
        'output_bytes': args.output.stat().st_size
    }
    args.manifest.write_text(json.dumps(manifest, indent=2), encoding='utf-8')
    print(json.dumps(manifest, indent=2))


if __name__ == '__main__':
    main()
