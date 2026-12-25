const { chromium } = require('playwright');
(async () => { const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 390, height: 800 } });
  await p.goto('http://localhost:8080/privacy-policy/');
  console.log(await p.evaluate(() => { const vw = document.documentElement.clientWidth; const out = [];
    document.querySelectorAll('*').forEach(el => { const r = el.getBoundingClientRect(); if (r.right > vw + 1 && r.width > 0) out.push(el.tagName + '.' + el.className + ' pos=' + getComputedStyle(el).position + ' r=' + Math.round(r.right)); });
    return document.documentElement.scrollWidth + ' ' + out.slice(0, 12).join('\n'); }));
  await b.close(); })();
