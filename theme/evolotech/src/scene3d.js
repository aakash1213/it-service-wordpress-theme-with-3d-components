/**
 * EvoloTech 3D scenes (Three.js) for a light background. Bundled to assets/js/scene3d.js with esbuild.
 *
 * Any element with data-evt-scene="morph|circuit|core|globe|cube|bubbles|wave|bag" gets a WebGL scene.
 * - morph:   particles sampled from the logo icon morphing into sphere, torus and wave (home hero).
 * - circuit: a 3D take on the EvoloTech logo (rings + circuit traces with travelling pulses).
 * - bubbles: chat bubbles orbiting a bot (AI chatbot, WhatsApp bot).
 * - wave:    circular voice visualiser (voice & AI calling agents).
 * - bag:     shopping bag with orbiting product cards (Shopify / e-commerce).
 * - globe, cube, core: supporting scenes.
 * Scenes start lazily, pause off-screen or in hidden tabs, render one still frame for
 * reduced-motion visitors and leave the CSS fallback in place without WebGL.
 */
import {
	WebGLRenderer, Scene, PerspectiveCamera, Group, Color, Vector3, Sphere, Clock,
	IcosahedronGeometry, OctahedronGeometry, TorusGeometry, BoxGeometry, SphereGeometry, CylinderGeometry,
	CapsuleGeometry, ConeGeometry, BufferGeometry, EdgesGeometry, Float32BufferAttribute, TubeGeometry,
	CurvePath, LineCurve3, QuadraticBezierCurve3,
	MeshStandardMaterial, MeshBasicMaterial, LineBasicMaterial, PointsMaterial,
	Mesh, LineSegments, Line, Points, AmbientLight, PointLight, DirectionalLight, HemisphereLight,
	CanvasTexture, SRGBColorSpace, MathUtils,
} from 'three';

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isSmall = () => window.innerWidth < 900;

function cssColor(name, fallback) {
	const v = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
	try { return new Color(v || fallback); } catch (e) { return new Color(fallback); }
}

