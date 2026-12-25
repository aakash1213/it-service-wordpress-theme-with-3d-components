const { chromium } = require('playwright'); const fs = require('fs');
const axe = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
(async () => { const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1440, height: 900 } }); const pairs = {};
 for (const path of ['/', '/shopify-development-agency/', '/products/erp-super/', '/blog/', '/contact-us/', '/services/shopify-seo-geo/']) {
  await p.goto('http://localhost:8080' + path); await p.evaluate(() => document.querySelectorAll('.reveal,.stagger').forEach(e => e.classList.add('is-visible')));
  await p.addScriptTag({ content: axe });
  const r = await p.evaluate(async () => (await axe.run(document, { runOnly: ['color-contrast'] })).violations.flatMap(v => v.nodes.map(n => ({ d: n.any[0].data, t: n.target.join(' ') }))));
  r.forEach(x => { const k = `${x.d.fgColor} on ${x.d.bgColor} = ${x.d.contrastRatio}`; pairs[k] = pairs[k] || { n: 0, ex: x.t }; pairs[k].n++; });
 }
 Object.entries(pairs).sort((a, b) => b[1].n - a[1].n).forEach(([k, v]) => console.log(v.n, k, ' e.g.', v.ex.slice(0, 80))); await b.close(); })();
