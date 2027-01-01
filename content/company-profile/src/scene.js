import * as THREE from 'three';
import { RoundedBoxGeometry } from 'three/examples/jsm/geometries/RoundedBoxGeometry.js';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { EffectComposer } from 'three/examples/jsm/postprocessing/EffectComposer.js';
import { RenderPass } from 'three/examples/jsm/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/examples/jsm/postprocessing/UnrealBloomPass.js';
import { OutputPass } from 'three/examples/jsm/postprocessing/OutputPass.js';

const q = new URLSearchParams(location.search);
const shot = q.get('shot') || 'cover';
const W = +q.get('w') || 620, H = +q.get('h') || 877;
const BG = 0x0a1f30;
const renderer = new THREE.WebGLRenderer({ antialias: true, preserveDrawingBuffer: true });
renderer.setSize(W, H); document.body.style.margin = 0; document.body.appendChild(renderer.domElement);
renderer.shadowMap.enabled = true; renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.toneMapping = THREE.NeutralToneMapping; renderer.toneMappingExposure = .92;
const scene = new THREE.Scene(); scene.background = new THREE.Color(BG);
const pm = new THREE.PMREMGenerator(renderer);
scene.environment = pm.fromScene(new RoomEnvironment(), 0.04).texture; scene.environmentIntensity = 0.36;

const M = (c, o = {}) => new THREE.MeshPhysicalMaterial({ color: c, roughness: .34, metalness: 0, clearcoat: .7, clearcoatRoughness: .25, ...o });
const board = M(0x0c2c45, { roughness: .75, clearcoat: .1 });
const pad = M(0x104264, { roughness: .5, clearcoat: .4 });
const padTop = M(0x0d3553, { roughness: .65, clearcoat: .15 });
const white = M(0xe3ebf1, { roughness: .4, clearcoat: .4 });
const blue = M(0x1b78b6), sky = M(0x58b4ea), navy = M(0x0c2b42, { roughness: .3 });
const red = M(0xd8000f);
const glowR = new THREE.MeshStandardMaterial({ color: 0xe4000f, emissive: 0xff0a18, emissiveIntensity: .8, roughness: .4 });
const glowB = new THREE.MeshStandardMaterial({ color: 0x1d8fe0, emissive: 0x1690ea, emissiveIntensity: .85, roughness: .4 });
const trace = M(0x1f6797, { roughness: .35, metalness: .35 });
const traceDim = M(0x174a6c, { roughness: .45, metalness: .3 });
const steel = M(0xa9c3d4, { metalness: .9, roughness: .28 });

const root = new THREE.Group(); scene.add(root);
function add(g, m, x = 0, y = 0, z = 0, p = root) { const o = new THREE.Mesh(g, m); o.position.set(x, y, z); o.castShadow = o.receiveShadow = true; p.add(o); return o; }
const rbox = (w, h, d, r = .1) => new RoundedBoxGeometry(w, h, d, 6, Math.min(r, w / 2.01, h / 2.01, d / 2.01));

// board
const ground = new THREE.Mesh(new THREE.PlaneGeometry(160, 160), board); ground.rotation.x = -Math.PI / 2; ground.receiveShadow = true; root.add(ground);

// trace: orthogonal polyline [x,z] with rounded joints
function line(pts, m, w = .16, h = .1, y = 0, p = root) {
  for (let i = 0; i < pts.length - 1; i++) {
    const [a, b] = pts[i], [c, d] = pts[i + 1]; const L = Math.hypot(c - a, d - b);
    const s = add(new THREE.BoxGeometry(L, h, w), m, (a + c) / 2, y + h / 2, (b + d) / 2, p); s.rotation.y = -Math.atan2(d - b, c - a);
    add(new THREE.CylinderGeometry(w / 2, w / 2, h, 20), m, c, y + h / 2, d, p); if (!i) add(new THREE.CylinderGeometry(w / 2, w / 2, h, 20), m, a, y + h / 2, b, p);
  }
}
function node(x, z, m, r = .26, h = .16, y = 0, p = root) { add(new THREE.CylinderGeometry(r, r, h, 40), m, x, y + h / 2, z, p); }

