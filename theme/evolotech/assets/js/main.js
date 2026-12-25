/* EvoloTech front-end interactions (no dependencies). */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var body = doc.body;
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/* ---------- Mobile navigation ---------- */
	var toggle = doc.querySelector('.nav-toggle');
	var nav = doc.getElementById('primary-nav');
	var backdrop = doc.createElement('div');
	backdrop.className = 'nav-backdrop';
	body.appendChild(backdrop);

	function setNav(open) {
		body.classList.toggle('nav-open', open);
		if (toggle) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		if (open && nav) {
			var first = nav.querySelector('a, button');
			if (first) { first.focus({ preventScroll: true }); }
		}
	}
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			setNav(!body.classList.contains('nav-open'));
		});
		backdrop.addEventListener('click', function () { setNav(false); });
		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && body.classList.contains('nav-open')) {
				setNav(false);
				toggle.focus();
			}
		});
		nav.addEventListener('click', function (e) {
			var link = e.target.closest('a');
			if (link && body.classList.contains('nav-open') && link.getAttribute('href').charAt(0) !== '#') {
				setNav(false);
			}
		});
		window.addEventListener('resize', function () {
			if (window.innerWidth >= 1100 && body.classList.contains('nav-open')) { setNav(false); }
		});
	}

	/* Submenu toggles (mobile accordion, desktop keyboard/touch) */
	doc.querySelectorAll('.submenu-toggle').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			var li = btn.parentElement;
			var open = !li.classList.contains('is-open');
			li.parentElement.querySelectorAll(':scope > .is-open').forEach(function (s) {
				if (s !== li) {
					s.classList.remove('is-open');
					var b = s.querySelector(':scope > .submenu-toggle');
					if (b) { b.setAttribute('aria-expanded', 'false'); }
				}
			});
			li.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});
	doc.addEventListener('click', function (e) {
		if (window.innerWidth < 1100 || e.target.closest('.primary-nav')) { return; }
		doc.querySelectorAll('.primary-nav .is-open').forEach(function (li) {
			li.classList.remove('is-open');
			var b = li.querySelector(':scope > .submenu-toggle');
			if (b) { b.setAttribute('aria-expanded', 'false'); }
		});
	});

	/* ---------- Header state, scroll progress, back to top ---------- */
	var header = doc.getElementById('site-header');
	var progress = doc.querySelector('.scroll-progress');
	var toTop = doc.querySelector('.to-top');
	var lastY = window.scrollY;
	var ticking = false;

	function onScroll() {
		var y = window.scrollY;
		var max = root.scrollHeight - window.innerHeight;
		if (header) {
			header.classList.toggle('is-scrolled', y > 20);
			var hide = y > 400 && y > lastY + 4 && !body.classList.contains('nav-open') && !header.contains(doc.activeElement);
			if (hide) { header.classList.add('is-hidden'); }
			else if (y < lastY - 4 || y < 400) { header.classList.remove('is-hidden'); }
		}
		if (progress) { progress.style.setProperty('--progress', max > 0 ? (y / max).toFixed(4) : 0); }
		if (toTop) { toTop.classList.toggle('is-visible', y > 900); }
		if (header) { root.style.setProperty('--mega-top', Math.max(0, header.getBoundingClientRect().bottom - 1) + 'px'); }
		lastY = y;
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
	}, { passive: true });
	onScroll();
	if (toTop) {
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
		});
	}

	/* ---------- Reveal on scroll ---------- */
	var revealEls = doc.querySelectorAll('.reveal, .stagger');
	if ('IntersectionObserver' in window && !reduceMotion) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-visible');
					io.unobserve(en.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		revealEls.forEach(function (el) { io.observe(el); });
	} else {
		revealEls.forEach(function (el) { el.classList.add('is-visible'); });
	}

	/* ---------- Animated counters ---------- */
	var counters = doc.querySelectorAll('[data-count]');
	function runCounter(el) {
		var target = parseFloat(el.getAttribute('data-count'));
		var prefix = el.getAttribute('data-prefix') || '';
		var suffix = el.getAttribute('data-suffix') || '';
		var decimals = (el.getAttribute('data-count').split('.')[1] || '').length;
		var noGroup = target >= 1900 && target <= 2100; // years
		var start = null;
		var dur = 1600;
		function fmt(v) {
			var s = v.toFixed(decimals);
			return noGroup ? s : Number(s).toLocaleString('en-IN', { minimumFractionDigits: decimals });
		}
		function step(t) {
			if (!start) { start = t; }
			var p = Math.min(1, (t - start) / dur);
			var eased = 1 - Math.pow(1 - p, 3);
			var from = noGroup ? target - 30 : 0;
			el.textContent = prefix + fmt(from + (target - from) * eased) + suffix;
			if (p < 1) { window.requestAnimationFrame(step); }
		}
		window.requestAnimationFrame(step);
	}
	if ('IntersectionObserver' in window && !reduceMotion) {
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { runCounter(en.target); cio.unobserve(en.target); }
			});
		}, { threshold: 0.5 });
		counters.forEach(function (c) { cio.observe(c); });
	}

	/* ---------- 3D tilt + glow tracking on cards ---------- */
	if (finePointer && !reduceMotion) {
		doc.querySelectorAll('.tilt').forEach(function (card) {
			var raf = null;
			card.addEventListener('pointermove', function (e) {
				var r = card.getBoundingClientRect();
				var x = (e.clientX - r.left) / r.width;
				var y = (e.clientY - r.top) / r.height;
				if (raf) { window.cancelAnimationFrame(raf); }
				raf = window.requestAnimationFrame(function () {
					card.classList.add('is-tilting');
					card.style.transform = 'perspective(900px) rotateX(' + ((0.5 - y) * 8).toFixed(2) + 'deg) rotateY(' + ((x - 0.5) * 10).toFixed(2) + 'deg) translateZ(0)';
					card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
					card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
				});
			});
			card.addEventListener('pointerleave', function () {
				if (raf) { window.cancelAnimationFrame(raf); }
				card.classList.remove('is-tilting');
				card.style.transform = '';
			});
		});
	}

	/* ---------- Testimonials slider ---------- */
	doc.querySelectorAll('[data-evt-slider]').forEach(function (slider) {
		var track = slider.querySelector('.testimonials__track');
		var nav = slider.querySelector('.slider-nav');
		if (!track) { return; }
		function update() {
			if (nav) { nav.hidden = track.scrollWidth <= track.clientWidth + 4; }
		}
		slider.querySelectorAll('.slider-btn').forEach(function (b) {
			b.addEventListener('click', function () {
				var card = track.firstElementChild;
				var w = card ? card.getBoundingClientRect().width + 20 : 300;
				track.scrollBy({ left: w * parseInt(b.getAttribute('data-dir'), 10), behavior: reduceMotion ? 'auto' : 'smooth' });
			});
		});
		window.addEventListener('resize', update);
		update();
	});

	/* ---------- Table of contents: highlight the current section ---------- */
	var tocLinks = doc.querySelectorAll('.toc__item a');
	if (tocLinks.length && 'IntersectionObserver' in window) {
		var map = {};
		tocLinks.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
		var tio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting && map[en.target.id]) {
					tocLinks.forEach(function (a) { a.classList.remove('is-active'); });
					map[en.target.id].classList.add('is-active');
				}
			});
		}, { rootMargin: '-20% 0px -70% 0px' });
		Object.keys(map).forEach(function (id) {
			var h = doc.getElementById(id);
			if (h) { tio.observe(h); }
		});
	}

	/* ---------- Copy link ---------- */
	doc.querySelectorAll('.share__copy').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-copy');
			if (navigator.clipboard) {
				navigator.clipboard.writeText(url).then(function () {
					btn.classList.add('is-copied');
					setTimeout(function () { btn.classList.remove('is-copied'); }, 1800);
				});
			}
		});
	});

	/* ---------- Tabs ---------- */
	doc.querySelectorAll('[data-evt-tabs]').forEach(function (tabs) {
		var btns = tabs.querySelectorAll('.tabs__btn');
		function select(btn, focus) {
			btns.forEach(function (b) {
				var on = b === btn;
				b.setAttribute('aria-selected', on ? 'true' : 'false');
				b.tabIndex = on ? 0 : -1;
				var panel = doc.getElementById(b.getAttribute('aria-controls'));
				if (panel) { panel.hidden = !on; }
			});
			if (focus) { btn.focus(); }
		}
		btns.forEach(function (b, i) {
			b.addEventListener('click', function () { select(b, false); });
			b.addEventListener('keydown', function (e) {
				var n = e.key === 'ArrowRight' ? 1 : (e.key === 'ArrowLeft' ? -1 : 0);
				if (n) { e.preventDefault(); select(btns[(i + n + btns.length) % btns.length], true); }
			});
		});
	});

	/* ---------- Animated chat demo ---------- */
	doc.querySelectorAll('[data-evt-chat]').forEach(function (chat) {
		var msgs = chat.querySelectorAll('.chat-msg');
		var typing = chat.querySelector('.chat-typing');
		if (reduceMotion || !('IntersectionObserver' in window)) {
			msgs.forEach(function (m) { m.classList.add('is-shown'); });
			return;
		}
		var started = false;
		function play() {
			var i = 0;
			msgs.forEach(function (m) { m.classList.remove('is-shown'); });
			(function next() {
				if (i >= msgs.length) { setTimeout(play, 5000); return; }
				var m = msgs[i];
				var bot = m.classList.contains('chat-msg--bot');
				if (bot && typing) { typing.classList.add('is-on'); m.parentNode.insertBefore(typing, m); }
				setTimeout(function () {
					if (typing) { typing.classList.remove('is-on'); }
					m.classList.add('is-shown');
					i++;
					setTimeout(next, 500);
				}, bot ? 900 : 500);
			})();
		}
		new IntersectionObserver(function (en, obs) {
			if (en[0].isIntersecting && !started) { started = true; obs.disconnect(); play(); }
		}, { threshold: 0.3 }).observe(chat);
	});

	/* ---------- Product category filter ---------- */
	doc.querySelectorAll('[data-evt-filter]').forEach(function (bar) {
		var grid = bar.parentElement.querySelector('.products-grid');
		bar.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-filter]');
			if (!btn || !grid) { return; }
			var f = btn.getAttribute('data-filter');
			bar.querySelectorAll('[data-filter]').forEach(function (b) {
				b.classList.toggle('is-active', b === btn);
				b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
			});
			grid.querySelectorAll('.products-grid__item').forEach(function (it) {
				var cats = (it.getAttribute('data-cats') || '').split(' ');
				it.hidden = f !== '*' && cats.indexOf(f) === -1;
				if (!it.hidden) { it.style.opacity = 1; it.style.transform = 'none'; }
			});
		});
	});

	/* ---------- Resume drop zone: show the chosen file name ---------- */
	doc.querySelectorAll('[data-evt-file]').forEach(function (box) {
		var input = box.querySelector('input[type="file"]');
		var text = box.querySelector('.file-drop__text');
		var initial = text ? text.textContent : '';
		function update() {
			var f = input.files && input.files[0];
			box.classList.toggle('has-file', !!f);
			if (text) { text.textContent = f ? f.name + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)' : initial; }
		}
		input.addEventListener('change', update);
		['dragenter', 'dragover'].forEach(function (ev) { box.addEventListener(ev, function () { box.classList.add('is-over'); }); });
		['dragleave', 'drop'].forEach(function (ev) { box.addEventListener(ev, function () { box.classList.remove('is-over'); }); });
	});

	/* ---------- Focus the form message after an application redirect ---------- */
	var alertBox = doc.querySelector('.job-form .form-alert');
	if (alertBox) { alertBox.setAttribute('tabindex', '-1'); alertBox.focus({ preventScroll: false }); }

	/* ---------- Magnetic primary buttons (fine pointers only) ---------- */
	if (finePointer && !reduceMotion) {
		doc.querySelectorAll('.hero .btn--primary, .cta-band .btn').forEach(function (btn) {
			btn.addEventListener('pointermove', function (e) {
				var r = btn.getBoundingClientRect();
				btn.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * 0.18).toFixed(1) + 'px,' + ((e.clientY - r.top - r.height / 2) * 0.25).toFixed(1) + 'px)';
			});
			btn.addEventListener('pointerleave', function () { btn.style.transform = ''; });
		});
	}

	/* ---------- Pre-select the service on the contact form (#service=… or legacy ?service=) ---------- */
	var params = new URLSearchParams(window.location.search);
	var hashParams = new URLSearchParams(window.location.hash.replace(/^#/, ''));
	var svc = hashParams.get('service') || params.get('service');
	if (svc) {
		var sel = doc.querySelector('select[name="your-service"]');
		if (sel) {
			Array.prototype.forEach.call(sel.options, function (o) {
				if (o.value === svc) { sel.value = svc; }
			});
		}
	}
})();

/* ---------- Pause / play all moving content (WCAG 2.2.2) ---------- */
(function () {
	var root = document.documentElement;
	var toggles = document.querySelectorAll('[data-motion-toggle]');
	function apply(paused) {
		root.classList.toggle('evt-motion-paused', paused);
		Array.prototype.forEach.call(toggles, function (b) {
			b.setAttribute('aria-pressed', paused ? 'true' : 'false');
			var l = b.querySelector('.motion-toggle__label');
			if (l) { l.textContent = paused ? 'Play animations' : 'Pause animations'; }
		});
		document.dispatchEvent(new CustomEvent('evt:motion', { detail: { paused: paused } }));
	}
	var stored = null;
	try { stored = window.localStorage.getItem('evtMotion'); } catch (e) {}
	if (stored === 'paused') { apply(true); }
	Array.prototype.forEach.call(toggles, function (b) {
		b.addEventListener('click', function () {
			var paused = !root.classList.contains('evt-motion-paused');
			try { window.localStorage.setItem('evtMotion', paused ? 'paused' : 'playing'); } catch (e) {}
			apply(paused);
		});
	});
})();
