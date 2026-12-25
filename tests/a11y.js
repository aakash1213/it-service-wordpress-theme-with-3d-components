// axe-core accessibility audit across key pages (WCAG 2.1 AA).
const { chromium } = require('playwright');
const fs = require('fs');
const axe = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
const pages = (process.env.PAGES || '/,/shopify-development-agency/,/ai-chatbot-development/,/products/,/products/erp-super/,/services/,/services/shopify-seo-geo/,/about-us/,/contact-us/,/blog/,/blog/shopify-app-security-update-id-token-validation/,/faqs/,/portfolio/,/careers/,/careers/shopify-developer/').split(',');
(async () => {
  const b = await chromium.launch();
  const summary = {};
  for (const w of [1440, 390]) {
    const p = await b.newPage({ viewport: { width: w, height: 900 } });
    for (const path of pages) {
      await p.goto('http://localhost:8080' + path, { waitUntil: 'load' });
      // Force every animation/transition to its end state so axe measures final colours.
      await p.addStyleTag({ content: '*,*::before,*::after{transition:none!important;animation:none!important}' });
      await p.evaluate(() => document.querySelectorAll('.reveal,.stagger').forEach(e => e.classList.add('is-visible')));
      await p.waitForTimeout(150);
      await p.addScriptTag({ content: axe });
      const r = await p.evaluate(async () => (await axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21aa', 'best-practice'] })).violations.map(v => ({ id: v.id, impact: v.impact, n: v.nodes.length, ex: v.nodes.slice(0, 2).map(n => n.target.join(' ') + (n.any[0] ? ' :: ' + n.any[0].message.slice(0, 120) : '')) })));
      for (const v of r) { const k = v.id; summary[k] = summary[k] || { impact: v.impact, pages: new Set(), n: 0, ex: v.ex }; summary[k].pages.add(w + path); summary[k].n += v.n; }
    }
    await p.close();
  }
  for (const [k, v] of Object.entries(summary)) console.log(`${v.impact} ${k} x${v.n} on ${v.pages.size} pages\n   ${v.ex.join('\n   ')}`);
  if (!Object.keys(summary).length) console.log('NO AXE VIOLATIONS');
  await b.close();
})();
