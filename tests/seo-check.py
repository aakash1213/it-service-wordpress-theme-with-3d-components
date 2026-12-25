import json, re, sys, urllib.request
pages = ['/blog/shopify-app-security-update-id-token-validation/']
for p in pages:
    h = urllib.request.urlopen('http://localhost:8080' + p).read().decode()
    title = re.search(r'<title>(.*?)</title>', h).group(1)
    desc = re.search(r'<meta name="description" content="([^"]*)"', h)
    canon = re.search(r'<link rel="canonical" href="([^"]*)"', h)
    og = re.findall(r'<meta property="(og:[a-z:_]+)"', h)
    tw = re.findall(r'<meta name="(twitter:[a-z0-9:]+)"', h)
    robots = re.search(r"<meta name='robots' content='([^']*)'", h)
    blocks = re.findall(r'<script type="application/ld\+json"[^>]*>(.*?)</script>', h, re.S)
    types = []
    for b in blocks:
        d = json.loads(b)
        for n in d.get('@graph', [d]):
            t = n['@type']; types.append('+'.join(t) if isinstance(t, list) else t)
    faq = [n for b in blocks for n in json.loads(b)['@graph'] if n['@type'] == 'FAQPage']
    print(f"\n{p}\n  title({len(title)}): {title}\n  desc({len(desc.group(1)) if desc else 0}) canonical={canon.group(1) if canon else None} robots={robots.group(1) if robots else None}")
    print(f"  og: {len(og)} tags  twitter: {len(tw)}  h1s: {h.count('<h1')}  jsonld: {types}" + (f"  faqQs={len(faq[0]['mainEntity'])}" if faq else ''))
