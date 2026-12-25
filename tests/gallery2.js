const { chromium } = require('playwright');
const out = process.argv[2];
const shots = [['/shopify-development-agency/',1440,'shopify'],['/ai-chatbot-development/',1440,'chatbot'],['/ai-voice-calling-agents/',1440,'voice'],['/whatsapp-chatbot-development/',1440,'wa'],['/products/',1440,'products'],['/products/erp-super/',1440,'erp'],['/',390,'home-m'],['/whatsapp-chatbot-development/',390,'wa-m']];
(async () => {
  const b = await chromium.launch({ args: ['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader'] });
  for (const [path,w,name] of shots) {
    const p = await b.newPage({ viewport: { width: w, height: 900 } });
    await p.goto('http://localhost:8080'+path, { waitUntil: 'networkidle' });
    await p.evaluate(async () => { for (let y=0;y<document.body.scrollHeight;y+=600){window.scrollTo({top:y,behavior:'instant'});await new Promise(r=>setTimeout(r,100));} window.scrollTo({top:0,behavior:'instant'}); });
    await p.waitForTimeout(1500);
    await p.screenshot({ path: `${out}/${name}.png`, fullPage: true }); await p.close();
  }
  const d = await b.newPage({ viewport: { width: 1440, height: 900 } });
  await d.goto('http://localhost:8080/about-us/'); await d.hover('.primary-nav .menu > li:nth-child(3) > a'); await d.waitForTimeout(600);
  await d.screenshot({ path: `${out}/mega.png` });
  await d.hover('.primary-nav .menu > li:nth-child(4) > a'); await d.waitForTimeout(600);
  await d.screenshot({ path: `${out}/mega-products.png` });
  await b.close();
})();