function webglAvailable() {
	try {
		const c = document.createElement('canvas');
		return !!(window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl')));
	} catch (e) {
		return false;
	}
}

function dotTexture() {
	const c = document.createElement('canvas');
	c.width = c.height = 64;
	const g = c.getContext('2d');
	const grd = g.createRadialGradient(32, 32, 0, 32, 32, 32);
	grd.addColorStop(0, 'rgba(255,255,255,1)');
	grd.addColorStop(0.5, 'rgba(255,255,255,0.8)');
	grd.addColorStop(1, 'rgba(255,255,255,0)');
	g.fillStyle = grd;
	g.fillRect(0, 0, 64, 64);
	const t = new CanvasTexture(c);
	t.colorSpace = SRGBColorSpace;
	return t;
}

/** Soft coloured dust for depth (normal blending so it shows on white). */
function particles(count, spread, colors, size, opacity = 0.55) {
	const pos = new Float32Array(count * 3);
	const col = new Float32Array(count * 3);
	for (let i = 0; i < count; i++) {
		const r = spread * (0.45 + 0.55 * Math.cbrt(Math.random()));
		const th = Math.random() * Math.PI * 2;
		const ph = Math.acos(2 * Math.random() - 1);
		pos.set([r * Math.sin(ph) * Math.cos(th), r * Math.sin(ph) * Math.sin(th) * 0.75, r * Math.cos(ph)], i * 3);
		const c = colors[i % colors.length];
		col.set([c.r, c.g, c.b], i * 3);
	}
	const geo = new BufferGeometry();
	geo.setAttribute('position', new Float32BufferAttribute(pos, 3));
	geo.setAttribute('color', new Float32BufferAttribute(col, 3));
	return new Points(geo, new PointsMaterial({ size, map: dotTexture(), vertexColors: true, transparent: true, depthWrite: false, opacity }));
}

const std = (color, extra = {}) => new MeshStandardMaterial({ color, roughness: 0.35, metalness: 0.15, ...extra });

/* ------------------------------------------------------------- circuit */

function buildCircuit(ctx) {
	const { scene, blue, red, navy, maroon } = ctx;
	const R = 2.2;
	const group = new Group();
	scene.add(group);

	// Logo rings: outer split navy/blue, middle navy/blue, inner maroon/red.
	const ring = (radius, tube, color, start, len, z) => {
		const m = new Mesh(new TorusGeometry(radius, tube, 16, 160, len), std(color));
		m.rotation.z = start;
		m.position.z = z;
		group.add(m);
		return m;
	};
	ring(R * 1.0, 0.055, navy, 0, Math.PI, 0);
	ring(R * 1.0, 0.055, blue, Math.PI, Math.PI, 0);
	ring(R * 0.9, 0.05, navy, 0.08, Math.PI - 0.16, 0.05);
	ring(R * 0.9, 0.05, blue, Math.PI + 0.08, Math.PI - 0.16, 0.05);
	ring(R * 0.79, 0.05, maroon, 0.12, Math.PI - 0.24, 0.1);
	ring(R * 0.79, 0.05, red, Math.PI + 0.12, Math.PI - 0.24, 0.1);

	// Circuit traces (logo coordinates, unit radius), mirrored for the lower half.
	const top = [
		{ c: maroon, z: 0.18, p: [[-0.72, 0.28], [-0.2, 0.28], [-0.2, 0.62]], nodes: [[-0.2, 0.62]] },
		{ c: maroon, z: 0.18, p: [[-0.42, 0.28], [-0.42, 0.45]], nodes: [[-0.42, 0.45]] },
		{ c: maroon, z: 0.18, p: [[-0.2, 0.36], [-0.05, 0.36], [-0.05, 0.6]], nodes: [[-0.05, 0.6]] },
		{ c: navy, z: 0.26, p: [[-0.86, 0.12], [0.16, 0.12], [0.16, 0.78]], nodes: [[0.16, 0.78]] },
		{ c: navy, z: 0.26, p: [[0.16, 0.45], [0.36, 0.45], [0.36, 0.64]], nodes: [[0.36, 0.64]] },
		{ c: navy, z: 0.3, p: [[0.3, 0], [0.3, 0.22], [0.66, 0.22]], nodes: [[0.66, 0.22]] },
	];
	const traces = [];
	const addTrace = (t, mirror) => {
		const pts = t.p.map(([x, y]) => new Vector3(x * R, (mirror ? -y : y) * R, t.z));
		const path = new CurvePath();
		for (let i = 0; i < pts.length - 1; i++) {
			path.add(new LineCurve3(pts[i], pts[i + 1]));
		}
		const color = mirror ? (t.c === maroon ? red : blue) : t.c;
		group.add(new Mesh(new TubeGeometry(path, 48, 0.045, 8, false), std(color)));
		t.nodes.forEach(([x, y]) => {
			const n = new Mesh(new SphereGeometry(0.12, 20, 20), std(color, { roughness: 0.25 }));
			n.position.set(x * R, (mirror ? -y : y) * R, t.z);
			group.add(n);
		});
		traces.push({ path, color });
	};
	top.forEach((t) => addTrace(t, false));
	top.forEach((t) => addTrace(t, true));
	// Central bus and right-hand node.
	const bus = new CurvePath();
	bus.add(new LineCurve3(new Vector3(-0.95 * R, 0, 0.3), new Vector3(0.82 * R, 0, 0.3)));
	group.add(new Mesh(new TubeGeometry(bus, 32, 0.05, 8, false), std(navy)));
	const hub = new Mesh(new SphereGeometry(0.14, 24, 24), std(navy));
	hub.position.set(0.82 * R, 0, 0.3);
	group.add(hub);
	traces.push({ path: bus, color: navy });

	// Pulses travelling along traces.
	const pulses = traces.map((t, i) => {
		const m = new Mesh(new SphereGeometry(0.06, 12, 12), new MeshBasicMaterial({ color: i % 2 ? 0xffffff : 0xffd2d5 }));
		group.add(m);
		return { m, path: t.path, off: Math.random(), speed: 0.18 + Math.random() * 0.2 };
	});

	// Translucent backing disc and outer orbit.
	const disc = new Mesh(new SphereGeometry(R * 1.12, 48, 48), new MeshBasicMaterial({ color: 0xe6f0f7, transparent: true, opacity: 0.45, depthWrite: false }));
	disc.scale.z = 0.05;
	disc.position.z = -0.3;
	group.add(disc);
	const orbit = new Mesh(new TorusGeometry(R * 1.35, 0.012, 8, 200), new MeshBasicMaterial({ color: blue, transparent: true, opacity: 0.35 }));
	orbit.rotation.x = Math.PI / 2.4;
	scene.add(orbit);
	const sat = new Mesh(new OctahedronGeometry(0.16), std(red, { flatShading: true }));
	scene.add(sat);
	const dust = particles(isSmall() ? 160 : 320, 6, [blue, red, navy], 0.06, 0.5);
	scene.add(dust);

	ctx.layout = () => { group.scale.setScalar(ctx.width < 420 ? 0.86 : 1); };
	ctx.tick = (t) => {
		group.rotation.y = Math.sin(t * 0.45) * 0.5 + ctx.pointer.x * 0.35;
		group.rotation.x = Math.sin(t * 0.3) * 0.12 + ctx.pointer.y * 0.2;
		group.position.y = Math.sin(t * 0.9) * 0.08;
		pulses.forEach((p) => p.m.position.copy(p.path.getPointAt((t * p.speed + p.off) % 1)));
		orbit.rotation.z = t * 0.2;
		const a = t * 0.6;
		sat.position.set(Math.cos(a) * R * 1.35, Math.sin(a) * R * 1.35 * Math.cos(Math.PI / 2.4), Math.sin(a) * R * 1.35 * Math.sin(Math.PI / 2.4));
		sat.rotation.x = sat.rotation.y = t * 1.5;
		dust.rotation.y = t * 0.03;
	};
	ctx.camera.position.set(0, 0, 8.4);
}

/* --------------------------------------------------------------- core */

function buildCore(ctx) {
	const { scene, blue, red, navy } = ctx;
	const group = new Group();
	scene.add(group);
	const core = new Mesh(new IcosahedronGeometry(1.2, 1), std(blue, { flatShading: true, metalness: 0.3 }));
	group.add(core);
	const wire = new LineSegments(new EdgesGeometry(new IcosahedronGeometry(1.7, 1)), new LineBasicMaterial({ color: red, transparent: true, opacity: 0.6 }));
	group.add(wire);
	[[2.4, navy, 1.2], [2.9, red, -0.8]].forEach(([r, c, rx]) => {
		const m = new Mesh(new TorusGeometry(r, 0.02, 8, 160), new MeshBasicMaterial({ color: c, transparent: true, opacity: 0.6 }));
		m.rotation.x = rx;
		group.add(m);
	});
	scene.add(particles(300, 7, [blue, red], 0.07));
	ctx.tick = (t, dt) => {
		core.rotation.x += dt * 0.3;
		core.rotation.y += dt * 0.4;
		wire.rotation.y -= dt * 0.2;
		group.rotation.y = ctx.pointer.x * 0.4;
		group.rotation.x = ctx.pointer.y * 0.2;
	};
	ctx.camera.position.set(0, 0, 8.5);
}

/* -------------------------------------------------------------- globe */

function latLngToVec(lat, lng, r) {
	const phi = MathUtils.degToRad(90 - lat);
	const theta = MathUtils.degToRad(lng + 180);
	return new Vector3(-r * Math.sin(phi) * Math.cos(theta), r * Math.cos(phi), r * Math.sin(phi) * Math.sin(theta));
}

function buildGlobe(ctx, el) {
	const { scene, blue, red, navy } = ctx;
	const R = 2;
	const globe = new Group();
	scene.add(globe);
	globe.add(new Mesh(new SphereGeometry(R * 0.985, 48, 48), new MeshStandardMaterial({ color: 0xf2f7fb, roughness: 0.9 })));
	const count = isSmall() ? 1400 : 2400;
	const pos = new Float32Array(count * 3);
	const col = new Float32Array(count * 3);
	const tmp = new Color();
	for (let i = 0; i < count; i++) {
		const y = 1 - (i / (count - 1)) * 2;
		const rad = Math.sqrt(1 - y * y);
		const th = Math.PI * (3 - Math.sqrt(5)) * i;
		pos.set([Math.cos(th) * rad * R, y * R, Math.sin(th) * rad * R], i * 3);
		tmp.copy(blue).lerp(navy, (y + 1) / 2);
		col.set([tmp.r, tmp.g, tmp.b], i * 3);
	}
	const dg = new BufferGeometry();
	dg.setAttribute('position', new Float32BufferAttribute(pos, 3));
	dg.setAttribute('color', new Float32BufferAttribute(col, 3));
	globe.add(new Points(dg, new PointsMaterial({ size: 0.05, map: dotTexture(), vertexColors: true, transparent: true, depthWrite: false })));
	const lat = parseFloat(el.dataset.lat) || 18.52;
	const lng = parseFloat(el.dataset.lng) || 73.86;
	const hq = latLngToVec(lat, lng, R);
	const marker = new Mesh(new SphereGeometry(0.08, 16, 16), new MeshBasicMaterial({ color: red }));
	marker.position.copy(hq);
	globe.add(marker);
	const pulse = new Mesh(new TorusGeometry(0.13, 0.014, 8, 48), new MeshBasicMaterial({ color: red, transparent: true }));
	pulse.position.copy(hq);
	pulse.lookAt(hq.clone().multiplyScalar(2));
	globe.add(pulse);
	const hubs = [[51.5, -0.12], [40.7, -74], [25.2, 55.3], [1.35, 103.8], [-33.9, 151.2], [37.8, -122.4], [52.5, 13.4], [28.6, 77.2], [19.07, 72.88], [12.97, 77.59]];
	const travellers = [];
	hubs.forEach(([la, ln], i) => {
		const end = latLngToVec(la, ln, R);
		const mid = hq.clone().add(end).multiplyScalar(0.5);
		mid.setLength(R + hq.distanceTo(end) * 0.45);
		const curve = new QuadraticBezierCurve3(hq, mid, end);
		globe.add(new Line(new BufferGeometry().setFromPoints(curve.getPoints(64)), new LineBasicMaterial({ color: i % 2 ? red : blue, transparent: true, opacity: 0.7 })));
		const dot = new Mesh(new SphereGeometry(0.035, 8, 8), new MeshBasicMaterial({ color: i % 2 ? red : navy }));
		globe.add(dot);
		travellers.push({ curve, dot, off: Math.random() });
		const city = new Mesh(new SphereGeometry(0.04, 8, 8), new MeshBasicMaterial({ color: navy }));
		city.position.copy(end);
		globe.add(city);
	});
	const baseY = -MathUtils.degToRad(lng + 90);
	ctx.tick = (t) => {
		globe.rotation.y = baseY + Math.sin(t * 0.15) * 0.9 + ctx.pointer.x * 0.4;
		globe.rotation.x = MathUtils.degToRad(lat) * 0.6 + ctx.pointer.y * 0.2;
		pulse.scale.setScalar(1 + ((t * 0.8) % 1) * 2.5);
		pulse.material.opacity = 1 - ((t * 0.8) % 1);
		travellers.forEach((tr) => tr.dot.position.copy(tr.curve.getPoint((t * 0.25 + tr.off) % 1)));
	};
	ctx.camera.position.set(0, 0, 6.2);
}

/* --------------------------------------------------------------- cube */

function buildCube(ctx) {
	const { scene, blue, red, navy } = ctx;
	const group = new Group();
	scene.add(group);
	const box = new BoxGeometry(2.3, 2.3, 2.3);
	group.add(new Mesh(box, new MeshStandardMaterial({ color: blue, transparent: true, opacity: 0.12, depthWrite: false })));
	group.add(new LineSegments(new EdgesGeometry(box), new LineBasicMaterial({ color: navy })));
	const outer = new LineSegments(new EdgesGeometry(new BoxGeometry(3.1, 3.1, 3.1)), new LineBasicMaterial({ color: red, transparent: true, opacity: 0.5 }));
	group.add(outer);
	const inner = new Mesh(new IcosahedronGeometry(0.8, 0), std(red, { flatShading: true }));
	group.add(inner);
	const ring = new Mesh(new TorusGeometry(2.6, 0.02, 8, 160), new MeshBasicMaterial({ color: blue, transparent: true, opacity: 0.6 }));
	ring.rotation.x = Math.PI / 2.3;
	scene.add(ring);
	scene.add(particles(200, 5.5, [blue, red, navy], 0.06));
	group.rotation.set(-0.4, 0.7, 0);
	ctx.tick = (t, dt) => {
		group.rotation.y += dt * 0.3;
		group.rotation.x = -0.4 + Math.sin(t * 0.5) * 0.15 + ctx.pointer.y * 0.3;
		outer.rotation.y -= dt * 0.5;
		inner.rotation.x += dt * 0.8;
		inner.rotation.y += dt * 0.6;
		ring.rotation.z += dt * 0.25;
	};
	ctx.camera.position.set(0, 0, 8);
}

/* ------------------------------------------------------------ bubbles */

function bubble(color, w = 1.6, dots = true) {
	const g = new Group();
	const body = new Mesh(new CapsuleGeometry(0.42, w - 0.84, 8, 24), std(color, { roughness: 0.3 }));
	body.rotation.z = Math.PI / 2;
	body.scale.set(1, 1, 0.45);
	g.add(body);
	const tail = new Mesh(new ConeGeometry(0.16, 0.36, 16), std(color));
	tail.position.set(-w / 2 + 0.3, -0.42, 0);
	tail.rotation.z = Math.PI * 0.85;
	g.add(tail);
	if (dots) {
		[-0.3, 0, 0.3].forEach((x) => {
			const d = new Mesh(new SphereGeometry(0.08, 12, 12), new MeshBasicMaterial({ color: 0xffffff }));
			d.position.set(x, 0, 0.22);
			g.add(d);
		});
	}
	return g;
}

function buildBubbles(ctx, el) {
	const { scene, blue, red, navy } = ctx;
	const wa = el.dataset.variant === 'whatsapp';
	const green = new Color(0x25d366);
	const main = wa ? green : blue;
	// Bot head.
	const bot = new Group();
	scene.add(bot);
	const head = new Mesh(new CapsuleGeometry(0.75, 0.5, 8, 32), std(0xffffff, { roughness: 0.25 }));
	head.rotation.z = Math.PI / 2;
	bot.add(head);
	const visor = new Mesh(new CapsuleGeometry(0.42, 0.55, 8, 24), std(navy, { roughness: 0.2, metalness: 0.4 }));
	visor.rotation.z = Math.PI / 2;
	visor.scale.set(1, 1, 0.5);
	visor.position.z = 0.55;
	bot.add(visor);
	const eyes = [-0.3, 0.3].map((x) => {
		const e = new Mesh(new SphereGeometry(0.1, 16, 16), new MeshBasicMaterial({ color: wa ? green : 0x7fd3ff }));
		e.position.set(x, 0.02, 0.78);
		bot.add(e);
		return e;
	});
	const antenna = new Mesh(new CylinderGeometry(0.03, 0.03, 0.4), std(navy));
	antenna.position.y = 0.95;
	bot.add(antenna);
	const tip = new Mesh(new SphereGeometry(0.1, 16, 16), std(red, { emissive: red, emissiveIntensity: 0.4 }));
	tip.position.y = 1.18;
	bot.add(tip);
	// Orbiting bubbles.
	const colors = [main, red, navy, main, 0xffffff];
	const bubbles = colors.map((c, i) => {
		const b = bubble(c, 1.2 + (i % 3) * 0.35, c !== 0xffffff);
		b.scale.setScalar(0.75);
		scene.add(b);
		return { b, r: 2.3 + (i % 2) * 0.5, speed: 0.25 + i * 0.04, off: (i / colors.length) * Math.PI * 2, tilt: (i % 2 ? 0.35 : -0.3) };
	});
	const ring = new Mesh(new TorusGeometry(2.5, 0.015, 8, 160), new MeshBasicMaterial({ color: main, transparent: true, opacity: 0.4 }));
	ring.rotation.x = Math.PI / 2.2;
	scene.add(ring);
	scene.add(particles(160, 5, [main, red, navy], 0.06));
	ctx.tick = (t) => {
		bot.rotation.y = Math.sin(t * 0.6) * 0.5 + ctx.pointer.x * 0.4;
		bot.rotation.x = ctx.pointer.y * 0.2;
		bot.position.y = Math.sin(t * 1.2) * 0.1;
		const blink = (t % 4) > 3.85 ? 0.15 : 1;
		eyes.forEach((e) => { e.scale.y = blink; });
		bubbles.forEach((o) => {
			const a = t * o.speed + o.off;
			o.b.position.set(Math.cos(a) * o.r, Math.sin(a * 1.3) * 0.9 + o.tilt, Math.sin(a) * o.r * 0.6);
			o.b.rotation.y = -a * 0.3;
		});
	};
	ctx.camera.position.set(0, 0.2, 7.6);
}

/* --------------------------------------------------------------- wave */

function buildWave(ctx) {
	const { scene, blue, red, navy } = ctx;
	const n = isSmall() ? 48 : 72;
	const bars = [];
	const ring = new Group();
	scene.add(ring);
	for (let i = 0; i < n; i++) {
		const a = (i / n) * Math.PI * 2;
		const m = new Mesh(new BoxGeometry(0.09, 1, 0.09), std(new Color().copy(blue).lerp(red, (Math.sin(a * 2) + 1) / 2)));
		m.position.set(Math.cos(a) * 1.9, Math.sin(a) * 1.9, 0);
		m.rotation.z = a - Math.PI / 2;
		ring.add(m);
		bars.push({ m, a });
	}
	const mic = new Group();
	scene.add(mic);
	const capsule = new Mesh(new CapsuleGeometry(0.42, 0.7, 8, 32), std(navy, { metalness: 0.4, roughness: 0.25 }));
	mic.add(capsule);
	const grille = new LineSegments(new EdgesGeometry(new CapsuleGeometry(0.45, 0.7, 4, 12)), new LineBasicMaterial({ color: 0xffffff, transparent: true, opacity: 0.35 }));
	mic.add(grille);
	const stand = new Mesh(new TorusGeometry(0.62, 0.05, 12, 48, Math.PI), std(blue));
	stand.rotation.z = Math.PI;
	stand.position.y = -0.2;
	mic.add(stand);
	const stem = new Mesh(new CylinderGeometry(0.05, 0.05, 0.5), std(blue));
	stem.position.y = -1.05;
	mic.add(stem);
	const pulses = [0, 1, 2].map((i) => {
		const p = new Mesh(new TorusGeometry(1.2, 0.02, 8, 96), new MeshBasicMaterial({ color: i % 2 ? red : blue, transparent: true }));
		scene.add(p);
		return p;
	});
	scene.add(particles(160, 5, [blue, red], 0.06));
	ctx.tick = (t) => {
		bars.forEach((b, i) => {
			const h = 0.25 + Math.abs(Math.sin(t * 3 + b.a * 3) * Math.sin(t * 1.3 + i * 0.4)) * 1.1;
			b.m.scale.y = h;
			b.m.position.set(Math.cos(b.a) * (1.9 + h / 2), Math.sin(b.a) * (1.9 + h / 2), 0);
		});
		ring.rotation.z = t * 0.1;
		ring.rotation.y = Math.sin(t * 0.4) * 0.35 + ctx.pointer.x * 0.4;
		ring.rotation.x = ctx.pointer.y * 0.3;
		mic.rotation.y = Math.sin(t * 0.8) * 0.6;
		pulses.forEach((p, i) => {
			const k = (t * 0.5 + i / 3) % 1;
			p.scale.setScalar(0.6 + k * 1.6);
			p.material.opacity = 0.6 * (1 - k);
		});
	};
	ctx.camera.position.set(0, 0, 8.2);
}

/* ---------------------------------------------------------------- bag */

function buildBag(ctx) {
	const { scene, blue, red, navy } = ctx;
	const green = new Color(0x5e8e3e);
	const bag = new Group();
	scene.add(bag);
	const body = new Mesh(new BoxGeometry(1.9, 2.1, 0.8), std(green, { roughness: 0.45 }));
	bag.add(body);
	const flap = new Mesh(new BoxGeometry(1.92, 0.18, 0.82), std(new Color(0x4a7330)));
	flap.position.y = 1.0;
	bag.add(flap);
	const handle = new Mesh(new TorusGeometry(0.5, 0.07, 12, 48, Math.PI), std(navy));
	handle.position.y = 1.1;
	bag.add(handle);
	const badge = new Mesh(new CylinderGeometry(0.42, 0.42, 0.06, 40), std(0xffffff));
	badge.rotation.x = Math.PI / 2;
	badge.position.z = 0.43;
	bag.add(badge);
	const tick = new Mesh(new TorusGeometry(0.22, 0.05, 8, 32, Math.PI * 1.2), std(green));
	tick.position.z = 0.47;
	tick.rotation.z = Math.PI * 1.1;
	bag.add(tick);
	// Orbiting product cards and coins.
	const items = [];
	const cardColors = [blue, red, navy, blue, red];
	cardColors.forEach((c, i) => {
		const card = new Group();
		const plate = new Mesh(new BoxGeometry(0.9, 1.1, 0.06), std(0xffffff));
		card.add(plate);
		const img = new Mesh(new BoxGeometry(0.72, 0.52, 0.02), std(c));
		img.position.set(0, 0.16, 0.04);
		card.add(img);
		const line = new Mesh(new BoxGeometry(0.5, 0.08, 0.02), std(0xd5e0e8));
		line.position.set(-0.08, -0.25, 0.04);
		card.add(line);
		const price = new Mesh(new BoxGeometry(0.28, 0.1, 0.02), std(red));
		price.position.set(-0.19, -0.4, 0.04);
		card.add(price);
		scene.add(card);
		items.push({ o: card, r: 2.5, speed: 0.3, off: (i / cardColors.length) * Math.PI * 2, y: (i % 2 ? 0.6 : -0.5) });
	});
	[0, 1, 2].forEach((i) => {
		const coin = new Mesh(new CylinderGeometry(0.22, 0.22, 0.06, 32), std(0xf4b63f, { metalness: 0.6, roughness: 0.25 }));
		coin.rotation.x = Math.PI / 2;
		scene.add(coin);
		items.push({ o: coin, r: 1.7, speed: -0.5, off: i * 2.1, y: 1.4 - i * 0.2, spin: true });
	});
	const ring = new Mesh(new TorusGeometry(2.5, 0.015, 8, 160), new MeshBasicMaterial({ color: blue, transparent: true, opacity: 0.35 }));
	ring.rotation.x = Math.PI / 2.2;
	scene.add(ring);
	scene.add(particles(160, 5, [blue, red, green], 0.06));
	ctx.tick = (t) => {
		bag.rotation.y = Math.sin(t * 0.5) * 0.6 + ctx.pointer.x * 0.4;
		bag.rotation.x = 0.1 + ctx.pointer.y * 0.15;
		bag.position.y = Math.sin(t * 1.1) * 0.1 - 0.1;
		items.forEach((it) => {
			const a = t * it.speed + it.off;
			it.o.position.set(Math.cos(a) * it.r, it.y + Math.sin(a * 2) * 0.15, Math.sin(a) * it.r * 0.6);
			if (it.spin) { it.o.rotation.z = t * 2; } else { it.o.rotation.y = -a + Math.PI / 2; }
		});
	};
	ctx.camera.position.set(0, 0.3, 7.8);
}


/* -------------------------------------------------------------- morph */

/**
 * Particle logo morph: thousands of particles sampled from the EvoloTech icon
 * (keeping each pixel's colour) morph into a sphere, a torus and a flowing wave,
 * then reassemble into the logo. The pointer pushes particles away.
 */
function buildMorph(ctx, el) {
	const { scene, blue, red, navy } = ctx;
	const N = isSmall() ? 1800 : 3200;
	const geo = new BufferGeometry();
	geo.setAttribute('position', new Float32BufferAttribute(new Float32Array(N * 3), 3));
	geo.setAttribute('color', new Float32BufferAttribute(new Float32Array(N * 3), 3));
	// Float32BufferAttribute copies its input, so write into the attribute arrays directly.
	const pos = geo.attributes.position.array;
	const col = geo.attributes.color.array;
	geo.boundingSphere = new Sphere(new Vector3(), 4.5);
	const points = new Points(geo, new PointsMaterial({ size: isSmall() ? 0.085 : 0.072, map: dotTexture(), vertexColors: true, transparent: true, depthWrite: false, opacity: 0.95 }));
	const group = new Group();
	group.add(points);
	scene.add(group);

	// Orbit rings for depth.
	const ring1 = new Mesh(new TorusGeometry(3.05, 0.012, 8, 200), new MeshBasicMaterial({ color: blue, transparent: true, opacity: 0.35 }));
	ring1.rotation.x = Math.PI / 2.3;
	const ring2 = new Mesh(new TorusGeometry(3.4, 0.01, 8, 200), new MeshBasicMaterial({ color: red, transparent: true, opacity: 0.25 }));
	ring2.rotation.set(Math.PI / 1.9, 0.4, 0);
	scene.add(ring1, ring2);
	const sat = new Mesh(new OctahedronGeometry(0.13), std(red, { flatShading: true }));
	scene.add(sat);

	// Shape targets.
	const shapes = [];
	const shapeCols = [];
	const tmp = new Color();
	const gradientCols = new Float32Array(N * 3);
	for (let i = 0; i < N; i++) {
		tmp.copy(blue).lerp(i % 5 === 0 ? red : navy, (i % 7) / 7);
		gradientCols.set([tmp.r, tmp.g, tmp.b], i * 3);
	}
	// Sphere (Fibonacci).
	const sphere = new Float32Array(N * 3);
	for (let i = 0; i < N; i++) {
		const y = 1 - (i / (N - 1)) * 2;
		const r = Math.sqrt(1 - y * y);
		const th = Math.PI * (3 - Math.sqrt(5)) * i;
		sphere.set([Math.cos(th) * r * 2.3, y * 2.3, Math.sin(th) * r * 2.3], i * 3);
	}
	// Torus.
	const torus = new Float32Array(N * 3);
	for (let i = 0; i < N; i++) {
		const u = (i / N) * Math.PI * 2 * 24;
		const v = (i / N) * Math.PI * 2;
		const R = 1.9 + 0.65 * Math.cos(u);
		torus.set([R * Math.cos(v), 0.65 * Math.sin(u), R * Math.sin(v)], i * 3);
	}
	// Wave grid (animated in tick).
	const side = Math.ceil(Math.sqrt(N));
	const wave = new Float32Array(N * 3);
	for (let i = 0; i < N; i++) {
		const gx = (i % side) / (side - 1) - 0.5;
		const gz = Math.floor(i / side) / (side - 1) - 0.5;
		wave.set([gx * 4.9, 0, gz * 4.9], i * 3);
	}

	let logo = null;
	let logoCols = null;
	const img = new Image();
	img.onload = () => {
		const S = 150;
		const c = document.createElement('canvas');
		c.width = c.height = S;
		const g = c.getContext('2d');
		g.drawImage(img, 0, 0, S, S);
		const data = g.getImageData(0, 0, S, S).data;
		const px = [];
		for (let y = 0; y < S; y++) {
			for (let x = 0; x < S; x++) {
				const k = (y * S + x) * 4;
				if (data[k + 3] > 120) {
					px.push([x, y, data[k] / 255, data[k + 1] / 255, data[k + 2] / 255]);
				}
			}
		}
		logo = new Float32Array(N * 3);
		logoCols = new Float32Array(N * 3);
		for (let i = 0; i < N; i++) {
			const p = px[Math.floor(Math.random() * px.length)];
			const lc = new Color().setRGB(p[2], p[3], p[4], SRGBColorSpace);
			logo.set([(p[0] / S - 0.5) * 5 + (Math.random() - 0.5) * 0.03, -(p[1] / S - 0.5) * 5 + (Math.random() - 0.5) * 0.03, (Math.random() - 0.5) * 0.3], i * 3);
			logoCols.set([lc.r, lc.g, lc.b], i * 3);
		}
		pos.set(logo);
		col.set(logoCols);
		geo.attributes.position.needsUpdate = true;
		geo.attributes.color.needsUpdate = true;
		shapes.push(logo, sphere, torus, wave);
		shapeCols.push(logoCols, gradientCols, gradientCols, gradientCols);
	};
	img.src = el.dataset.icon || '';

	const HOLD = 3.6;
	const MORPH = 1.8;
	const ease = (x) => (x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2);
	const cur = new Float32Array(N * 3);
	ctx.layout = () => { group.scale.setScalar(ctx.width < 420 ? 0.85 : 1); };
	ctx.tick = (t) => {
		ring1.rotation.z = t * 0.15;
		ring2.rotation.z = -t * 0.1;
		const a = t * 0.5;
		sat.position.set(Math.cos(a) * 3.05, Math.sin(a) * 3.05 * Math.cos(Math.PI / 2.3), Math.sin(a) * 3.05 * Math.sin(Math.PI / 2.3));
		sat.rotation.x = sat.rotation.y = t;
		if (!shapes.length) {
			return;
		}
		const cycle = HOLD + MORPH;
		const total = cycle * shapes.length;
		const tt = t % total;
		const idx = Math.floor(tt / cycle);
		const local = tt - idx * cycle;
		const k = local < HOLD ? 0 : ease((local - HOLD) / MORPH);
		const A = shapes[idx];
		const B = shapes[(idx + 1) % shapes.length];
		const CA = shapeCols[idx];
		const CB = shapeCols[(idx + 1) % shapes.length];
		const isWaveA = A === wave;
		const isWaveB = B === wave;
		// Pointer in world units on the z=0 plane (approximate).
		const halfH = Math.tan((ctx.camera.fov * Math.PI) / 360) * ctx.camera.position.z;
		const mx = ctx.pointer.x * halfH * ctx.camera.aspect;
		const my = -ctx.pointer.y * halfH;
		for (let i = 0; i < N; i++) {
			const j = i * 3;
			let ax = A[j], ay = A[j + 1], az = A[j + 2];
			let bx = B[j], by = B[j + 1], bz = B[j + 2];
			if (isWaveA) { ay = Math.sin(ax * 1.4 + t * 1.6) * 0.35 + Math.cos(az * 1.2 + t) * 0.35; }
			if (isWaveB) { by = Math.sin(bx * 1.4 + t * 1.6) * 0.35 + Math.cos(bz * 1.2 + t) * 0.35; }
			let x = ax + (bx - ax) * k;
			let y = ay + (by - ay) * k;
			const z = az + (bz - az) * k;
			// Pointer repulsion.
			const dx = x - mx;
			const dy = y - my;
			const d2 = dx * dx + dy * dy;
			if (d2 < 0.8) {
				const f = (0.8 - d2) * 0.45;
				x += dx * f;
				y += dy * f;
			}
			cur[j] = x;
			cur[j + 1] = y;
			cur[j + 2] = z;
			col[j] = CA[j] + (CB[j] - CA[j]) * k;
			col[j + 1] = CA[j + 1] + (CB[j + 1] - CA[j + 1]) * k;
			col[j + 2] = CA[j + 2] + (CB[j + 2] - CA[j + 2]) * k;
		}
		pos.set(cur);
		geo.attributes.position.needsUpdate = true;
		geo.attributes.color.needsUpdate = true;
		const flat = idx === 0 && k === 0;
		group.rotation.y = flat ? Math.sin(t * 0.6) * 0.35 : t * 0.25;
		group.rotation.x = (A === wave || B === wave) ? 0.55 * (A === wave ? 1 - k : k) : Math.sin(t * 0.4) * 0.1;
	};
	ctx.camera.position.set(0, 0, 9.6); // Far enough that the 3.4-unit orbit ring stays inside the frame.
}

/* ------------------------------------------------------------ runtime */

const builders = { morph: buildMorph, circuit: buildCircuit, core: buildCore, globe: buildGlobe, cube: buildCube, bubbles: buildBubbles, wave: buildWave, bag: buildBag };

function mount(el) {
	const build = builders[el.dataset.evtScene];
	if (!build || el.dataset.evtMounted) {
		return;
	}
	el.dataset.evtMounted = '1';
	let renderer;
	try {
		renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
	} catch (e) {
		return;
	}
	renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isSmall() ? 1.5 : 1.75));
	renderer.setClearColor(0x000000, 0);
	renderer.outputColorSpace = SRGBColorSpace;
	el.appendChild(renderer.domElement);
	renderer.domElement.setAttribute('aria-hidden', 'true');

	const scene = new Scene();
	const camera = new PerspectiveCamera(42, 1, 0.1, 100);
	scene.add(new HemisphereLight(0xffffff, 0xdbe7f0, 1.4));
	scene.add(new AmbientLight(0xffffff, 0.35));
	const key = new DirectionalLight(0xffffff, 1.6);
	key.position.set(3, 5, 6);
	scene.add(key);
	const blue = cssColor('--evt-accent', '#145c89');
	const red = cssColor('--evt-accent-2', '#e30613');
	const rim = new PointLight(blue, 30, 30);
	rim.position.set(-6, -3, 4);
	scene.add(rim);

	const ctx = {
		el, scene, camera, renderer, blue, red,
		navy: cssColor('--navy', '#17384e'), maroon: new Color('#7e0e17'),
		pointer: { x: 0, y: 0 }, target: { x: 0, y: 0 }, scroll: 0, width: 1, height: 1, layout: () => {}, tick: () => {},
	};
	build(ctx, el);

	function resize() {
		const r = el.getBoundingClientRect();
		ctx.width = Math.max(1, r.width);
		ctx.height = Math.max(1, r.height);
		camera.aspect = ctx.width / ctx.height;
		camera.updateProjectionMatrix();
		renderer.setSize(ctx.width, ctx.height, false);
		ctx.layout();
		if (reduceMotion) {
			renderer.render(scene, camera);
		}
	}
	resize();
	if ('ResizeObserver' in window) {
		new ResizeObserver(resize).observe(el);
	} else {
		window.addEventListener('resize', resize);
	}
	window.addEventListener('pointermove', (e) => {
		ctx.target.x = (e.clientX / window.innerWidth) * 2 - 1;
		ctx.target.y = (e.clientY / window.innerHeight) * 2 - 1;
	}, { passive: true });

	const clock = new Clock();
	let visible = true;
	let running = false;
	let t = 0;
	const paused = () => document.documentElement.classList.contains('evt-motion-paused');
	function frame() {
		if (!visible || document.hidden || paused()) {
			running = false;
			return;
		}
		const dt = Math.min(clock.getDelta(), 0.05);
		t += dt;
		ctx.pointer.x += (ctx.target.x - ctx.pointer.x) * 0.05;
		ctx.pointer.y += (ctx.target.y - ctx.pointer.y) * 0.05;
		ctx.tick(t, dt);
		renderer.render(scene, camera);
		window.requestAnimationFrame(frame);
	}
	function start() {
		if (!running && !reduceMotion && !paused()) {
			running = true;
			clock.getDelta();
			window.requestAnimationFrame(frame);
		}
	}
	if (reduceMotion) {
		ctx.tick(1.2, 0.016);
		renderer.render(scene, camera);
	} else {
		new IntersectionObserver((entries) => {
			visible = entries[0].isIntersecting;
			if (visible) {
				start();
			}
		}, { rootMargin: '100px' }).observe(el);
		document.addEventListener('visibilitychange', () => {
			if (!document.hidden) {
				start();
			}
		});
		// The site-wide "Pause animations" control (WCAG 2.2.2) stops and restarts the scene.
		document.addEventListener('evt:motion', start);
		start();
	}
	el.classList.add('is-ready');
}

function init() {
	if (!webglAvailable()) {
		return;
	}
	const els = document.querySelectorAll('[data-evt-scene]');
	if (!('IntersectionObserver' in window)) {
		els.forEach(mount);
		return;
	}
	const lazy = new IntersectionObserver((entries, obs) => {
		entries.forEach((en) => {
			if (en.isIntersecting) {
				obs.unobserve(en.target);
				mount(en.target);
			}
		});
	}, { rootMargin: '300px' });
	els.forEach((el) => lazy.observe(el));
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', init);
} else {
	init();
}