// ---------- emblem from the logo geometry (512 grid)
function emblem(p, R, y, h, mB, mR) {
  const k = R / 256, c = v => (v - 256) * k, w = 11 * k, P = a => a.map(([x, z]) => [c(x), c(z)]);
  const arc = (r, a0, a1, m) => { const s = new THREE.Shape(); const rr = r * k; s.absarc(0, 0, rr + w / 2, a0, a1, false); s.absarc(0, 0, rr - w / 2, a1, a0, true); const g = new THREE.ExtrudeGeometry(s, { depth: h, bevelEnabled: false, curveSegments: 160 }); g.rotateX(-Math.PI / 2); add(g, m, 0, y, 0, p); };
  const gap = (dz, r) => Math.asin(dz / r);
  arc(250, 0, Math.PI * 2, mB);
  let g = gap(28, 231); arc(231, -Math.PI + g, Math.PI - g, mB);
  g = gap(56, 211); arc(211, -Math.PI + g, Math.PI - g, mR);
  for (const s of [1, -1]) {
    const f = z => 256 + (z - 256) * s, L = (a, m) => line(P(a.map(([x, z]) => [x, f(z)])), m, w, h, y, p), N = (x, z, m) => node(c(x), c(f(z)), m, 16 * k, h * 1.25, y, p);
    L([[52, 200], [216, 200], [216, 127]], mR); L([[216, 173], [265, 173], [265, 122]], mR); L([[166, 200], [166, 163]], mR);
    N(216, 127, mR); N(265, 122, mR); N(166, 163, mR);
    L([[27, 228], [303, 228], [303, 89]], mB); L([[303, 168], [352, 168], [352, 117]], mB); N(303, 89, mB); N(352, 117, mB);
    L([[341, 256], [341, 209], [412, 209]], mB); N(412, 209, mB);
  }
  line(P([[6, 256], [436, 256]]), mB, w, h, y, p); node(c(436), c(256), mB, 16 * k, h * 1.25, y, p);
}
// processor
{
  const g = new THREE.Group(); root.add(g);
  add(rbox(9.6, .5, 9.6, .22), pad, 0, .25, 0, g); add(rbox(9.1, .2, 9.1, .1), padTop, 0, .55, 0, g);
  for (let i = -8; i <= 8; i++) for (const s of [1, -1]) { add(new THREE.BoxGeometry(.22, .14, .7), steel, i * .5, .1, s * 5.0, g); add(new THREE.BoxGeometry(.7, .14, .22), steel, s * 5.0, .1, i * .5, g); }
  add(new THREE.CylinderGeometry(4.15, 4.25, .5, 160), white, 0, .88, 0, g);
  emblem(g, 3.95, 1.13, .16, M(0x145c89), M(0xe4000f));
}

