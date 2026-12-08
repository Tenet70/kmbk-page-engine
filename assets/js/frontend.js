/**
 * KMBK Page Engine Frontend Interactive Engine (Animations, Tabs, Accordions, Sliders, Lightbox, Reading Bar).
 */
(function () {
	'use strict';

	var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function initScrollReveals() {
		var nodes = document.querySelectorAll('[data-kmbkpe-reveal], [data-kmbkpe-stagger], [data-kmbkpe-svgdraw], [data-kmbkpe-textfx], .kmbkpe-counter-num');
		if (!nodes.length) return;

		document.querySelectorAll('[data-kmbkpe-svgdraw] path, [data-kmbkpe-svgdraw] circle').forEach(function (shape) {
			if (typeof shape.getTotalLength === 'function') {
				var len = shape.getTotalLength();
				shape.style.strokeDasharray = len;
				shape.style.strokeDashoffset = prefersReduced ? 0 : len;
			}
		});

		document.querySelectorAll('[data-kmbkpe-textfx]').forEach(function (el) {
			var mode = el.getAttribute('data-kmbkpe-textfx'), text = el.textContent || '';
			if (mode === 'split-words') el.innerHTML = text.split(/\s+/).map(function (w, i) { return '<span class="kmbkpe-split-unit" style="transition-delay:' + (i * 55) + 'ms">' + w + '&nbsp;</span>'; }).join('');
			else if (mode === 'split-chars') el.innerHTML = text.split('').map(function (c, i) { return '<span class="kmbkpe-split-unit" style="transition-delay:' + (i * 25) + 'ms">' + (c === ' ' ? '&nbsp;' : c) + '</span>'; }).join('');
			else if (mode === 'masked-line') el.innerHTML = '<span style="display:inline-block;overflow:hidden;vertical-align:bottom;"><span class="kmbkpe-split-unit">' + text + '</span></span>';
		});

		if (prefersReduced || !('IntersectionObserver' in window)) {
			nodes.forEach(function (n) {
				n.classList.add('kmbkpe-in-view', 'kmbkpe-stagger-visible', 'kmbkpe-split-visible');
				if (n.classList.contains('kmbkpe-counter-num')) {
					var val = n.querySelector('.kmbkpe-counter-val');
					if (val) val.textContent = n.getAttribute('data-target') || '0';
				}
			});
			return;
		}

		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				var el = entry.target, delay = parseInt(el.getAttribute('data-kmbkpe-delay'), 10) || 0;
				if (delay > 0) el.style.transitionDelay = delay + 'ms';
				el.classList.add('kmbkpe-in-view');
				if (el.hasAttribute('data-kmbkpe-stagger')) {
					var step = parseInt(el.getAttribute('data-kmbkpe-stagger'), 10) || 80;
					el.querySelectorAll(':scope > .kmbkpe-section-inner > *').forEach(function (k, idx) { k.style.transitionDelay = (idx * step) + 'ms'; });
					el.classList.add('kmbkpe-stagger-visible');
				}
				if (el.hasAttribute('data-kmbkpe-svgdraw')) el.querySelectorAll('path, circle').forEach(function (s) { s.style.strokeDashoffset = '0'; });
				if (el.hasAttribute('data-kmbkpe-textfx')) el.classList.add('kmbkpe-split-visible');
				if (el.classList.contains('kmbkpe-counter-num')) animateCounter(el);
				io.unobserve(el);
			});
		}, { threshold: 0.14 });

		nodes.forEach(function (n) { io.observe(n); });
	}

	function animateCounter(el) {
		var target = parseFloat(el.getAttribute('data-target')) || 0, valEl = el.querySelector('.kmbkpe-counter-val');
		if (!valEl) return;
		var dur = 1400, start = performance.now();
		function tick(now) {
			var p = Math.min(1, (now - start) / dur);
			valEl.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
			if (p < 1) requestAnimationFrame(tick);
		}
		requestAnimationFrame(tick);
	}

	function initScrollScrubAndProgress() {
		var scrubEls = document.querySelectorAll('[data-kmbkpe-scroll]'), barFill = document.getElementById('kmbkpe-progress-bar-fill'), circle = document.getElementById('kmbkpe-progress-circle');
		if (!scrubEls.length && !barFill && !circle) return;
		var ticking = false;
		function onScroll() {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				var docH = document.documentElement.scrollHeight - window.innerHeight;
				var pct = docH > 0 ? Math.min(1, Math.max(0, window.scrollY / docH)) : 0;
				if (barFill) barFill.style.width = (pct * 100).toFixed(1) + '%';
				if (circle) {
					var fg = circle.querySelector('.kmbkpe-pc-fg'), tx = circle.querySelector('.kmbkpe-pc-pct');
					if (fg) fg.style.strokeDashoffset = (113.1 * (1 - pct)).toFixed(2);
					if (tx) tx.textContent = Math.round(pct * 100) + '%';
				}
				if (!prefersReduced && scrubEls.length) {
					var vh = window.innerHeight;
					scrubEls.forEach(function (el) {
						var rect = el.getBoundingClientRect(), progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh + rect.height))), centered = progress - 0.5;
						var mode = el.getAttribute('data-kmbkpe-scroll'), speed = parseFloat(el.getAttribute('data-kmbkpe-speed')) || 0.35;
						if (mode === 'parallax-y') el.style.transform = 'translateY(' + (centered * -120 * speed).toFixed(1) + 'px)';
						else if (mode === 'drift-x') el.style.transform = 'translateX(' + (centered * 110 * speed).toFixed(1) + 'px)';
						else if (mode === 'scale') el.style.transform = 'scale(' + Math.min(1.08, 0.9 + progress * 0.14 * (speed + 0.5)).toFixed(3) + ')';
						else if (mode === 'rotate') el.style.transform = 'rotate(' + (centered * 90 * speed).toFixed(1) + 'deg)';
						else if (mode === 'opacity') el.style.opacity = Math.min(1, Math.max(0.15, 1 - Math.abs(centered * 1.4))).toFixed(2);
						else if (mode === 'blur') el.style.filter = 'blur(' + Math.max(0, (progress - 0.5) * 14 * speed).toFixed(1) + 'px)';
					});
				}
				ticking = false;
			});
		}
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	function initHoverPhysics() {
		if (prefersReduced) return;
		document.querySelectorAll('[data-kmbkpe-hover="magnetic"]').forEach(function (el) {
			el.addEventListener('mousemove', function (e) { var r = el.getBoundingClientRect(); el.style.transform = 'translate(' + ((e.clientX - r.left - r.width / 2) * 0.22).toFixed(1) + 'px,' + ((e.clientY - r.top - r.height / 2) * 0.22).toFixed(1) + 'px)'; });
			el.addEventListener('mouseleave', function () { el.style.transform = ''; });
		});
		document.querySelectorAll('[data-kmbkpe-hover="tilt-3d"]').forEach(function (el) {
			el.addEventListener('mousemove', function (e) { var r = el.getBoundingClientRect(), px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5; el.style.transform = 'perspective(700px) rotateX(' + (-py * 10).toFixed(1) + 'deg) rotateY(' + (px * 10).toFixed(1) + 'deg)'; });
			el.addEventListener('mouseleave', function () { el.style.transform = ''; });
		});
		document.querySelectorAll('[data-kmbkpe-hover="spotlight"]').forEach(function (el) {
			el.addEventListener('mousemove', function (e) { var r = el.getBoundingClientRect(); el.style.setProperty('--kmbkpe-mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--kmbkpe-my', (e.clientY - r.top) + 'px'); });
		});
	}

	function initCoreWidgets() {
		document.querySelectorAll('.kmbkpe-nav-burger').forEach(function (b) {
			b.addEventListener('click', function () {
				var links = b.parentNode.querySelector('.kmbkpe-nav-links');
				if (links) links.classList.toggle('is-open');
			});
		});

		document.querySelectorAll('.kmbkpe-slider').forEach(function (slider) {
			var slides = slider.querySelectorAll('.kmbkpe-slide'), dots = slider.querySelectorAll('.kmbkpe-slider-dot');
			if (!slides.length) return;
			var current = 0;
			function goTo(idx) {
				current = (idx + slides.length) % slides.length;
				slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
				dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
			}
			var prev = slider.querySelector('.kmbkpe-slider-prev'), next = slider.querySelector('.kmbkpe-slider-next');
			if (prev) prev.addEventListener('click', function () { goTo(current - 1); });
			if (next) next.addEventListener('click', function () { goTo(current + 1); });
			dots.forEach(function (dot) { dot.addEventListener('click', function () { goTo(parseInt(dot.getAttribute('data-index'), 10) || 0); }); });
			if (!prefersReduced && slider.getAttribute('data-autoplay') === '1' && slides.length > 1) {
				setInterval(function () { goTo(current + 1); }, parseInt(slider.getAttribute('data-interval'), 10) || 4000);
			}
		});

		document.querySelectorAll('.kmbkpe-tabs').forEach(function (wrap) {
			var btns = wrap.querySelectorAll('.kmbkpe-tab-btn'), panes = wrap.querySelectorAll('.kmbkpe-tab-pane');
			btns.forEach(function (b) {
				b.addEventListener('click', function () {
					var idx = b.getAttribute('data-tab');
					btns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-tab') === idx); });
					panes.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-tab') === idx); });
				});
			});
		});

		document.querySelectorAll('.kmbkpe-acc-trigger').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var item = btn.closest('.kmbkpe-acc-item');
				if (item) item.classList.toggle('is-open');
			});
		});

		document.querySelectorAll('[data-kmbkpe-lightbox="1"]').forEach(function (frame) {
			frame.addEventListener('click', function () {
				var img = frame.querySelector('img');
				if (!img) return;
				var overlay = document.createElement('div');
				overlay.className = 'kmbkpe-lightbox-overlay';
				var full = document.createElement('img');
				full.src = img.src;
				overlay.appendChild(full);
				overlay.addEventListener('click', function () {
					overlay.classList.remove('is-open');
					setTimeout(function () { overlay.remove(); }, 220);
				});
				document.body.appendChild(overlay);
				requestAnimationFrame(function () { overlay.classList.add('is-open'); });
			});
		});

		document.querySelectorAll('.kmbkpe-blur-up').forEach(function (img) {
			if (img.complete) img.classList.add('is-loaded');
			else img.addEventListener('load', function () { img.classList.add('is-loaded'); });
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initScrollReveals();
		initScrollScrubAndProgress();
		initHoverPhysics();
		initCoreWidgets();
	});
})();
