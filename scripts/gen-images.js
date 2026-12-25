// Renders branded featured/OG images and the site icon with Playwright.
// Usage: node scripts/gen-images.js <images.json> <outDir> <fontsDir>
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');
const [, , jsonPath, outDir, fontsDir] = process.argv;
const items = JSON.parse(fs.readFileSync(jsonPath, 'utf8'));
const font = (f) => 'data:font/woff2;base64,' + fs.readFileSync(path.join(fontsDir, f)).toString('base64');
const logo = 'data:image/webp;base64,' + fs.readFileSync(path.join(fontsDir, '..', 'brand', 'logo.webp')).toString('base64');
const css = `
@font-face{font-family:SG;src:url(${font('space-grotesk-var.woff2')}) format('woff2');font-weight:300 700}
@font-face{font-family:IN;src:url(${font('inter-var.woff2')}) format('woff2');font-weight:100 900}
*{box-sizing:border-box;margin:0}
body{width:1200px;height:675px;overflow:hidden;font-family:IN;color:#10283a}
.c{position:relative;width:1200px;height:675px;overflow:hidden;background:
 radial-gradient(620px 460px at 88% 22%,rgba(20,92,137,.20),transparent 62%),
 radial-gradient(460px 360px at 70% 100%,rgba(227,6,19,.12),transparent 62%),
 linear-gradient(180deg,#f8fbfd,#eef5fa)}
.grid{position:absolute;inset:0;background-image:linear-gradient(rgba(20,92,137,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(20,92,137,.07) 1px,transparent 1px);background-size:44px 44px;mask-image:radial-gradient(circle at 75% 45%,#000 15%,transparent 70%)}
.scene{position:absolute;right:70px;top:50%;width:400px;height:400px;transform:translateY(-50%);perspective:1100px}
.r{position:absolute;left:50%;top:50%;border-radius:50%;transform:translate(-50%,-50%)}
.r1{width:400px;height:400px;border:12px solid #145c89;border-top-color:#17384e;border-right-color:#17384e}
.r2{width:350px;height:350px;border:8px solid transparent;border-bottom-color:#e30613;border-left-color:#e30613;border-top-color:#7e0e17;border-right-color:#7e0e17}
.cube{position:absolute;left:50%;top:50%;width:190px;height:190px;margin:-95px;transform-style:preserve-3d;transform:rotateX(-22deg) rotateY(36deg)}
.f{position:absolute;inset:0;border:2px solid rgba(20,92,137,.45);background:linear-gradient(135deg,rgba(255,255,255,.92),rgba(206,226,240,.85));box-shadow:inset 0 0 40px rgba(20,92,137,.15)}
.f1{transform:translateZ(95px);display:grid;place-items:center}.f2{transform:rotateY(180deg) translateZ(95px)}.f3{transform:rotateY(90deg) translateZ(95px)}.f4{transform:rotateY(-90deg) translateZ(95px)}.f5{transform:rotateX(90deg) translateZ(95px)}.f6{transform:rotateX(-90deg) translateZ(95px)}
.f1 svg{width:96px;height:96px;color:#e30613}
.dot{position:absolute;border-radius:50%}
.txt{position:absolute;left:64px;top:120px;bottom:90px;width:640px;display:flex;flex-direction:column;justify-content:center;gap:20px}
.label{display:inline-flex;align-self:flex-start;padding:8px 16px;border-radius:999px;background:#fff;border:1px solid #e2eaf1;font:600 17px IN;letter-spacing:.06em;text-transform:uppercase;color:#e30613;box-shadow:0 6px 18px -10px rgba(16,40,58,.4)}
h1{font:700 54px/1.06 SG;letter-spacing:-.02em;color:#17384e}
h1.long{font-size:44px}
h1 .g{color:#e30613}
.sub{font:500 22px/1.4 IN;color:#3b5163;max-width:600px}
.logo{position:absolute;left:58px;top:40px;height:66px}
.url{position:absolute;left:64px;bottom:42px;font:600 18px IN;color:#145c89}
.bar{position:absolute;left:0;right:0;bottom:0;height:8px;background:linear-gradient(90deg,#17384e,#145c89 55%,#e30613)}
`;
function html(it) {
  const words = it.title.split(' ');
  const cut = Math.max(1, Math.ceil(words.length * 0.55));
  const t = words.slice(0, cut).join(' ') + ' <span class="g">' + words.slice(cut).join(' ') + '</span>';
  const long = it.title.length > 52 ? ' long' : '';
  const dots = Array.from({ length: 12 }, (_, i) => {
    const s = 6 + (i * 7) % 10; const c = i % 3 ? '#145c89' : '#e30613';
    return `<span class="dot" style="left:${(i * 137) % 1100 + 50}px;top:${(i * 263) % 600 + 30}px;width:${s}px;height:${s}px;background:${c};opacity:${0.12 + (i % 4) / 10}"></span>`;
  }).join('');
  return `<!doctype html><html><head><style>${css}</style></head><body><div class="c"><div class="grid"></div>${dots}
  <div class="scene"><div class="r r1"></div><div class="r r2"></div><div class="cube"><div class="f f1">${it.icon}</div><div class="f f2"></div><div class="f f3"></div><div class="f f4"></div><div class="f f5"></div><div class="f f6"></div></div></div>
  <img class="logo" src="${logo}" alt="">
  <div class="txt"><span class="label">${it.label}</span><h1 class="${long}">${t}</h1><p class="sub">${it.sub}</p></div>
  <div class="url">evolotech.com</div><div class="bar"></div></div></body></html>`;
}
(async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage({ viewport: { width: 1200, height: 675 }, deviceScaleFactor: 1 });
  for (const it of items) {
    await page.setContent(html(it), { waitUntil: 'load' });
    await page.evaluate(() => document.fonts.ready);
    await page.screenshot({ path: path.join(outDir, it.file), type: 'jpeg', quality: 82 });
    console.log('wrote', it.file);
  }
  await browser.close();
})();
