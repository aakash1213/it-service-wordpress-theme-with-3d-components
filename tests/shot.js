// Usage: node tests/shot.js <path> <width> <out.png> [fullPage=1] [height]
const { chromium } = require('playwright');
(async () => {
  const [, , path, w, out, full = '1', h = '900'] = process.argv;
  const b = await chromium.launch({ args: ['--use-gl=angle', '--use-angle=swiftshader', '--enable-unsafe-swiftshader'] });
  const p = await b.newPage({ viewport: { width: +w, height: +h }, deviceScaleFactor: 1 });
  const errs = [];
  p.on('console', m => { if (m.type() === 'error') errs.push(m.text()); });
  p.on('pageerror', e => errs.push(String(e)));
  await p.goto('http://localhost:8080' + path, { waitUntil: 'networkidle' });
  // Reveal all animated sections so full-page screenshots show content.
  await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo({ top: y, behavior: 'instant' }); await new Promise(r => setTimeout(r, 120)); } window.scrollTo({ top: 0, behavior: 'instant' }); });
  await p.waitForTimeout(1200);
  await p.screenshot({ path: out, fullPage: full === '1' });
  const overflow = await p.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
  console.log(JSON.stringify({ overflow, errs }));
  await b.close();
})();