// ---------- stations
const ST = { shop: [-10.5, -9], ai: [10.5, -9], soft: [-10.5, 9], grow: [10.5, 9], pos: [-34, 0] };
const stations = {};
for (const [k, [x, z]] of Object.entries(ST)) {
  const g = new THREE.Group(); g.position.set(x, 0, z); root.add(g); stations[k] = g;
  add(rbox(7.6, .45, 7.6, .2), pad, 0, .22, 0, g); add(rbox(7.1, .16, 7.1, .08), padTop, 0, .48, 0, g);
  const rim = new THREE.Group(); g.add(rim); const e = 3.28; line([[-e, -e], [e, -e], [e, e], [-e, e], [-e, -e]], k === 'ai' || k === 'soft' || k === 'pos' ? glowB : glowR, .07, .05, .55, rim);
  for (let i = -6; i <= 6; i++) for (const s of [1, -1]) { add(new THREE.BoxGeometry(.2, .12, .55), steel, i * .5, .09, s * 3.98, g); add(new THREE.BoxGeometry(.55, .12, .2), steel, s * 3.98, .09, i * .5, g); }
}
// trunks processor -> stations
const trunk = (pts, m) => { line(pts, m, .2, .12); };
for (const sx of [1, -1]) for (const sz of [1, -1]) {
  const hot = (sx * sz > 0) ? glowR : glowB;
  trunk([[sx * 5.3, sz * 1.2], [sx * 10.5, sz * 1.2], [sx * 10.5, sz * 5.0]], hot);
  for (let i = 1; i < 4; i++) trunk([[sx * 5.3, sz * (1.2 + i * .55)], [sx * (10.5 - i * .55), sz * (1.2 + i * .55)], [sx * (10.5 - i * .55), sz * 5.0]], trace);
  for (let i = 1; i < 3; i++) trunk([[sx * 5.3, sz * (1.2 - i * .45)], [sx * (10.5 + i * .55), sz * (1.2 - i * .45)], [sx * (10.5 + i * .55), sz * 5.0]], trace);
  for (let i = 0; i < 4; i++) trunk([[sx * (1.2 + i * .55), sz * 5.3], [sx * (1.2 + i * .55), sz * (8 + i * .55)], [sx * 6.3, sz * (8 + i * .55)]], i === 1 ? hot : trace);
  for (let i = 0; i < 5; i++) trunk([[sx * 14.6, sz * (6.8 + i * .9)], [sx * (17 + i), sz * (6.8 + i * .9)], [sx * (17 + i), sz * (i % 2 ? 26 : 2.5 - i * .3)]], i === 2 ? hot : traceDim);
  for (let i = 0; i < 6; i++) { const x = sx * (8 + i * .9), z2 = sz * (17 + (i * 7 % 5)); trunk([[x, sz * 13.1], [x, z2]], i === 1 ? hot : traceDim); node(x, z2, i === 1 ? hot : trace); }
}
// seeded components
let seed = 7; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
const blocked = (x, z, r) => (Math.abs(x) < 6 + r && Math.abs(z) < 6 + r) || Object.values(ST).some(([a, b]) => Math.abs(x - a) < 4.6 + r && Math.abs(z - b) < 4.6 + r) || (Math.abs(z) < 5.5 && Math.abs(x + 34) > 99) || (Math.abs(z) < 5.5 && Math.abs(x) < 12.5) || (Math.abs(x) < 7 && Math.abs(z) < 11);
for (let i = 0; i < 420; i++) {
  const x = (rnd() - .5) * 90, z = (rnd() - .5) * 90, t = rnd(); if (blocked(x, z, .5)) continue;
  if (t < .3) { add(rbox(1 + rnd() * 1.8, .3, .8 + rnd(), .06), navy, x, .15, z); }
  else if (t < .5) { add(new THREE.CylinderGeometry(.32, .32, .55 + rnd() * .5, 28), t < .36 ? steel : pad, x, .35, z); }
  else { const L = 2 + Math.floor(rnd() * 7), s = rnd() < .5 ? 1 : -1, m = rnd() < .09 ? glowR : rnd() < .14 ? glowB : traceDim, d = rnd() < .5; const A = d ? [[x, z], [x + L * s, z], [x + L * s, z + 2 * s]] : [[x, z], [x, z + L * s], [x + 2 * s, z + L * s]]; if (A.some(([a, b]) => blocked(a, b, .3))) continue; line(A, m, .12, .07); node(x, z, m, .2, .1); node(A[2][0], A[2][1], m, .2, .1); }
}

