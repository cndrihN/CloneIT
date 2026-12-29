#!/usr/bin/env python3
"""Build static, script-free HTML snapshots of public Graphite routes for Laravel."""
from concurrent.futures import ThreadPoolExecutor, as_completed
from html import unescape
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit, urlunsplit
from urllib.request import Request, urlopen
import re

ROOT = Path(__file__).resolve().parent
OUT = ROOT / 'storage' / 'app' / 'graphite-mirror'
SITEMAP = 'https://staging-graphite-splash.vercel.app/sitemap-0.xml'
PRIMARY = 'https://graphite.com'
FALLBACK = 'https://staging-graphite-splash.vercel.app'

class LocParser(HTMLParser):
    def __init__(self):
        super().__init__(); self.urls=[]
    def handle_data(self, data):
        data=data.strip()
        if data.startswith('https://') and ('graphite' in data): self.urls.append(data)

def get(url, timeout=30):
    req=Request(url, headers={'User-Agent':'Mozilla/5.0 (compatible; local visual mirror)'})
    with urlopen(req, timeout=timeout) as r:
        return r.read(), r.geturl(), r.headers.get_content_type()

def route_path(url):
    p=urlsplit(url).path or '/'
    if not p.startswith('/'): p='/'+p
    return p

def rewrite_html(raw):
    text=raw.decode('utf-8', 'replace')
    # Preserve Next.js inline flight payloads and route bootstrap scripts. Some routes
    # stream substantial server-rendered content through these payloads; removing them
    # can leave only a short shell in the static mirror.
    # Keep same-site navigation local; asset requests retain the source host so original CSS/images/fonts render faithfully.
    def attr(m):
        name=m.group('name').lower(); val=unescape(m.group('value'))
        if name == 'href':
            val=re.sub(r'^https?://(?:www\.)?graphite\.com(?=/|$)', '', val, flags=re.I)
            val=re.sub(r'^https?://staging-graphite-splash\.vercel\.app(?=/|$)', '', val, flags=re.I)
            if val.startswith(('/_next/', '/favicon/', '/images/', '/fonts/', '/videos/')):
                val=PRIMARY+val
        elif name in ('src','poster','data-src'):
            if val.startswith('/') and not val.startswith('//'): val=PRIMARY+val
        elif name in ('srcset','data-srcset'):
            bits=[]
            for part in val.split(','):
                item=part.strip()
                if not item: continue
                pair=item.split(None,1); u=pair[0]
                if u.startswith('/') and not u.startswith('//'): u=PRIMARY+u
                bits.append(u + ((' '+pair[1]) if len(pair)>1 else ''))
            val=', '.join(bits)
        return m.group('before')+val.replace('&','&amp;')+m.group('after')
    text=re.sub(r'(?P<before>\b(?P<name>href|src|srcset|poster|data-src|data-srcset)\s*=\s*)(?P<q>[\"\'])(?P<value>.*?)(?P= q)', lambda m: m.group(0), text) if False else text
    # Attribute-aware rewrite preserving quoted HTML syntax.
    pattern=r'(?P<before>\b(?P<name>href|src|srcset|poster|data-src|data-srcset)\s*=\s*)(?P<quote>[\"\'])(?P<value>.*?)(?P=quote)'
    def repl(m):
        name=m.group('name').lower(); val=unescape(m.group('value'))
        if name == 'href':
            val=re.sub(r'^https?://(?:www\.)?graphite\.com(?=/|$)', '', val, flags=re.I)
            val=re.sub(r'^https?://staging-graphite-splash\.vercel\.app(?=/|$)', '', val, flags=re.I)
            if val.startswith(('/_next/', '/favicon/', '/images/', '/fonts/', '/videos/')): val=PRIMARY+val
        elif name in ('src','poster','data-src'):
            if val.startswith('/') and not val.startswith('//'): val=PRIMARY+val
        elif name in ('srcset','data-srcset'):
            out=[]
            for item in val.split(','):
                pair=item.strip().split(None,1)
                if not pair: continue
                u=pair[0]
                if u.startswith('/') and not u.startswith('//'): u=PRIMARY+u
                out.append(u + ((' '+pair[1]) if len(pair)>1 else ''))
            val=', '.join(out)
        return m.group('before')+m.group('quote')+val.replace('&','&amp;')+m.group('quote')
    text=re.sub(pattern, repl, text, flags=re.I|re.S)
    # Inline styles can include root-relative background images.
    text=re.sub(r'url\((\s*[\"\']?)/(?!/)', lambda m: 'url('+m.group(1)+PRIMARY+'/', text, flags=re.I)
    return text

def destination(path):
    p=path.strip('/')
    if not p: return OUT/'index.html'
    # Use the route path verbatim, with a final .html suffix for filesystem storage.
    return OUT/(p+'.html')

def fetch_one(path):
    url=PRIMARY+path
    try:
        raw, final, typ=get(url)
        if 'text/html' not in typ: raise ValueError('not HTML: '+typ)
    except Exception as first:
        try:
            raw, final, typ=get(FALLBACK+path)
            if 'text/html' not in typ: raise ValueError('not HTML: '+typ)
        except Exception as second:
            return path, False, 0, f'{first}; fallback: {second}'
    dest=destination(path); dest.parent.mkdir(parents=True, exist_ok=True)
    dest.write_text(rewrite_html(raw), encoding='utf-8')
    return path, True, dest.stat().st_size, final

def main():
    OUT.mkdir(parents=True, exist_ok=True)
    data,_,_=get(SITEMAP)
    parser=LocParser(); parser.feed(data.decode('utf-8','replace'))
    paths=sorted(set(route_path(u) for u in parser.urls))
    if '/' not in paths: paths.insert(0,'/')
    ok=0; total=0; failures=[]
    with ThreadPoolExecutor(max_workers=10) as pool:
        futures=[pool.submit(fetch_one,p) for p in paths]
        for f in as_completed(futures):
            path, success, size, note=f.result()
            if success: ok+=1; total+=size
            else: failures.append((path,note))
    print(f'Routes discovered: {len(paths)}; mirrored: {ok}; failures: {len(failures)}; HTML stored: {total:,} bytes')
    for p,e in failures[:40]: print('FAILED',p,e)
    print('Mirror directory:', OUT)

if __name__=='__main__': main()
