# EvoloTech WordPress theme

- `theme/evolotech/` – theme source (upload `dist/evolotech.zip` in WordPress)
- `theme/evolotech/src/scene3d.js` – Three.js scenes → `npm run build`
- `scripts/gen-images.js` – regenerates branded featured/OG images with Playwright
- `tests/` – Playwright checks: `responsive.js` (15 pages × 9 widths), `seo-check.py`, `admin-check.js`, `gallery.js`
  Run against a local WordPress with `tests/with-server.sh <wp-dir> node tests/responsive.js`

See `theme/evolotech/readme.txt` for installation and where every piece of content is edited.

- `content/` – blog posts in Markdown with their images (`content/geo-blogs/src/` renders the GEO images)

Build: `npm install`, then `npm run build`. Theme zips go in `dist/` (not committed).
