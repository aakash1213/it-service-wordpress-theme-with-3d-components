"""Crawl every sitemap URL and report SEO/a11y basics: title and description length,
one H1, canonical/OG/JSON-LD counts, images without alt, links without accessible text."""
import html, json, re, sys, urllib.request
from html.parser import HTMLParser
BASE = 'http://localhost:8080'
pages = sys.argv[1].split(',') if len(sys.argv) > 1 else ['/']

class P(HTMLParser):
    def __init__(s):
        super().__init__(); s.imgs = []; s.links = []; s.stack = []
    def handle_starttag(s, t, a):
        a = dict(a)
        if t == 'img': 
            s.imgs.append(a)
            for l in s.stack: l['alt'] += (a.get('alt') or '')
        if t == 'a' and 'href' in a:
            s.stack.append({'href': a['href'], 'text': '', 'label': a.get('aria-label', '') or a.get('title', ''), 'hidden': a.get('aria-hidden') == 'true', 'alt': ''})
        if t == 'svg' and s.stack and a.get('aria-label'):
            s.stack[-1]['text'] += a['aria-label']
    def handle_endtag(s, t):
        if t == 'a' and s.stack: s.links.append(s.stack.pop())
    def handle_data(s, d):
        for l in s.stack: l['text'] += d

problems = 0
titles = {}
for p in pages:
    if not p: continue
    try:
        r = urllib.request.urlopen(BASE + p)
    except Exception as e:
        print(p, 'HTTP', e); continue
    h = r.read().decode()
    issues = []
    t = re.search(r'<title>(.*?)</title>', h, re.S)
    t = html.unescape(t.group(1)) if t else ''
    titles.setdefault(t, []).append(p)
    noindex = re.search(r"<meta name='robots' content='[^']*noindex", h)
    d = re.search(r'<meta name="description" content="([^"]*)"', h)
    d = html.unescape(d.group(1)) if d else ''
    if not (10 <= len(t) <= 60): issues.append(f'title {len(t)}: {t}')
    if not noindex and not (50 <= len(d) <= 160): issues.append(f'desc {len(d)}')
    if '&#038;' in t or '&amp;' in t: issues.append('encoded title')
    h1 = len(re.findall(r'<h1[\s>]', h))
    if h1 != 1: issues.append(f'h1 x{h1}')
    for k, pat in (('canonical', r'<link rel="canonical"'), ('og:title', r'property="og:title"')):
        n = len(re.findall(pat, h))
        if n != 1 and not noindex: issues.append(f'{k} x{n}')
    for b in re.findall(r'<script type="application/ld\+json"[^>]*>(.*?)</script>', h, re.S):
        try: json.loads(b)
        except Exception: issues.append('bad json-ld')
    pr = P(); pr.feed(h)
    noalt = [i.get('src', '')[-50:] for i in pr.imgs if not (i.get('alt') or '').strip()]
    if noalt: issues.append(f'img without alt x{len(noalt)}: {noalt[:3]}')
    empty = [l['href'] for l in pr.links if not l['hidden'] and not (l['text'].strip() or l['label'].strip() or l['alt'].strip())]
    if empty: issues.append(f'links without text x{len(empty)}: {empty[:3]}')
    if '?service=' in h: issues.append('?service= link')
    if issues:
        problems += 1
        print(p, '\n   ' + '\n   '.join(issues))
dups = {t: ps for t, ps in titles.items() if len(ps) > 1}
for t, ps in dups.items(): print('DUPLICATE TITLE', t, ps)
print(f'{len(pages)} pages, {problems} with issues, {len(dups)} duplicate titles')