// ---------- objects
const Y = .56;
{ // SHOP
  const g = stations.shop; const b = new THREE.Group(); b.position.set(-.5, Y, -.35); b.rotation.y = .42; g.add(b);
  const sh = new THREE.Shape(); sh.moveTo(-1.55, 0); sh.lineTo(1.55, 0); sh.lineTo(1.32, 3.3); sh.lineTo(-1.32, 3.3); sh.closePath();
  const bg = new THREE.ExtrudeGeometry(sh, { depth: 1.3, bevelEnabled: true, bevelSize: .14, bevelThickness: .14, bevelSegments: 8 }); bg.translate(0, .14, -.65); add(bg, blue, 0, 0, 0, b);
  for (const z of [.5, -.5]) { const t = add(new THREE.TorusGeometry(.72, .095, 20, 60, Math.PI), white, 0, 3.4, z, b); t.scale.y = 1.25; }
  const sm = add(new THREE.TorusGeometry(.72, .12, 20, 60, Math.PI), white, 0, 1.95, .82, b); sm.rotation.z = Math.PI;
  for (const x of [-.72, .72]) add(new THREE.SphereGeometry(.17, 28, 20), white, x, 2.02, .82, b);
  const bx = (w, h, d, x, y, z, r, m, tape) => { const c = new THREE.Group(); c.position.set(x, y, z); c.rotation.y = r; g.add(c); add(rbox(w, h, d, .09), m, 0, h / 2, 0, c); add(new THREE.BoxGeometry(w * .2, h + .02, d + .02), tape, 0, h / 2, 0, c); };
  bx(1.5, 1.15, 1.4, 2.05, Y, .15, -.25, white, red); bx(1.05, .8, 1.0, 1.95, Y + 1.15, .2, .2, red, white);
  const cd = new THREE.Group(); cd.position.set(.75, Y + .08, 2.25); cd.rotation.set(0, .35, 0); g.add(cd); const tilt = new THREE.Group(); tilt.rotation.x = -.95; cd.add(tilt);
  add(rbox(2.1, 1.32, .1, .05), M(0xc9d8e2, { roughness: 1, clearcoat: 0 }), 0, .6, 0, tilt); add(new THREE.BoxGeometry(2.1, .24, .02), navy, 0, .9, .055, tilt); add(rbox(.42, .3, .04, .02), red, -.65, .42, .06, tilt); add(rbox(.8, .09, .03, .01), sky, .45, .3, .06, tilt);
}
function bubble(w, h, d, m, tail) { const g = new THREE.Group(); const s = new THREE.Shape(), r = Math.min(w, h) * .32, x = w / 2, y = h / 2; s.moveTo(-x + r, -y); if (tail < 0) { s.lineTo(-x * .62, -y); s.lineTo(-x * .72, -y - h * .24); s.lineTo(-x * .18, -y); } else { s.lineTo(x * .18, -y); s.lineTo(x * .72, -y - h * .24); s.lineTo(x * .62, -y); } s.lineTo(x - r, -y); s.quadraticCurveTo(x, -y, x, -y + r); s.lineTo(x, y - r); s.quadraticCurveTo(x, y, x - r, y); s.lineTo(-x + r, y); s.quadraticCurveTo(-x, y, -x, y - r); s.lineTo(-x, -y + r); s.quadraticCurveTo(-x, -y, -x + r, -y); const e = new THREE.ExtrudeGeometry(s, { depth: d, bevelEnabled: true, bevelSize: .1, bevelThickness: .1, bevelSegments: 8, curveSegments: 24 }); e.translate(0, 0, -d / 2); add(e, m, 0, 0, 0, g); return g; }
{ // AI
  const g = stations.ai;
  const a = bubble(4, 2.5, .6, blue, -1); a.position.set(-.35, Y + 2.25, -.7); a.rotation.y = .28; g.add(a);
  [.5, 1.15, 1.65, .95, 1.35, .6].forEach((h, i) => add(new THREE.CapsuleGeometry(.13, h - .26 > 0 ? h - .26 : .05, 10, 24), white, -1.2 + i * .48, 0, .45, a));
  const b = bubble(2.3, 1.45, .5, white, 1); b.position.set(1.35, Y + 1.5, 1.35); b.rotation.y = .28; g.add(b);
  [-.5, 0, .5].forEach((x, i) => add(new THREE.SphereGeometry(.17, 28, 20), i == 1 ? red : blue, x, 0, .38, b));
  // chip
  const c = new THREE.Group(); c.position.set(-1.75, Y, 2.0); c.rotation.y = .28; g.add(c); add(rbox(1.5, .36, 1.5, .08), navy, 0, .26, 0, c); add(rbox(.8, .1, .8, .04), glowR, 0, .47, 0, c);
  for (let i = -2; i <= 2; i++) for (const s of [1, -1]) { add(new THREE.BoxGeometry(.12, .1, .3), steel, i * .28, .12, s * .85, c); add(new THREE.BoxGeometry(.3, .1, .12), steel, s * .85, .12, i * .28, c); }
}
{ // SOFTWARE
  const g = stations.soft; const w = new THREE.Group(); w.position.set(-.35, Y + 1.95, -.8); w.rotation.set(-.1, .3, 0); g.add(w);
  add(rbox(5, 3.5, .28, .12), white, 0, 0, 0, w); add(rbox(5.02, .55, .3, .12), blue, 0, 1.49, .01, w);
  [red, white, sky].forEach((m, i) => add(new THREE.SphereGeometry(.1, 24, 16), m, -2.15 + i * .32, 1.49, .17, w));
  add(rbox(1.15, 2.5, .08, .04), M(0xdcebf5), -1.75, -.2, .16, w); [0, 1, 2, 3].forEach(i => add(rbox(.8, .16, .06, .03), i == 1 ? red : sky, -1.75, .75 - i * .45, .23, w));
  [[-.35, 1.0, sky], [.75, 1.6, blue], [1.85, 1.3, red]].forEach(([x, h, m]) => add(rbox(.62, h, .16, .05), m, x, -1.35 + h / 2, .22, w));
  add(rbox(2.9, .2, .07, .03), M(0xb9d6e8), .75, .85, .17, w); add(rbox(2, .2, .07, .03), M(0xd3e5f0), .3, .52, .17, w);
  const p = new THREE.Group(); p.position.set(2.15, Y + 1.25, 1.35); p.rotation.set(-.1, .3, 0); g.add(p); add(rbox(1.3, 2.45, .22, .16), navy, 0, 0, 0, p); add(rbox(1.12, 2.2, .05, .08), sky, 0, 0, .1, p); add(rbox(.85, .7, .06, .06), white, 0, .55, .13, p); [0, 1, 2].forEach(i => add(rbox(.85, .18, .06, .03), i == 2 ? red : white, 0, -.1 - i * .32, .13, p));
  const br = new THREE.Group(); br.position.set(-1.25, Y + .62, 2.05); br.rotation.y = .3; g.add(br); const seg = (x1, y1, x2, y2, m) => { const L = Math.hypot(x2 - x1, y2 - y1); const o = add(new THREE.CapsuleGeometry(.13, L, 10, 24), m, (x1 + x2) / 2, (y1 + y2) / 2, 0, br); o.rotation.z = Math.atan2(y2 - y1, x2 - x1) - Math.PI / 2; };
  seg(-.65, .5, -1.1, 0, glowB); seg(-1.1, 0, -.65, -.45, glowB); seg(.65, .5, 1.1, 0, glowB); seg(1.1, 0, .65, -.45, glowB); seg(.2, .6, -.2, -.5, glowR);
}
{ // GROW
  const g = stations.grow; const s = new THREE.Group(); s.position.set(-1.1, Y, -.5); s.rotation.y = .32; g.add(s);
  [0, 1, 2].forEach(i => { const y = .48 + i * .98; add(rbox(3, .84, 2.3, .12), i == 1 ? blue : white, 0, y, 0, s); [0, 1, 2].forEach(j => add(new THREE.SphereGeometry(.085, 20, 14), j == 0 ? glowR : glowB, -1.15 + j * .28, y, 1.15, s)); [0, 1, 2, 3].forEach(j => add(rbox(.1, .42, .06, .03), navy, .35 + j * .25, y, 1.15, s)); });
  const c = new THREE.Group(); c.position.set(0, 4.05, 0); s.add(c); [[0, .15, 0, .98], [-.95, -.1, .05, .7], [.98, -.08, .05, .76], [-.4, .1, .45, .68], [.5, .15, .4, .72]].forEach(([x, y, z, r]) => add(new THREE.SphereGeometry(r, 48, 32), white, x, y, z, c)); 
  const b = new THREE.Group(); b.position.set(1.55, Y, 1.55); b.rotation.y = .32; g.add(b); [.8, 1.35, 2.0, 2.75].forEach((h, i) => add(rbox(.5, h, .5, .07), i == 3 ? red : i == 2 ? blue : sky, -1 + i * .66, h / 2, 0, b));
  const ln = [[-1, 1.15], [-.34, 1.7], [.32, 2.35], [.98, 3.15]]; for (let i = 0; i < 3; i++) { const [a, d] = ln[i], [e, f] = ln[i + 1], L = Math.hypot(e - a, f - d); const o = add(new THREE.CapsuleGeometry(.05, L, 8, 16), glowR, (a + e) / 2, (d + f) / 2, 0, b); o.rotation.z = Math.atan2(f - d, e - a) - Math.PI / 2; } ln.forEach(([x, y]) => add(new THREE.SphereGeometry(.12, 20, 14), glowR, x, y, 0, b));
}

