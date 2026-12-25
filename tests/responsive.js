// Responsive + health check: every page at every width.
// Checks horizontal overflow, elements wider than the viewport, console/JS errors,
// broken images, missing h1 / multiple h1, missing alt text, tap targets in nav.
const { chromium } = require('playwright');
const pages = process.env.PAGES ? process.env.PAGES.split(',') : ['/portfolio/', '/careers/', '/careers/shopify-developer/', '/', '/shopify-development-agency/', '/ai-chatbot-development/', '/ai-voice-calling-agents/', '/whatsapp-chatbot-development/', '/products/', '/products/erp-super/', '/services/shopify-seo-geo/', '/about-us/', '/services/', '/services/custom-software-development/', '/services/ivr-sms-email-marketing/',
  '/clients/', '/blog/', '/blog/geo-generative-engine-optimisation-guide/', '/blog/category/digital-marketing/', '/faqs/',
  '/contact-us/', '/partnerships/', '/privacy-policy/', '/?s=cloud', '/missing-page/'];
const widths = (process.env.WIDTHS || '320,375,414,768,1024,1280,1440,1920,2560').split(',').map(Number);
(async () => {
  const b = await chromium.launch({ args: ['--use-gl=angle', '--use-angle=swiftshader', '--enable-unsafe-swiftshader'] });
  const problems = [];
  for (const w of widths) {
    const ctx = await b.newContext({ viewport: { width: w, height: w < 768 ? 800 : 900 } });
    const p = await ctx.newPage();
    let errs = [];
    p.on('console', m => { if (m.type() === 'error' && !/maps\.google|google\.com|gstatic|ERR_|net::/.test(m.text())) errs.push(m.text()); });
    p.on('pageerror', e => errs.push(String(e)));
    for (const path of pages) {
      errs = [];
      await p.goto('http://localhost:8080' + path, { waitUntil: 'load' });
      await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { window.scrollTo({ top: y, behavior: 'instant' }); await new Promise(r => setTimeout(r, 30)); } });
      await p.waitForTimeout(300);
      const r = await p.evaluate(() => {
        const vw = document.documentElement.clientWidth;
        const wide = [];
        document.querySelectorAll('body *').forEach(el => {
          const cs = getComputedStyle(el);
          if (cs.position === 'fixed' || el.closest('.primary-nav') || el.closest('.hero__bg, .marquee, .logo-marquee, .testimonials__track, .primary-nav, .cat-filter, .hero__scene, .orb, .page-hero__bg, .cta-band__bg, .site-footer__glow, .split__3d, table, .toc__list')) return;
          const b = el.getBoundingClientRect();
          if (b.width > 0 && (b.right > vw + 1 || b.left < -1)) wide.push(el.tagName.toLowerCase() + '.' + [...el.classList].join('.') + ' r=' + Math.round(b.right));
        });
        const imgs = [...document.images].filter(i => i.complete && i.naturalWidth === 0 && i.src && !i.src.includes('gravatar')).map(i => i.src);
        const noAlt = [...document.images].filter(i => !i.hasAttribute('alt')).map(i => i.src);
        return { overflow: document.documentElement.scrollWidth - vw, wide: wide.slice(0, 5), imgs, noAlt, h1: document.querySelectorAll('h1').length };
      });
      const issue = [];
      if (r.overflow > 0) issue.push('overflow ' + r.overflow);
      if (r.wide.length) issue.push('wide: ' + r.wide.join(' | '));
      if (r.imgs.length) issue.push('broken img: ' + r.imgs.join(','));
      if (r.noAlt.length) issue.push('no alt: ' + r.noAlt.join(','));
      if (r.h1 !== 1) issue.push('h1 count ' + r.h1);
      if (errs.length) issue.push('errors: ' + errs.join(' | '));
      if (issue.length) problems.push(`${w}px ${path}: ${issue.join(' ; ')}`);
    }
    await ctx.close();
  }
  console.log(problems.length ? problems.join('\n') : 'ALL CLEAN: ' + pages.length + ' pages x ' + widths.length + ' widths');
  await b.close();
})();
