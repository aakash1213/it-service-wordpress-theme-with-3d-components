// Renders each blog image at 1200x675 CSS px, exported at 1600x900 (scale 4/3) for crisp featured images.
const { chromium } = require('playwright');
const path = require('path');
const out = process.argv[2];
const ids = (process.argv[3] || 'a1,a2,a3,b1,b2,b3').split(',');
(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 1200, height: 675 }, deviceScaleFactor: 4 / 3 });
  for (const id of ids) {
    await p.goto('file://' + path.resolve(__dirname, 'images.html') + '?img=' + id);
    await p.evaluate(() => document.fonts.ready);
    await p.waitForTimeout(200);
    await p.locator('#' + id).screenshot({ path: `${out}/${id}.png` });
  }
  await b.close();
})();
