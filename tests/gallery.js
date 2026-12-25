const { chromium } = require('playwright');
const out = process.argv[2];
const shots = [
  ['/services/custom-software-development/', 1440, 'svc'], ['/blog/', 1440, 'bloglist'],
  ['/blog/geo-generative-engine-optimisation-guide/', 1440, 'post'], ['/contact-us/', 1440, 'contact'],
  ['/blog/geo-generative-engine-optimisation-guide/', 390, 'post-m'], ['/services/custom-software-development/', 390, 'svc-m'],
];
(async () => {
  const b = await chromium.launch({ args: ['--use-gl=angle', '--use-angle=swiftshader', '--enable-unsafe-swiftshader'] });
  for (const [path, w, name] of shots) {
    const p = await b.newPage({ viewport: { width: w, height: 900 } });
    await p.goto('http://localhost:8080' + path, { waitUntil: 'networkidle' });
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo({ top: y, behavior: 'instant' }); await new Promise(r => setTimeout(r, 100)); } window.scrollTo({ top: 0, behavior: 'instant' }); });
    await p.waitForTimeout(800);
    await p.screenshot({ path: `${out}/${name}.png`, fullPage: true });
    await p.close();
  }
  // Mobile menu open + desktop services mega menu.
  const m = await b.newPage({ viewport: { width: 390, height: 844 } });
  await m.goto('http://localhost:8080/'); await m.click('.nav-toggle'); await m.waitForTimeout(600);
  await m.click('.primary-nav .menu > li:nth-child(3) .submenu-toggle'); await m.waitForTimeout(300);
  await m.screenshot({ path: `${out}/menu-m.png` });
  const d = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await d.goto('http://localhost:8080/about-us/'); await d.hover('.primary-nav .menu > li:nth-child(3) > a'); await d.waitForTimeout(500);
  await d.screenshot({ path: `${out}/mega.png` });
  await b.close();
})();