{ // POS
  const g = stations.pos; const c = new THREE.Group(); c.position.set(-1.0, Y, -.4); c.rotation.y = .36; g.add(c);
  add(rbox(3.9, .8, 2.6, .14), navy, 0, .4, .2, c); add(rbox(3.3, .46, .1, .05), blue, 0, .4, 1.5, c); add(rbox(.7, .1, .1, .04), steel, 0, .42, 1.58, c);
  add(rbox(.5, 1.1, .4, .1), steel, 0, 1.2, -.4, c);
  const s = new THREE.Group(); s.position.set(0, 2.75, -.1); s.rotation.x = -.2; c.add(s); add(rbox(4.1, 2.7, .26, .14), white, 0, 0, 0, s); add(rbox(3.75, 2.35, .06, .06), navy, 0, 0, .13, s);
  for (let i = 0; i < 3; i++) for (let j = 0; j < 3; j++) add(rbox(.66, .56, .08, .06), [blue, sky, white, sky, red, blue, white, blue, sky][i * 3 + j], -1.4 + j * .76, .7 - i * .68, .18, s);
  for (let i = 0; i < 4; i++) add(rbox(1.15, .13, .05, .03), sky, 1.15, .85 - i * .3, .18, s); add(rbox(1.15, .46, .09, .07), red, 1.15, -.78, .18, s);
  const r = new THREE.Group(); r.position.set(2.05, Y, .9); r.rotation.y = .2; g.add(r); add(rbox(1.5, 1, 1.5, .14), white, 0, .5, 0, r); add(rbox(1.1, .06, .12, .02), navy, 0, 1.0, .2, r);
  const pc = new THREE.Mesh(new THREE.PlaneGeometry(1, 2.1, 1, 30), new THREE.MeshPhysicalMaterial({ color: 0xf2f6f9, side: THREE.DoubleSide, roughness: .8 })); const p = pc.geometry.attributes.position; for (let i = 0; i < p.count; i++) { const t = (p.getY(i) + 1.05) / 2.1; p.setZ(i, t * t * .8); p.setY(i, t * 1.9); } pc.geometry.computeVertexNormals(); pc.castShadow = true; pc.position.set(0, 1, .1); pc.rotation.y = 0; r.add(pc);
  const bar = new THREE.Group(); bar.position.set(.4, Y, 2.5); bar.rotation.y = .36; g.add(bar); add(rbox(2.5, .1, 1.1, .05), white, 0, .05, 0, bar); [0, .2, .3, .52, .62, .85, 1.0, 1.1, 1.35, 1.5, 1.7, 1.8, 2.0].forEach((x, i) => add(new THREE.BoxGeometry(i % 3 ? .06 : .12, .03, .75), navy, -1 + x, .11, 0, bar));
}
// lights
const key = new THREE.DirectionalLight(0xfff6ee, 2.35); scene.add(key); scene.add(key.target); key.castShadow = true; key.shadow.mapSize.set(4096, 4096); key.shadow.bias = -.0004; key.shadow.normalBias = .03; key.shadow.radius = 6;
const rimL = new THREE.DirectionalLight(0x4fb4ff, .5); scene.add(rimL); scene.add(rimL.target);
const cam = new THREE.PerspectiveCamera(30, W / H, .1, 300);
const C = {
  cover: { t: [0, 0, 0], d: [0, 62, 50], fov: 34, shift: -.17, fog: [74, 112], s: 26 },
  shop: { at: 'shop', d: [6, 11, 19], fov: 27, shift: -.112 }, ai: { at: 'ai', d: [5, 10.5, 19], fov: 27, shift: -.112 },
  soft: { at: 'soft', d: [6, 11, 19], fov: 27, shift: -.112 }, grow: { at: 'grow', d: [6, 11, 19], fov: 27, shift: -.112 },
  pos: { at: 'pos', d: [5, 8.5, 19], fov: 21, shift: -.1, sx: -.24 },
  back: { t: [.5, 0, 0], d: [-9, 15, 19], fov: 33, shift: -.27, fog: [27, 50], s: 14 },
}[shot];
const t = C.at ? [ST[C.at][0], 1.9, ST[C.at][1]] : C.t; const k = C.at ? 1.15 : 1;
cam.fov = C.fov; cam.position.set(t[0] + C.d[0] * k, t[1] + C.d[1] * k, t[2] + C.d[2] * k); cam.lookAt(...t);
cam.setViewOffset(W, H, (C.sx || 0) * W, C.shift * H, W, H); cam.updateProjectionMatrix();
const fog = C.fog || [25, 42]; scene.fog = new THREE.Fog(BG, ...fog);
key.target.position.set(...t); key.position.set(t[0] - 10, 24, t[2] + 9); const sz = C.s || 12; Object.assign(key.shadow.camera, { left: -sz, right: sz, top: sz, bottom: -sz, near: 1, far: 70 }); key.shadow.camera.updateProjectionMatrix();
rimL.target.position.set(...t); rimL.position.set(t[0] + 14, 9, t[2] - 14);

const rt = new THREE.WebGLRenderTarget(W, H, { type: THREE.HalfFloatType, samples: 4 });
const comp = new EffectComposer(renderer, rt); comp.addPass(new RenderPass(scene, cam)); comp.addPass(new UnrealBloomPass(new THREE.Vector2(W, H), +(q.get('b')||.16), .55, 1.0)); comp.addPass(new OutputPass());
comp.render(); document.title = 'done';
