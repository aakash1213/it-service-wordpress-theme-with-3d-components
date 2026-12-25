const { chromium } = require('playwright');
(async () => { const b = await chromium.launch(); const out = [];
  for (const [path, w] of [['/about-us/', 320], ['/about-us/', 375], ['/contact-us/', 320]]) {
    const p = await b.newPage({ viewport: { width: w, height: 800 } });
    await p.goto('http://localhost:8080' + path); out.push(path + ' ' + w + ' overflow=' + await p.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth)); await p.close(); }
  console.log(out.join('\n')); await b.close(); })();
