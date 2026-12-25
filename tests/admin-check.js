const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch(); const p = await b.newPage({ viewport: { width: 1440, height: 1000 } });
  const errs = []; p.on('pageerror', e => errs.push(String(e)));
  await p.goto('http://localhost:8080/wp-login.php');
  await p.fill('#user_login', 'admin'); await p.fill('#user_pass', 'admin123'); await p.click('#wp-submit'); await p.waitForLoadState('load');
  await p.goto('http://localhost:8080/wp-admin/themes.php?page=evt-setup'); await p.screenshot({ path: process.argv[2] + '/admin-setup.png' });
  const id = await p.evaluate(async () => (await (await fetch('/wp-json/wp/v2/evt_service?slug=cloud-services', { headers: { 'X-WP-Nonce': wpApiSettings.nonce } })).json())[0].id).catch(() => null);
  await p.goto('http://localhost:8080/wp-admin/edit.php?post_type=evt_service'); 
  const link = await p.getAttribute('a.row-title', 'href'); await p.goto(link, { waitUntil: 'load' }); await p.waitForSelector('.postbox', { state: 'attached', timeout: 30000 });
  await p.waitForTimeout(2500);
  const boxes = await p.$$eval('.postbox h2', hs => hs.map(h => h.textContent.trim()));
  await p.goto('http://localhost:8080/wp-admin/customize.php'); await p.waitForTimeout(3000);
  const panel = await p.$('#accordion-panel-evt_panel') !== null;
  console.log(JSON.stringify({ boxes, panel, errs: errs.slice(0, 5) }));
  await b.close();
})();
