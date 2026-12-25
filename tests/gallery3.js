const { chromium } = require('playwright');
const out = process.argv[2];
const shots = [['/',1440,'home',0],['/portfolio/',1440,'portfolio',1],['/careers/',1440,'careers',1],['/careers/shopify-developer/',1440,'job',1],['/portfolio/',390,'portfolio-m',1],['/careers/shopify-developer/',390,'job-m',1]];
(async () => {
  const b = await chromium.launch({ args: ['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader'] });
  for (const [path,w,name,full] of shots) {
    const p = await b.newPage({ viewport: { width: w, height: 900 } });
    await p.goto('http://localhost:8080'+path, { waitUntil: 'load' });
    if (full) await p.evaluate(async () => { for (let y=0;y<document.body.scrollHeight;y+=600){window.scrollTo({top:y,behavior:'instant'});await new Promise(r=>setTimeout(r,120));} window.scrollTo({top:0,behavior:'instant'}); });
    await p.waitForTimeout(full ? 1500 : 2500);
    await p.screenshot({ path: `${out}/${name}.png`, fullPage: !!full }); await p.close();
  }
  // Home hero at a later moment of the morph cycle.
  const h = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await h.goto('http://localhost:8080/'); await h.waitForTimeout(6800); await h.screenshot({ path: `${out}/home-morph2.png` });
  await b.close();
})();
