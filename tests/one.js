const { chromium } = require('playwright');
(async () => { const [, , path, w, out] = process.argv; const b = await chromium.launch({ args: ['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader'] });
 const p = await b.newPage({ viewport: { width: +w, height: 900 } }); await p.goto('http://localhost:8080' + path, { waitUntil: 'networkidle' }); await p.waitForTimeout(4500);
 await p.screenshot({ path: out }); await b.close(); })();
