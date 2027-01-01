# EvoloTech company profile

`../EvoloTech-Company-Profile-2027.pdf` is the finished 16-page A4 profile.

- `content.js`: services, products and client work. Edit text here.
- `build.js`, `style.css`: page layouts. `node build.js ../EvoloTech-Company-Profile-2027.pdf` rebuilds the PDF (needs `playwright` and `qrcode`).
- `scene.js`, `scene.html`, `render-scenes.js`: the 3D artwork (needs `three` and `esbuild`). Bundle with `npx esbuild scene.js --bundle --outfile=scene.bundle.js`, then `node render-scenes.js 2480 3508 cover shop ai soft grow back`. The finished renders are in `img/`.
