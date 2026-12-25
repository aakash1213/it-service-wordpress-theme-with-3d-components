=== EvoloTech ===
Contributors: evolotech
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later

Multi-page IT services theme for EvoloTech Software Solutions (Pune) with interactive 3D, built-in SEO/GEO and fully admin-managed content.

== Installation ==

1. Appearance → Themes → Add New → Upload Theme → choose evolotech.zip → Install → Activate.
2. Plugins: install and activate Contact Form 7 (required for the enquiry form). Recommended: Flamingo, WP Mail SMTP, a cache plugin, Wordfence, UpdraftPlus.
3. Appearance → EvoloTech Setup → "Import content". This creates every page (including the Shopify, AI Chatbot,
   Voice & AI Calling and WhatsApp landing pages and the Products page), 22 services, 15 software products, 12 blog posts, FAQs,
   industries, menus, the enquiry form, images and all company details. Version 3 adds the Portfolio page
   (client projects with screenshots), the Careers page with sample jobs (imported as DRAFTS: edit and publish
   only real openings) and the Shopify / Google partner entries. Choose a mode:
   - "Update existing content only" (default, for a live site): overwrites the text and SEO title/description of
     pages and posts that already exist (matched by slug) and never creates anything new.
   - "Add missing content only" (new site): creates what is missing and leaves existing items alone.
   - "Add missing content and overwrite existing content": both, and also rebuilds the menus.
4. Settings → Permalinks → Save (once, to refresh URLs on your server).
5. Check Appearance → Customize → EvoloTech Theme Options and confirm phone, email, address, hours and map.

== Where content lives (nothing is hard-coded) ==

* Company details, address, geo-coordinates, hours, social links, header button, footer text, SEO defaults,
  llms.txt summary, colours and 3D on/off: Appearance → Customize → EvoloTech Theme Options.
* Menus: Appearance → Menus (Primary, Footer: Services, Footer: Company, Footer: Legal).
* Pages: each page is built from shortcode blocks (sections). Edit text in the shortcode attributes,
  reorder blocks, delete or add sections. Reference: Appearance → EvoloTech Setup.
* Products (ERP Super, Bill POS Pro, Custom CRM…), Services, Case Studies, FAQs (with FAQ Groups), Testimonials, Team, Client Logos, Industries: their own admin menus.
* Per-page SEO: the "SEO & Social" box under the editor (title, description, share image, canonical, noindex, schema type).
* Per-page FAQs: the "FAQs on this page" box (adds FAQPage schema automatically).
* Portfolio Projects: title, screenshot (featured image), website URL, industry, platform, featured flag and
  Project Categories (Shopify E-commerce, E-commerce, Informative Websites, Tours & Travels…).
* Jobs: description, department, location, type, work mode, experience, openings, salary, key skills and
  "apply before" date (adds JobPosting schema for Google Jobs). Applications: Jobs → Applications, with status
  and a secure resume download. Resumes are stored in wp-content/uploads/evt-resumes with random file names;
  on Nginx add a rule denying direct access to that folder (Apache uses the included .htaccess).
* Careers email, "LinkedIn required" and the partners band: Customize → EvoloTech Theme Options → Careers & Partners.
* Partners: name, logo (featured image), link, badge text. Only upload official partner badges you are entitled to use.

== SEO & GEO features ==

* Meta title/description, canonical, robots (noindex for search, 404 and author/date archives), hreflang.
* Open Graph + Twitter cards, with article tags for posts and 1200×630 share images.
* JSON-LD @graph: Organization + ProfessionalService (LocalBusiness) with address, geo, hours, LLPIN, sameAs, offer catalogue;
  WebSite with SearchAction; WebPage/AboutPage/ContactPage/CollectionPage; BreadcrumbList; BlogPosting + Person;
  Service; FAQPage; ItemList on blog listings and the portfolio; SoftwareApplication for products; JobPosting for jobs.
* geo.region / geo.position / ICBM meta tags.
* /llms.txt (summary for AI assistants), robots.txt that welcomes AI search crawlers, core XML sitemap (wp-sitemap.xml).
* If Yoast SEO, Rank Math, AIOSEO or SEOPress is active, the theme's meta and schema output switch off automatically.

== Moving from evolotech.in to evolotech.com ==

All links are generated from the WordPress Address, so set WordPress Address and Site Address to https://evolotech.com
(Settings → General). Add the 301 redirect from evolotech.in on the server, then in Google Search Console use
"Change of address" and update the website on your Google Business Profile.

== Developing ==

The 3D scenes live in src/scene3d.js and are bundled with esbuild into assets/js/scene3d.js:
  npm install && npm run build

== Changelog ==

= 3.1.0 =
* Fix: content that the block editor converted from Shortcode blocks into Paragraph blocks (lost line breaks, & stored as &amp;) renders correctly again: every list, card, step, tab and stat shows, and hero cards no longer split on "&amp;".
* Fix: the old purple/teal colours from version 1 are cleared automatically; the 3D particle logo is sized so it stays inside its frame.
* Removed the Olay, SK-II and Kenneth Cole portfolio projects (re-running the import moves them to the trash).
* Importer: new "Update existing content only" mode for live sites. It never creates pages, posts, menus or forms, keeps publish dates, statuses and authors, and only re-saves items whose content changed, so sitemap dates stay accurate.
* SEO (from the December 2026 audit): the audit's 20 titles and descriptions plus shortened titles (all 60 characters or fewer), also written to Yoast SEO and All in One SEO fields; clean robots.txt with a single sitemap; tag, author and redirecting items left out of sitemaps; tag archives noindexed; 301 redirects for old /tp-services/ URLs and /terms-and-conditions-2/; contact links use #service= instead of crawlable ?service= URLs; no "log in to reply" links; security headers (nosniff, Referrer-Policy, HSTS on HTTPS); Contact Form 7 assets only on pages with a form; no jQuery Migrate; a smaller logo download; a 1200px share image fallback instead of the logo.
* Schema: when an SEO plugin is active the theme adds only Service, SoftwareApplication, JobPosting, portfolio ItemList and FAQPage schema, so nothing is duplicated.
* Accessibility (WCAG 2.1 AA): every image has alt text (cards, avatars, content images, media library fallback); a "Pause animations" button on scrolling ribbons and logos, which also stops the 3D scene and remembers the choice (WCAG 2.2.2); 16px body text on phones; 24px link targets in the footer; correct heading order on blog listings. axe-core: no violations on all 79 URLs at desktop and mobile widths.

= 3.0.0 =
* New design layer: glass header, aurora backgrounds, Poppins headings, gradient-border 3D cards, magnetic buttons.
* New 3D hero: particle logo that morphs into a sphere, torus and wave, reacting to the pointer.
* Portfolio page with categorised client projects, Careers page, job detail pages and application form.
* Partners band above the footer.
* Accessibility: WCAG AA colour contrast, landmarks and keyboard-scrollable tables (axe-core clean).

= 2.0.0 =
* Light brand design, Shopify and AI agent landing pages, software products catalogue.
