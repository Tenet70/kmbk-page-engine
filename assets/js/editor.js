/**
 * KMBK Page Engine Visual Studio Engine — Open, Elegant, Plain-English Page Builder.
 */
(function ($) {
	'use strict';

	var cfg = window.KMBK_PAGE_ENGINE_CONFIG || {};
	var cfgSettings = cfg.settings || {};
	var cfgDesign = cfg.design || { colors: [], variables: [], typography: [], spacing: [], classes: [], google_fonts: '' };
	var cfgBlocks = Array.isArray(cfg.blocks) ? cfg.blocks : [];
	var cfgComponents = Array.isArray(cfg.components) ? cfg.components : [];
	var cfgMenus = Array.isArray(cfg.menus) ? cfg.menus : [];
	var placeholderImg = cfg.placeholder || '';
	var defaultPad = parseInt(cfgSettings.default_padding, 10) || 48;
	var primaryCol = cfgSettings.primary_color || '#4f46e5';
	var boxedWidth = parseInt(cfgSettings.container_width, 10) || 1160;
	var isPro = !!cfg.isPro;

	var ICONS = {
		box: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>',
		columns: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="12" y1="3" x2="12" y2="21"/></svg>',
		heading: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 4v16M18 4v16M6 12h12"/></svg>',
		text: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="14" y2="18"/></svg>',
		button: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="10" rx="5"/><line x1="9" y1="12" x2="15" y2="12"/></svg>',
		menu: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>',
		image: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>',
		slider: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="5" width="16" height="14" rx="2"/><path d="m9 12 2-2m-2 2 2 2"/></svg>',
		tabs: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="10" y1="4" x2="10" y2="9"/></svg>',
		accordion: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/></svg>',
		map: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		download: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
		divider: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/></svg>',
		spacer: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M8 9l4-4 4 4M8 15l4 4 4-4"/></svg>',
		shortcode: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 4H5v16h3M16 4h3v16h-3"/></svg>',
		code: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
		spark: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15 9 22 12 15 15 12 22 9 15 2 12 9 9 12 2"/></svg>',
		cart: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>',
		form: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="13" x2="13" y2="13"/></svg>',
		grid: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
		list: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>',
		price: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M12 8v8M9.5 10.5c0-1 1-1.5 2.5-1.5s2.5.5 2.5 1.5-1 1.5-2.5 1.5-2.5.5-2.5 1.5 1 1.5 2.5 1.5 2.5-.5 2.5-1.5"/></svg>',
		quote: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>',
		bar: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="9" width="18" height="6" rx="3"/><rect x="3" y="9" width="12" height="6" rx="3" fill="currentColor"/></svg>',
		share: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
		video: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><polygon points="10 9 16 12 10 15 10 9" fill="currentColor"/></svg>',
		clock: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>'
	};

	var ICON_CHOICES = [
		'check', 'star', 'bolt', 'shield', 'heart', 'rocket', 'globe', 'mail',
		'phone', 'map-pin', 'clock', 'lock', 'users', 'award', 'layers', 'code',
		'sparkles', 'chart', 'arrow-right', 'play', 'x', 'facebook', 'instagram', 'linkedin', 'youtube'
	];

	var FRIENDLY_NAMES = {
		section: 'Section',
		container: 'Group / Box',
		component: 'Saved Synced Block',
		'nav-menu': 'Navigation Menu',
		heading: 'Heading',
		text: 'Paragraph',
		button: 'Button',
		'icon-box': 'Icon Box',
		'icon-list': 'Icon Checklist',
		'pricing-table': 'Pricing Card',
		testimonial: 'Testimonial',
		'progress-bar': 'Progress Bar',
		'social-links': 'Social & Share',
		toc: 'Table of Contents',
		image: 'Image',
		video: 'Video',
		gallery: 'Photo Gallery',
		'image-slider': 'Photo Slider',
		tabs: 'Tabs',
		accordion: 'FAQ / Accordion',
		map: 'Location Map',
		'file-download': 'File Download',
		divider: 'Divider Line',
		spacer: 'Blank Space',
		shortcode: 'Shortcode',
		'custom-code': 'Embed / HTML',
		'query-loop': 'Blog Posts Grid',
		'woo-grid': 'Store Products Grid',
		'woo-single-product': 'WooCommerce Product',
		'woo-mini-cart': 'Mini Cart Button',
		'post-content': 'Post Content',
		'post-featured-image': 'Featured Image',
		'post-meta': 'Post Meta Bar',
		'post-comments': 'Post Comments',
		breadcrumbs: 'Breadcrumbs',
		countdown: 'Countdown Timer',
		form: 'Contact Form',
		'before-after': 'Before & After Slider',
		'animated-headline': 'Animated Headline',
		'effect-block': 'Feature Card',
		marquee: 'Scrolling Banner',
		counter: 'Number Counter',
		'svg-draw': 'Animated Line Art',
		clock: 'Live Clock'
	};

	var STYLE_CLIPBOARD_KEYS = [
		'bg', 'bgGradient', 'bgOverlay', 'bgOverlayOpacity', 'color', 'accentColor',
		'fontSize', 'fontFamily', 'fontWeight', 'lineHeight', 'letterSpacing', 'textTransform', 'align', 'maxWidth',
		'padding', 'paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft',
		'margin', 'marginTop', 'marginRight', 'marginBottom', 'marginLeft',
		'radius', 'borderWidth', 'borderColor', 'shadow', 'opacity', 'minHeight',
		'glass', 'aurora', 'noise', 'ambientFloat', 'gradientRing', 'hoverFx',
		'entrance', 'entranceDuration', 'entranceDelay', 'entranceEasing', 'entranceDirection', 'entranceDistance',
		'staggerChildren', 'staggerStep',
		'responsive', 'states', 'customClass', 'customCss'
	];

	var DEVICE_LABELS = { desktop: 'Desktop', tablet: 'Tablet', mobile: 'Phone' };

	var state = {
		title: '',
		pageTemplate: 'default',
		device: 'desktop',
		styleState: 'normal',
		selectedId: null,
		ctxTargetId: null,
		copiedStyle: null,
		sidebarMode: 'edit',
		inspectorTab: 'content',
		activeCat: 'all',
		dragNodeId: null,
		mediaCallback: null,
		history: [],
		historyIdx: -1,
		tree: [
			{
				id: 'sec-1', type: 'section', layout: 'block', widthMode: 'boxed', valign: 'stretch', columns: 1, gap: 20,
				padding: defaultPad, margin: 0, radius: 0, borderWidth: 0, borderColor: '#e2e8f0', shadow: 'none', opacity: 1,
				bg: '#ffffff', bgImage: '', kenBurns: false, glass: false, aurora: false, noise: false, ambientFloat: false,
				gradientRing: false, blendMode: 'normal', entrance: 'none', entranceDelay: 0, staggerChildren: false,
				scrollFx: 'none', scrollSpeed: 0.35, stickyStack: false, hoverFx: 'none', condition: 'always',
				intTrigger: 'none', intAction: 'none', intTarget: '', intValue: '',
				shapeTop: 'none', shapeTopColor: '#ffffff', shapeBottom: 'none', shapeBottomColor: '#ffffff',
				responsive: { tablet: {}, mobile: {} }, states: { hover: {}, focus: {} },
				customClass: '', customCss: '', hideOnMobile: false,
				children: [
					{
						id: 'el-1', type: 'heading', tag: 'h1', text: 'Design beautiful pages in minutes', color: '#0f172a',
						fontSize: 42, align: 'center', textFx: 'none', padding: 0, margin: 0, entrance: 'fade-up',
						responsive: { tablet: {}, mobile: { fontSize: 30 } }, states: { hover: {}, focus: {} },
						customClass: '', customCss: ''
					},
					{
						id: 'el-2', type: 'text', text: 'Click any text on this page to start typing right away, switch between Desktop, Tablet, and Phone at the top, or open Add Blocks on the left.',
						color: '#475569', fontSize: 17, align: 'center', textFx: 'none', padding: 0, margin: 0,
						responsive: { tablet: {}, mobile: {} }, states: { hover: {}, focus: {} },
						customClass: '', customCss: ''
					},
					{
						id: 'el-3', type: 'button', text: 'Get Started', url: '#', bg: primaryCol, color: '#ffffff',
						radius: 10, fontSize: 15, align: 'center', btnFill: 'none', iconNudge: true, padding: 8, margin: 0,
						responsive: { tablet: {}, mobile: {} }, states: { hover: {}, focus: {} }, customClass: '', customCss: ''
					}
				]
			}
		]
	};

	var toastTimer = null;
	function showToast(msg) {
		var $t = $('#kmbkpe-toast');
		$t.text(msg).removeAttr('hidden');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { $t.attr('hidden', true); }, 2600);
	}

	function escHtml(s) {
		return $('<div>').text(s == null ? '' : String(s)).html();
	}

	function designSlug(value) {
		return String(value || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'token';
	}

	function friendlyName(type) {
		return FRIENDLY_NAMES[type] || type;
	}

	// =================================================================
	// TREE HELPERS
	// =================================================================
	function findNodeInfo(id, list, parent) {
		list = list || state.tree;
		parent = parent || null;
		for (var i = 0; i < list.length; i++) {
			var n = list[i];
			if (n.id === id) return { node: n, list: list, index: i, parent: parent };
			if (Array.isArray(n.children)) {
				var found = findNodeInfo(id, n.children, n);
				if (found) return found;
			}
		}
		return null;
	}

	function getSelectedNode() {
		var info = state.selectedId ? findNodeInfo(state.selectedId) : null;
		return info ? info.node : null;
	}

	function ensureNodeMaps(node) {
		if (!node.responsive) node.responsive = { tablet: {}, mobile: {} };
		if (!node.responsive.tablet) node.responsive.tablet = {};
		if (!node.responsive.mobile) node.responsive.mobile = {};
		if (!node.states) node.states = { hover: {}, focus: {} };
		if (!node.states.hover) node.states.hover = {};
		if (!node.states.focus) node.states.focus = {};
	}

	function getBpProp(node, prop, fallback) {
		ensureNodeMaps(node);
		if (state.device !== 'desktop' && node.responsive[state.device][prop] !== undefined && node.responsive[state.device][prop] !== '') {
			return node.responsive[state.device][prop];
		}
		return node[prop] !== undefined ? node[prop] : fallback;
	}

	function setBpProp(node, prop, val) {
		ensureNodeMaps(node);
		if (state.device === 'desktop') node[prop] = val;
		else node.responsive[state.device][prop] = val;
	}

	function cloneWithFreshIds(node) {
		var copy = JSON.parse(JSON.stringify(node));
		var seed = Date.now() + Math.floor(Math.random() * 1000);
		function reid(n) {
			seed++;
			n.id = (n.type === 'section' ? 'sec-' : n.type === 'container' ? 'cnt-' : 'el-') + seed;
			if (Array.isArray(n.children)) n.children.forEach(reid);
		}
		reid(copy);
		return copy;
	}

	// =================================================================
	// UNDO / REDO HISTORY
	// =================================================================
	function pushHistory() {
		var snap = JSON.stringify(state.tree);
		if (state.historyIdx >= 0 && state.history[state.historyIdx] === snap) return;
		state.history = state.history.slice(0, state.historyIdx + 1);
		state.history.push(snap);
		if (state.history.length > 40) state.history.shift();
		state.historyIdx = state.history.length - 1;
		updateHistoryButtons();
		try { localStorage.setItem('kmbk_page_engine_draft_' + cfg.postId, snap); } catch (e) {}
	}

	function updateHistoryButtons() {
		$('#kmbkpe-undo-btn').prop('disabled', state.historyIdx <= 0);
		$('#kmbkpe-redo-btn').prop('disabled', state.historyIdx >= state.history.length - 1);
	}

	function undo() {
		if (state.historyIdx <= 0) return;
		state.historyIdx--;
		state.tree = JSON.parse(state.history[state.historyIdx]);
		updateHistoryButtons(); renderCanvas(); refreshInspector();
		showToast('Undid last change');
	}

	function redo() {
		if (state.historyIdx >= state.history.length - 1) return;
		state.historyIdx++;
		state.tree = JSON.parse(state.history[state.historyIdx]);
		updateHistoryButtons(); renderCanvas(); refreshInspector();
		showToast('Redid change');
	}

	// =================================================================
	// SIDEBAR MODE & BLOCK GALLERY
	// =================================================================
	function setSidebarMode(mode) {
		state.sidebarMode = mode;
		$('.kmbkpe-mode-btn').removeClass('active').filter('[data-mode="' + mode + '"]').addClass('active');
		if (mode === 'insert') {
			$('#kmbkpe-view-insert').removeAttr('hidden');
			$('#kmbkpe-view-edit').attr('hidden', true);
		} else {
			$('#kmbkpe-view-edit').removeAttr('hidden');
			$('#kmbkpe-view-insert').attr('hidden', true);
		}
	}

	function renderBlocksGallery() {
		var q = ($('#kmbkpe-element-filter').val() || '').toLowerCase();
		var $grid = $('#kmbkpe-blocks-grid').empty();
		cfgBlocks.forEach(function (b) {
			if (state.activeCat !== 'all' && b.cat !== state.activeCat) return;
			var hay = (b.label + ' ' + (b.desc || '') + ' ' + b.type).toLowerCase();
			if (q && hay.indexOf(q) === -1) return;
			var svg = ICONS[b.icon] || ICONS.box;
			var $card = $(
				'<div class="kmbkpe-block-card" draggable="true" data-type="' + escHtml(b.type) + '">' +
				'<span class="kmbkpe-block-icon">' + svg + '</span>' +
				'<span class="kmbkpe-block-title">' + escHtml(b.label) + '</span>' +
				'<span class="kmbkpe-block-desc">' + escHtml(b.desc || '') + '</span>' +
				'</div>'
			);
			$card.on('click', function () {
				insertBlock(b.type);
			});
			$card.on('dragstart', function (e) {
				e.originalEvent.dataTransfer.setData('text/kmbkpe-new-type', b.type);
			});
			$grid.append($card);
		});
		if (!$grid.children().length) {
			$grid.append('<p style="grid-column:1/-1;text-align:center;color:var(--kmbkpe-muted);font-size:12.5px;padding:20px;">No matching blocks found.</p>');
		}
	}

	function makeDefaultNode(type) {
		var id = (type === 'section' ? 'sec-' : type === 'container' ? 'cnt-' : 'el-') + Date.now() + Math.floor(Math.random() * 99);
		var base = { id: id, type: type, padding: 0, margin: 0, responsive: { tablet: {}, mobile: {} }, states: { hover: {}, focus: {} }, customClass: '', customCss: '', condition: 'always' };
		switch (type) {
			case 'section':
				return $.extend(base, {
					layout: 'block', widthMode: 'boxed', valign: 'stretch', columns: 1, gap: 24,
					padding: defaultPad, bg: '#ffffff', radius: 0, borderWidth: 0, borderColor: '#e2e8f0', shadow: 'none', opacity: 1,
					children: [makeDefaultNode('heading'), makeDefaultNode('text')]
				});
			case 'section-grid':
				return $.extend(base, {
					type: 'section', id: 'sec-' + Date.now() + Math.floor(Math.random() * 99), layout: 'grid', widthMode: 'boxed', valign: 'center', columns: 2, gap: 28,
					padding: defaultPad, bg: '#f8fafc', radius: 0, borderWidth: 0, borderColor: '#e2e8f0', shadow: 'none', opacity: 1,
					children: [makeDefaultNode('container'), makeDefaultNode('container')]
				});
			case 'section-grid-3':
				return $.extend(base, {
					type: 'section', id: 'sec-' + Date.now() + Math.floor(Math.random() * 99), layout: 'grid', widthMode: 'boxed', valign: 'stretch', columns: 3, gap: 24,
					padding: defaultPad, bg: '#ffffff', radius: 0, borderWidth: 0, borderColor: '#e2e8f0', shadow: 'none', opacity: 1,
					children: [makeDefaultNode('container'), makeDefaultNode('container'), makeDefaultNode('container')]
				});
			case 'section-grid-4':
				return $.extend(base, {
					type: 'section', id: 'sec-' + Date.now() + Math.floor(Math.random() * 99), layout: 'grid', widthMode: 'boxed', valign: 'stretch', columns: 4, gap: 20,
					padding: defaultPad, bg: '#f8fafc', radius: 0, borderWidth: 0, borderColor: '#e2e8f0', shadow: 'none', opacity: 1,
					children: [makeDefaultNode('container'), makeDefaultNode('container'), makeDefaultNode('container'), makeDefaultNode('container')]
				});
			case 'container':
				return $.extend(base, { layout: 'flex-col', columns: 2, gap: 14, padding: 20, bg: '#ffffff', radius: 12, shadow: 'soft', children: [makeDefaultNode('heading'), makeDefaultNode('text')] });
			case 'heading':
				return $.extend(base, { tag: 'h2', text: 'Your Clear Headline Here', color: '#0f172a', fontSize: 32, align: 'left' });
			case 'text':
				return $.extend(base, { text: 'Click directly on this paragraph to write your message. Keep it clear, friendly, and easy to scan.', color: '#475569', fontSize: 16, align: 'left' });
			case 'button':
				return $.extend(base, { text: 'Learn More', url: '#', bg: primaryCol, color: '#ffffff', radius: 10, fontSize: 15, align: 'left', iconNudge: true, newTab: false });
			case 'icon-box':
				return $.extend(base, { icon: 'sparkles', layout: 'top', title: 'Fast & Modern Workflow', text: 'Pair crisp inline SVG icons with concise headlines and descriptions — zero external icon fonts needed.', bg: '#ffffff', color: '#0f172a', accentColor: primaryCol, radius: 14, align: 'left', padding: 20, shadow: 'soft' });
			case 'icon-list':
				return $.extend(base, { items: 'check | Lightweight semantic HTML output\nbolt | Blazing-fast Core Web Vitals\nshield | Self-hosted GDPR Google Fonts', icon: 'check', accentColor: primaryCol, color: '#0f172a', fontSize: 16 });
			case 'pricing-table':
				return $.extend(base, { plan: 'Pro Plan', badge: 'Most Popular', price: '$49', yearlyPrice: '$39', period: '/mo', yearlyPeriod: '/mo billed yearly', showToggle: true, featured: true, features: 'Unlimited Sites & Pages\nTheme Builder & Popups\nPriority Email Support\nAll Future Pro Updates', ctaText: 'Get Started', ctaUrl: '#', bg: '#ffffff', color: '#0f172a', accentColor: primaryCol, radius: 16 });
			case 'testimonial':
				return $.extend(base, { quote: 'Switching to KMBK Page Engine cut our page weight in half while making our marketing pages look ten times cleaner.', author: 'Jordan Avery', role: 'Founder, Northstar Studio', avatar: '', rating: 5, bg: '#ffffff', color: '#0f172a', accentColor: '#f59e0b', radius: 16, shadow: 'soft' });
			case 'progress-bar':
				return $.extend(base, { label: 'Page Speed Score', percent: 98, showPercent: true, accentColor: primaryCol, trackColor: '#e2e8f0', color: '#0f172a' });
			case 'social-links':
				return $.extend(base, { mode: 'profile', style: 'pill', align: 'left', accentColor: primaryCol, links: 'x | https://x.com\nlinkedin | https://linkedin.com\nyoutube | https://youtube.com\ninstagram | https://instagram.com' });
			case 'toc':
				return $.extend(base, { title: 'On This Page', levels: 'h2,h3', bg: '#f8fafc', color: '#0f172a', radius: 12 });
			case 'video':
				return $.extend(base, { videoUrl: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', poster: '', ratio: '16/9', radius: 14, autoplay: false, muted: false, loop: false });
			case 'gallery':
				return $.extend(base, { images: placeholderImg + ' | Showcase Photo 1\n' + placeholderImg + ' | Showcase Photo 2\n' + placeholderImg + ' | Showcase Photo 3', columns: 3, gap: 14, radius: 12, lightbox: true });
			case 'nav-menu':
				return $.extend(base, { menuSlug: '', customLinks: 'Home | /\nAbout | /about\nServices | /services\nContact | /contact', color: '#0f172a' });
			case 'image':
				return $.extend(base, { src: placeholderImg, alt: 'Page image', radius: 12, align: 'center', mask: 'none', lightbox: false });
			case 'image-slider':
				return $.extend(base, { slides: placeholderImg + ' | Slide 1 — Add your photo URL or pick from Media\n' + placeholderImg + ' | Slide 2 — Customize captions easily', height: 360, radius: 14, autoplay: false, interval: 4000 });
			case 'tabs':
				return $.extend(base, { items: 'Overview | Share the main highlight here.\nHow It Works | Explain the simple steps for your visitors.\nPricing | Outline your clear options.' });
			case 'accordion':
				return $.extend(base, { items: 'How do I get started? | Just click any block to customize text, colors, or photos.\nDoes this work on phones? | Yes! Switch to Phone view in the top bar anytime.', bg: '#ffffff', color: '#0f172a' });
			case 'map':
				return $.extend(base, { lat: 49.0333, lng: -118.4400, height: 320 });
			case 'file-download':
				return $.extend(base, { label: 'Download Brochure (PDF)', fileUrl: '#' });
			case 'divider':
				return $.extend(base, { thickness: 1, lineStyle: 'solid', color: '#e2e8f0' });
			case 'spacer':
				return $.extend(base, { height: 40 });
			case 'shortcode':
				return $.extend(base, { shortcode: '[gallery]' });
			case 'custom-code':
				return $.extend(base, { code: '<div style="padding:16px;background:#f8fafc;border-radius:10px;">Paste your HTML or embed code in the Content tab.</div>' });
			// Pro block defaults
			case 'component':
				return $.extend(base, { componentId: cfgComponents[0] ? cfgComponents[0].id : 0 });
			case 'query-loop':
				return $.extend(base, { querySource: 'wp', postType: 'post', columns: 3, limit: 3, showFilters: true, showLoadMore: true, hideThumb: false, hideDate: false, hideExcerpt: false, hideReadMore: false });
			case 'woo-grid':
				return $.extend(base, { columns: 3, limit: 4, category: '', filterMode: 'all', orderby: 'date' });
			case 'woo-single-product':
				return $.extend(base, { productId: 0, showGallery: true, showPrice: true, showExcerpt: true, showCart: true });
			case 'woo-mini-cart':
				return $.extend(base, { label: 'Cart', bg: primaryCol, color: '#ffffff', radius: 999 });
			case 'post-content':
				return $.extend(base, { color: '#1e293b', fontSize: 17 });
			case 'post-featured-image':
				return $.extend(base, { radius: 14, height: 420 });
			case 'post-meta':
				return $.extend(base, { showAuthor: true, showDate: true, showCats: true, showReadTime: true, color: '#64748b' });
			case 'post-comments':
				return $.extend(base, {});
			case 'breadcrumbs':
				return $.extend(base, { sep: '/', color: '#64748b' });
			case 'countdown':
				return $.extend(base, { mode: 'evergreen', targetDate: '', evergreenHours: 48, expiredText: 'This offer has ended.', bg: '#0f172a', color: '#ffffff', accentColor: primaryCol, align: 'center', radius: 14 });
			case 'form':
				return $.extend(base, { submitText: 'Send Message', formAction: 'email', recipientEmail: '', emailSubject: '', redirectUrl: '', sendAutoresponder: false, autoresponderText: 'Thanks for reaching out! We received your message and will reply shortly.', useTurnstile: false, bg: '#ffffff', fields: 'Your Name | text | required\nEmail Address | email | required\nTopic | select | Sales,Support,General\nHow can we help? | textarea | required' });
			case 'before-after':
				return $.extend(base, { beforeSrc: placeholderImg, afterSrc: placeholderImg, height: 340, radius: 12 });
			case 'animated-headline':
				return $.extend(base, { tag: 'h2', prefix: 'Build websites that feel', words: 'Effortless\nModern\nFast', suffix: 'every day', animStyle: 'slide', speed: 2400, color: '#0f172a', accentColor: primaryCol, fontSize: 38, align: 'center' });
			case 'effect-block':
				return $.extend(base, { badge: 'Highlight', title: 'Stand-Out Feature Card', body: 'Use this card to draw attention to a key benefit, service, or announcement.', hoverEffect: 'lift', bg: '#0f172a', color: '#f8fafc', accentColor: '#818cf8', radius: 16, align: 'left' });
			case 'marquee':
				return $.extend(base, { items: 'Fast Performance\nClean Design\nMobile Ready\nZero Coding Needed', bg: '#0f172a', color: '#f8fafc', fontSize: 17, speed: 20 });
			case 'counter':
				return $.extend(base, { target: 2500, prefix: '', suffix: '+', label: 'Happy Customers', color: primaryCol, fontSize: 48, align: 'center' });
			case 'svg-draw':
				return $.extend(base, { color: primaryCol, thickness: 3 });
			case 'clock':
				return $.extend(base, { clockFormat: '12', showSeconds: true, showDate: true, color: '#0f172a', bg: 'transparent', fontSize: 34, align: 'center' });
			default:
				return base;
		}
	}

	function insertBlock(type, explicitTargetId) {
		var node = makeDefaultNode(type);
		if (node.type === 'section') {
			state.tree.push(node);
		} else {
			var targetInfo = (explicitTargetId || state.selectedId) ? findNodeInfo(explicitTargetId || state.selectedId) : null;
			if (targetInfo && Array.isArray(targetInfo.node.children)) {
				targetInfo.node.children.push(node);
			} else if (targetInfo && targetInfo.parent && Array.isArray(targetInfo.parent.children)) {
				targetInfo.parent.children.splice(targetInfo.index + 1, 0, node);
			} else {
				if (!state.tree.length) state.tree.push(makeDefaultNode('section'));
				state.tree[state.tree.length - 1].children.push(node);
			}
		}
		state.selectedId = node.id;
		pushHistory();
		renderCanvas();
		setSidebarMode('edit');
		refreshInspector();
		showToast('Added ' + friendlyName(node.type));
	}

	// =================================================================
	// MEDIA PICKER & BRAND STYLES
	// =================================================================
	function openMediaPicker(onSelect) {
		state.mediaCallback = onSelect;
		$('#kmbkpe-media-modal').css('display', 'flex');
		loadMediaGrid('');
	}

	function loadMediaGrid(search) {
		var $grid = $('#kmbkpe-media-grid').html('<p style="grid-column:1/-1;text-align:center;color:var(--kmbkpe-muted);padding:24px;">Loading your WordPress Media Library...</p>');
		$.post(cfg.ajaxUrl, {
			action: 'kmbk_page_engine_list_media',
			nonce: cfg.nonce,
			search: search || ''
		}, function (res) {
			$grid.empty();
			if (!res || !res.success || !res.data.items.length) {
				$grid.html('<p style="grid-column:1/-1;text-align:center;color:var(--kmbkpe-muted);padding:24px;">No images found. Click "Upload Image" above to add one.</p>');
				return;
			}
			res.data.items.forEach(function (item) {
				var $c = $('<div class="kmbkpe-media-card"><img src="' + escHtml(item.thumb) + '" alt="" /><span>' + escHtml(item.title || 'Image') + '</span></div>');
				$c.on('click', function () {
					if (state.mediaCallback) state.mediaCallback(item);
					$('#kmbkpe-media-modal').hide();
				});
				$grid.append($c);
			});
		});
	}

	function makeMediaInput(label, value, onChange) {
		var $grp = $('<div class="kmbkpe-form-group"><label>' + escHtml(label) + '</label><div class="kmbkpe-media-pick-row"><input type="text" value="' + escHtml(value || '') + '" placeholder="Choose an image or paste a URL..." /><button type="button" class="kmbkpe-pick-btn">Choose Image</button></div></div>');
		var $inp = $grp.find('input');
		$inp.on('input', function () { onChange($(this).val()); });
		$grp.find('.kmbkpe-pick-btn').on('click', function () {
			openMediaPicker(function (item) {
				$inp.val(item.url);
				onChange(item.url);
			});
		});
		return $grp;
	}

	function openDesignModal() {
		renderBrandModal();
		$('#kmbkpe-design-modal').css('display', 'flex');
	}

	function renderBrandModal() {
		var $b = $('#kmbkpe-design-visual-body').empty();
		cfgDesign.typography = Array.isArray(cfgDesign.typography) ? cfgDesign.typography : [];
		cfgDesign.spacing = Array.isArray(cfgDesign.spacing) ? cfgDesign.spacing : [];
		$b.append('<div class="kmbkpe-group-heading">Site Font (Google Fonts)</div>');
		var $gf = $('<div class="kmbkpe-form-group"><label>Google Font Family (e.g. Inter:wght@400;600;700 or Playfair+Display:wght@600;700)</label><input type="text" value="' + escHtml(cfgDesign.google_fonts || '') + '" /></div>');
		$gf.find('input').on('input', function () { cfgDesign.google_fonts = $(this).val(); });
		$b.append($gf);

		$b.append('<div class="kmbkpe-group-heading">Typography Tokens</div>');
		cfgDesign.typography.forEach(function (style, i) {
			var $r = $('<div class="kmbkpe-ds-row"><input type="text" placeholder="Style name" aria-label="Typography style name" /><input type="number" min="10" max="96" step="1" aria-label="Font size in pixels" /><input type="number" min="1" max="3" step="0.05" aria-label="Line height" /><select aria-label="Font weight"><option value="300">300</option><option value="400">400</option><option value="500">500</option><option value="600">600</option><option value="700">700</option><option value="800">800</option></select><button type="button" class="kmbkpe-tool-btn is-danger" aria-label="Remove typography style">&times;</button></div>');
			$r.find('input').eq(0).val(style.name || '').on('input', function () {
				style.name = $(this).val();
				style.slug = designSlug(style.name);
			});
			$r.find('input').eq(1).val(style.size || 16).on('input', function () { style.size = $(this).val(); });
			$r.find('input').eq(2).val(style.line_height || 1.5).on('input', function () { style.line_height = $(this).val(); });
			$r.find('select').val(String(style.weight || 400)).on('change', function () { style.weight = $(this).val(); });
			$r.find('button').on('click', function () { cfgDesign.typography.splice(i, 1); renderBrandModal(); });
			$b.append($r);
		});
		$b.append(
			$('<button type="button" class="kmbkpe-mini-pill">+ Add Typography Style</button>').on('click', function () {
				cfgDesign.typography.push({ name: 'New style', slug: 'new-style', size: 18, line_height: 1.5, weight: 400 });
				renderBrandModal();
			})
		);

		$b.append('<div class="kmbkpe-group-heading">Spacing Tokens (pixels)</div>');
		cfgDesign.spacing.forEach(function (space, i) {
			var $r = $('<div class="kmbkpe-ds-row"><input type="text" placeholder="Token name" aria-label="Spacing token name" /><input type="number" min="0" max="256" step="1" aria-label="Spacing in pixels" /><span>px</span><button type="button" class="kmbkpe-tool-btn is-danger" aria-label="Remove spacing token">&times;</button></div>');
			$r.find('input').eq(0).val(space.name || '').on('input', function () {
				space.name = $(this).val();
				space.slug = designSlug(space.name);
			});
			$r.find('input').eq(1).val(space.size || 0).on('input', function () { space.size = $(this).val(); });
			$r.find('button').on('click', function () { cfgDesign.spacing.splice(i, 1); renderBrandModal(); });
			$b.append($r);
		});
		$b.append(
			$('<button type="button" class="kmbkpe-mini-pill" style="margin-bottom:14px;">+ Add Spacing Token</button>').on('click', function () {
				cfgDesign.spacing.push({ name: 'New space', slug: 'new-space', size: 24 });
				renderBrandModal();
			})
		);

		$b.append('<div class="kmbkpe-group-heading">Brand Color Palette</div>');
		(cfgDesign.colors || []).forEach(function (c, i) {
			var $r = $('<div class="kmbkpe-ds-row"><input type="text" style="width:150px;" value="' + escHtml(c.name) + '" placeholder="Color Name" /><input type="color" style="width:52px;height:34px;padding:2px;" value="' + escHtml(c.value) + '" /><input type="text" style="flex:1;" value="' + escHtml(c.var) + '" placeholder="--kmbkpe-brand" /><button type="button" class="kmbkpe-tool-btn is-danger">&times;</button></div>');
			$r.find('input').eq(0).on('input', function () { c.name = $(this).val(); });
			$r.find('input').eq(1).on('input', function () { c.value = $(this).val(); });
			$r.find('input').eq(2).on('input', function () { c.var = $(this).val(); });
			$r.find('button').on('click', function () { cfgDesign.colors.splice(i, 1); renderBrandModal(); });
			$b.append($r);
		});
		var $addC = $('<button type="button" class="kmbkpe-mini-pill" style="margin-bottom:14px;">+ Add Brand Color</button>').on('click', function () {
			cfgDesign.colors.push({ name: 'New Color', var: '--kmbkpe-color-' + (cfgDesign.colors.length + 1), value: '#4f46e5' });
			renderBrandModal();
		});
		$b.append($addC);

		$b.append('<div class="kmbkpe-group-heading">Reusable Style Presets (Classes)</div>');
		(cfgDesign.classes || []).forEach(function (cl, i) {
			var $r = $('<div class="kmbkpe-ds-row"><input type="text" style="width:170px;" value="' + escHtml(cl.name) + '" placeholder="style-name" /><input type="text" style="flex:1;" value="' + escHtml(cl.css) + '" placeholder="border-radius: 16px; padding: 24px;" /><button type="button" class="kmbkpe-tool-btn is-danger">&times;</button></div>');
			$r.find('input').eq(0).on('input', function () { cl.name = $(this).val(); });
			$r.find('input').eq(1).on('input', function () { cl.css = $(this).val(); });
			$r.find('button').on('click', function () { cfgDesign.classes.splice(i, 1); renderBrandModal(); });
			$b.append($r);
		});
		var $addCl = $('<button type="button" class="kmbkpe-mini-pill">+ Add Style Preset</button>').on('click', function () {
			cfgDesign.classes.push({ name: 'kmbkpe-preset-' + (cfgDesign.classes.length + 1), css: 'border-radius: 14px; padding: 24px;' });
			renderBrandModal();
		});
		$b.append($addCl);
	}

	function saveBrandStyles() {
		$.post(cfg.ajaxUrl, {
			action: 'kmbk_page_engine_save_brand_styles',
			nonce: cfg.nonce,
			design: JSON.stringify(cfgDesign)
		}, function (res) {
			if (res && res.success) {
				$('#kmbkpe-design-modal').hide();
				syncLiveCustomCss();
				showToast('Brand Styles saved!');
			} else {
				showToast((res && res.data) || 'Could not save Brand Styles.');
			}
		}).fail(function () { showToast('Could not save Brand Styles. Please try again.'); });
	}

	function getElementAccessibleName(el) {
		var labelledBy = el.getAttribute('aria-labelledby');
		if (labelledBy) {
			var labelText = labelledBy.split(/\s+/).map(function (id) {
				var label = document.getElementById(id);
				return label ? label.textContent : '';
			}).join(' ').trim();
			if (labelText) return labelText;
		}
		return (el.getAttribute('aria-label') || el.getAttribute('title') || el.textContent || '').trim();
	}

	function parseOpaqueRgb(value) {
		var match = String(value || '').match(/^rgba?\(([^)]+)\)$/i);
		if (!match) return null;
		var parts = match[1].split(',').map(function (part) { return parseFloat(part.trim()); });
		if (parts.length < 3 || (parts.length > 3 && parts[3] < 0.99)) return null;
		return parts.slice(0, 3);
	}

	function getOpaqueBackground(el, root) {
		var current = el;
		while (current && root.contains(current)) {
			var style = window.getComputedStyle(current);
			if (style.backgroundImage && style.backgroundImage !== 'none') return null;
			var color = parseOpaqueRgb(style.backgroundColor);
			if (color) return color;
			if (current === root) break;
			current = current.parentElement;
		}
		return null;
	}

	function relativeLuminance(rgb) {
		var channels = rgb.map(function (value) {
			var normalized = value / 255;
			return normalized <= 0.04045 ? normalized / 12.92 : Math.pow((normalized + 0.055) / 1.055, 2.4);
		});
		return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
	}

	function accessibilityAudit() {
		var root = document.getElementById('kmbkpe-artboard');
		var issues = [];
		if (!root) return issues;

		function addIssue(el, message, kind) {
			var wrapper = el && el.closest ? el.closest('.kmbkpe-builder-element') : null;
			issues.push({
				message: message,
				kind: kind || 'Review',
				nodeId: wrapper ? wrapper.id : ''
			});
		}

		var headings = Array.prototype.slice.call(root.querySelectorAll('h1,h2,h3,h4,h5,h6'));
		var priorLevel = 0;
		var h1Count = 0;
		headings.forEach(function (heading) {
			var level = parseInt(heading.tagName.substring(1), 10);
			if (level === 1) h1Count++;
			if (priorLevel && level > priorLevel + 1) {
				addIssue(heading, 'Heading level jumps from H' + priorLevel + ' to H' + level + '.', 'Heading order');
			}
			priorLevel = level;
		});
		if (headings.length && !h1Count) {
			addIssue(headings[0], 'No H1 heading appears in the preview. Consider adding one if this is the page’s main content.', 'Heading order');
		}
		if (h1Count > 1) {
			addIssue(headings[1], 'More than one H1 heading appears in the preview. Review the page outline.', 'Heading order');
		}

		Array.prototype.forEach.call(root.querySelectorAll('img'), function (image) {
			if (!image.hasAttribute('alt')) {
				addIssue(image, 'Image is missing an alt attribute. Add a description, or use alt="" if it is decorative.', 'Image alternative');
			}
		});

		Array.prototype.forEach.call(root.querySelectorAll('iframe'), function (frame) {
			if (!frame.getAttribute('title') || !frame.getAttribute('title').trim()) {
				addIssue(frame, 'Embedded content has no descriptive title.', 'Frame title');
			}
		});

		Array.prototype.forEach.call(root.querySelectorAll('a,button,[role="button"]'), function (control) {
			if (!getElementAccessibleName(control)) {
				addIssue(control, 'Link or button has no discernible text or accessible name.', 'Control name');
			}
		});

		Array.prototype.forEach.call(root.querySelectorAll('input,select,textarea'), function (control) {
			if (control.type === 'hidden') return;
			var hasLabel = control.labels && control.labels.length > 0;
			var hasAria = control.hasAttribute('aria-label') || control.hasAttribute('aria-labelledby');
			if (!hasLabel && !hasAria) {
				addIssue(control, 'Form control has no associated label.', 'Form label');
			}
		});

		Array.prototype.forEach.call(root.querySelectorAll('h1,h2,h3,h4,h5,h6,p,a,button,label,li'), function (textEl) {
			if (!textEl.textContent.trim()) return;
			var foreground = parseOpaqueRgb(window.getComputedStyle(textEl).color);
			var background = getOpaqueBackground(textEl, root);
			if (!foreground || !background) return;

			var computed = window.getComputedStyle(textEl);
			var fontSize = parseFloat(computed.fontSize) || 16;
			var isBold = parseInt(computed.fontWeight, 10) >= 700;
			var threshold = fontSize >= 24 || (fontSize >= 18.66 && isBold) ? 3 : 4.5;
			var l1 = relativeLuminance(foreground);
			var l2 = relativeLuminance(background);
			var ratio = (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
			if (ratio < threshold) {
				addIssue(textEl, 'Text contrast is approximately ' + ratio.toFixed(2) + ':1; aim for at least ' + threshold + ':1.', 'Text contrast');
			}
		});

		return issues;
	}

	function renderAccessibilityResults() {
		var $results = $('#kmbkpe-accessibility-results').empty();
		var issues = accessibilityAudit();
		if (!issues.length) {
			$results.append($('<p class="kmbkpe-a11y-summary"></p>').text('No issues found in the checks that could be measured in this preview.'));
		} else {
			$results.append($('<p class="kmbkpe-a11y-summary"></p>').text(issues.length + ' item(s) to review. Some checks are heuristic; verify the published page with assistive technology and manual testing.'));
			var $list = $('<ul class="kmbkpe-a11y-results-list"></ul>');
			issues.forEach(function (issue) {
				var $item = $('<li></li>');
				$item.append($('<strong></strong>').text(issue.kind + ': '));
				$item.append($('<span></span>').text(issue.message));
				if (issue.nodeId) {
					$('<button type="button" class="kmbkpe-mini-pill"></button>').text('Select element').on('click', function () {
						$('#kmbkpe-accessibility-modal').hide();
						selectNode(issue.nodeId);
					}).appendTo($item);
				}
				$list.append($item);
			});
			$results.append($list);
		}
		$results.append($('<p class="kmbkpe-subhint"></p>').text('Contrast results skip gradients and transparent backgrounds. This tool does not certify WCAG compliance.'));
	}

	// =================================================================
	// LIVE CSS SYNC & ANIMATION PREVIEW
	// =================================================================
	function syncLiveCustomCss() {
		var rules = [];
		var vars = [];
		if (cfgDesign.colors) {
			cfgDesign.colors.forEach(function (c) { vars.push(c.var + ':' + c.value + ';'); });
		}
		(cfgDesign.variables || []).forEach(function (v) {
			if (v.name && v.value !== undefined) vars.push(v.name + ':' + v.value + ';');
		});
		(cfgDesign.typography || []).forEach(function (style) {
			var slug = designSlug(style.slug || style.name);
			vars.push('--kmbkpe-type-' + slug + '-size:' + (parseInt(style.size, 10) || 16) + 'px;');
			vars.push('--kmbkpe-type-' + slug + '-line-height:' + (parseFloat(style.line_height) || 1.5) + ';');
			vars.push('--kmbkpe-type-' + slug + '-weight:' + (parseInt(style.weight, 10) || 400) + ';');
			rules.push('.kmbkpe-type-' + slug + ',.kmbkpe-type-' + slug + ' *{font-size:var(--kmbkpe-type-' + slug + '-size)!important;line-height:var(--kmbkpe-type-' + slug + '-line-height)!important;font-weight:var(--kmbkpe-type-' + slug + '-weight)!important;}');
		});
		(cfgDesign.spacing || []).forEach(function (space) {
			var slug = designSlug(space.slug || space.name);
			vars.push('--kmbkpe-space-token-' + slug + ':' + Math.max(0, Math.min(256, parseInt(space.size, 10) || 0)) + 'px;');
			rules.push('.kmbkpe-space-token-' + slug + '{padding:var(--kmbkpe-space-token-' + slug + ')!important;}');
		});
		if (vars.length) {
			rules.push(':root { --kmbkpe-container-width:' + boxedWidth + 'px; ' + vars.join(' ') + ' }');
		}
		if (cfgDesign.classes) {
			cfgDesign.classes.forEach(function (cl) {
				if (cl.name && cl.css) rules.push('.' + cl.name + ' { ' + cl.css + ' }');
			});
		}
		function walk(list) {
			(list || []).forEach(function (n) {
				if (n.customCss && n.id) rules.push(n.customCss.replace(/selector/g, '#' + n.id));
				if (n.states) {
					['hover', 'focus'].forEach(function (st) {
						var s = n.states[st];
						if (!s) return;
						var decls = [];
						if (s.bg) decls.push('background-color:' + s.bg + ' !important;');
						if (s.color) decls.push('color:' + s.color + ' !important;');
						if (s.borderColor) decls.push('border-color:' + s.borderColor + ' !important;');
						if (s.opacity !== undefined && s.opacity !== '') decls.push('opacity:' + parseFloat(s.opacity) + ' !important;');
						var tf = [];
						if (s.scale && parseFloat(s.scale) !== 1) tf.push('scale(' + parseFloat(s.scale) + ')');
						if (s.translateY && parseFloat(s.translateY) !== 0) tf.push('translateY(' + parseFloat(s.translateY) + 'px)');
						if (tf.length) decls.push('transform:' + tf.join(' ') + ' !important;');
						if (s.shadow && s.shadow !== 'none') {
							var shMap = { soft: '0 10px 30px -10px rgba(15,23,42,0.16)', elevated: '0 22px 50px -12px rgba(15,23,42,0.28)', glow: '0 0 28px rgba(79,70,229,0.4)' };
							if (shMap[s.shadow]) decls.push('box-shadow:' + shMap[s.shadow] + ' !important;');
						}
						if (decls.length) rules.push('#' + n.id + ':' + st + ' { transition:all 0.22s ease; ' + decls.join(' ') + ' }');
					});
				}
				if (Array.isArray(n.children)) walk(n.children);
			});
		}
		walk(state.tree);
		var $st = $('#kmbkpe-live-style');
		if (!$st.length) $st = $('<style id="kmbkpe-live-style"></style>').appendTo('head');
		$st.text(rules.join('\n'));
	}

	var ANIM_EASING_MAP = {
		smooth: 'cubic-bezier(0.22,1,0.36,1)',
		'ease-out': 'cubic-bezier(0,0,0.2,1)',
		'ease-in-out': 'cubic-bezier(0.4,0,0.2,1)',
		linear: 'linear',
		snappy: 'cubic-bezier(0.16,1,0.3,1)',
		bounce: 'cubic-bezier(0.34,1.56,0.64,1)'
	};

	function previewEntranceEffect(id, entrance, opts) {
		var $t = $('#' + id);
		if (!$t.length || !entrance || entrance === 'none') return;
		var prevTimer = $t.data('kmbkpePreviewTimer');
		if (prevTimer) clearTimeout(prevTimer);

		var cfg = opts || (findNodeInfo(id) ? findNodeInfo(id).node : {}) || {};
		var dur = Math.max(100, Math.min(5000, parseInt(cfg.entranceDuration, 10) || 700));
		var delay = Math.max(0, Math.min(5000, parseInt(cfg.entranceDelay, 10) || 0));
		var dist = Math.max(4, Math.min(200, parseInt(cfg.entranceDistance, 10) || 26));
		var ease = ANIM_EASING_MAP[cfg.entranceEasing] || ANIM_EASING_MAP.smooth;
		var dir = cfg.entranceDirection || 'none';
		var ax = '0px', ay = '0px';
		if (dir === 'up') ay = dist + 'px';
		else if (dir === 'down') ay = (-dist) + 'px';
		else if (dir === 'left') ax = dist + 'px';
		else if (dir === 'right') ax = (-dist) + 'px';

		var el = $t[0];
		el.style.setProperty('--kmbkpe-anim-dur', dur + 'ms');
		el.style.setProperty('--kmbkpe-anim-delay', delay + 'ms');
		el.style.setProperty('--kmbkpe-anim-ease', ease);
		el.style.setProperty('--kmbkpe-anim-dist', dist + 'px');
		el.style.setProperty('--kmbkpe-anim-x', ax);
		el.style.setProperty('--kmbkpe-anim-y', ay);
		el.style.setProperty('transition', 'none', 'important');

		var cls = 'kmbkpe-live-' + entrance;
		$t.removeClass(function (idx, c) {
			return (c.match(/(^|\s)kmbkpe-live-\S+/g) || []).join(' ');
		}).addClass(cls + ' kmbkpe-live-prep');

		void el.offsetWidth;

		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				var playEase = (entrance === 'spring-pop' && !cfg.entranceEasing) ? ANIM_EASING_MAP.bounce : ease;
				var tr = 'opacity ' + dur + 'ms ' + playEase + ' ' + delay + 'ms, ' +
					'transform ' + dur + 'ms ' + playEase + ' ' + delay + 'ms, ' +
					'filter ' + dur + 'ms ease ' + delay + 'ms, ' +
					'clip-path ' + dur + 'ms ' + playEase + ' ' + delay + 'ms';
				el.style.setProperty('transition', tr, 'important');
				$t.removeClass('kmbkpe-live-prep').addClass('kmbkpe-live-play');
				var timer = setTimeout(function () {
					$t.removeClass(cls + ' kmbkpe-live-play');
					el.style.removeProperty('transition');
					['--kmbkpe-anim-dur', '--kmbkpe-anim-delay', '--kmbkpe-anim-ease', '--kmbkpe-anim-dist', '--kmbkpe-anim-x', '--kmbkpe-anim-y'].forEach(function (prop) {
						el.style.removeProperty(prop);
					});
				}, dur + delay + 180);
				$t.data('kmbkpePreviewTimer', timer);
			});
		});
	}

	// =================================================================
	// NODE ACTIONS
	// =================================================================
	function moveNode(id, dir) {
		var info = findNodeInfo(id);
		if (!info) return;
		var ni = info.index + dir;
		if (ni < 0 || ni >= info.list.length) return;
		var item = info.list.splice(info.index, 1)[0];
		info.list.splice(ni, 0, item);
		pushHistory(); renderCanvas();
	}

	function duplicateNode(id) {
		var info = findNodeInfo(id);
		if (!info) return;
		var copy = cloneWithFreshIds(info.node);
		info.list.splice(info.index + 1, 0, copy);
		state.selectedId = copy.id;
		pushHistory(); renderCanvas(); refreshInspector();
		showToast('Duplicated ' + friendlyName(copy.type));
	}

	function deleteNode(id) {
		var info = findNodeInfo(id);
		if (!info) return;
		info.list.splice(info.index, 1);
		if (state.selectedId === id) state.selectedId = null;
		pushHistory(); renderCanvas(); refreshInspector();
		showToast('Removed ' + friendlyName(info.node.type));
	}

	function moveNodeToTarget(dragId, dropId, inside) {
		if (!dragId || !dropId || dragId === dropId) return;
		var dInfo = findNodeInfo(dragId);
		if (!dInfo) return;
		// Prevent dropping parent into its own descendant
		if (findNodeInfo(dropId, dInfo.node.children || [])) return;
		var moving = dInfo.list.splice(dInfo.index, 1)[0];
		var tInfo = findNodeInfo(dropId);
		if (!tInfo) { state.tree.push(moving); return; }
		if (inside && Array.isArray(tInfo.node.children) && moving.type !== 'section') {
			tInfo.node.children.push(moving);
		} else {
			tInfo.list.splice(tInfo.index + 1, 0, moving);
		}
		pushHistory(); renderCanvas();
	}

	// =================================================================
	// CANVAS RENDERER
	// =================================================================
	function buildMiniTab(node, isSection) {
		var $tab = $('<div class="kmbkpe-mini-tab ' + (isSection ? 'kmbkpe-mini-tab-section' : 'kmbkpe-mini-tab-element') + '"><span class="kmbkpe-mini-tab-label">' + escHtml(friendlyName(node.type)) + '</span></div>');
		var acts = [
			{ t: 'Move Up', i: '↑', fn: function () { moveNode(node.id, -1); } },
			{ t: 'Move Down', i: '↓', fn: function () { moveNode(node.id, 1); } },
			{ t: 'Duplicate', i: '⧉', fn: function () { duplicateNode(node.id); } },
			{ t: 'Delete', i: '×', cls: 'is-danger', fn: function () { deleteNode(node.id); } }
		];
		acts.forEach(function (a) {
			var $b = $('<button type="button" class="kmbkpe-mini-action ' + (a.cls || '') + '" title="' + a.t + '">' + a.i + '</button>');
			$b.on('click', function (e) { e.stopPropagation(); a.fn(); });
			$tab.append($b);
		});
		return $tab;
	}

	function buildTypoCss(el, base) {
		var out = $.extend({}, base || {});
		if (el.fontFamily) out.fontFamily = el.fontFamily;
		if (el.fontWeight) out.fontWeight = el.fontWeight;
		if (el.lineHeight) out.lineHeight = el.lineHeight;
		if (el.letterSpacing) out.letterSpacing = el.letterSpacing;
		if (el.textTransform && el.textTransform !== 'none') out.textTransform = el.textTransform;
		if (el.maxWidth) {
			out.maxWidth = el.maxWidth;
			var al = getBpProp(el, 'align', 'left');
			if (al === 'center') { out.marginLeft = 'auto'; out.marginRight = 'auto'; }
		}
		return out;
	}

	function resolveSideCss(node, prefix, side, fallbackNum) {
		var key = prefix + side;
		var v = getBpProp(node, key, '');
		if (v !== '' && v !== undefined && v !== null) {
			var s = String(v).trim();
			return /^\-?\d+(\.\d+)?$/.test(s) ? s + 'px' : s;
		}
		var uni = getBpProp(node, prefix, fallbackNum);
		if (uni !== '' && uni !== undefined && uni !== null) {
			var u = String(uni).trim();
			return /^\-?\d+(\.\d+)?$/.test(u) ? u + 'px' : u;
		}
		return fallbackNum + 'px';
	}

	function applyBoxCss($el, node, defaultPadVal) {
		$el.css({
			paddingTop: resolveSideCss(node, 'padding', 'Top', defaultPadVal),
			paddingRight: resolveSideCss(node, 'padding', 'Right', defaultPadVal),
			paddingBottom: resolveSideCss(node, 'padding', 'Bottom', defaultPadVal),
			paddingLeft: resolveSideCss(node, 'padding', 'Left', defaultPadVal),
			marginTop: resolveSideCss(node, 'margin', 'Top', 0),
			marginRight: resolveSideCss(node, 'margin', 'Right', 0),
			marginBottom: resolveSideCss(node, 'margin', 'Bottom', 0),
			marginLeft: resolveSideCss(node, 'margin', 'Left', 0)
		});
		if (node.borderWidth && parseInt(node.borderWidth, 10) > 0) {
			$el.css({ borderWidth: parseInt(node.borderWidth, 10) + 'px', borderStyle: 'solid', borderColor: node.borderColor || '#e2e8f0' });
		}
		if (node.minHeight) $el.css('minHeight', node.minHeight);
		if (node.zIndex !== undefined && node.zIndex !== '') $el.css('zIndex', node.zIndex);
	}

	function copyStyleFrom(id) {
		var info = findNodeInfo(id);
		if (!info) return;
		var snap = {};
		STYLE_CLIPBOARD_KEYS.forEach(function (k) {
			if (info.node[k] !== undefined) snap[k] = JSON.parse(JSON.stringify(info.node[k]));
		});
		state.copiedStyle = snap;
		$('#kmbkpe-paste-style').prop('disabled', false);
		showToast('Style copied from ' + friendlyName(info.node.type));
	}

	function pasteStyleTo(id) {
		if (!state.copiedStyle) {
			showToast('Copy a style first (Ctrl+Shift+C)');
			return;
		}
		var info = findNodeInfo(id);
		if (!info) return;
		STYLE_CLIPBOARD_KEYS.forEach(function (k) {
			if (state.copiedStyle[k] !== undefined) {
				info.node[k] = JSON.parse(JSON.stringify(state.copiedStyle[k]));
			}
		});
		pushHistory(); renderCanvas(); refreshInspector();
		showToast('Style pasted onto ' + friendlyName(info.node.type));
	}

	function openContextMenu(e, nodeId) {
		e.preventDefault();
		e.stopPropagation();
		state.ctxTargetId = nodeId;
		selectNode(nodeId);
		var $m = $('#kmbkpe-ctx-menu');
		$m.find('[data-act="paste-style"]').prop('disabled', !state.copiedStyle);
		var x = Math.min(e.clientX, window.innerWidth - 200);
		var y = Math.min(e.clientY, window.innerHeight - 280);
		$m.css({ left: x + 'px', top: y + 'px' }).removeAttr('hidden');
	}

	function wireInlineEdit($el, obj, prop) {
		$el.attr('contenteditable', 'true');
		$el.on('click', function (e) { e.stopPropagation(); selectNode(obj.id); });
		$el.on('mouseup keyup', function () {
			if (obj.type === 'text') updateInlineToolbar();
		});
		$el.on('blur', function () {
			setTimeout(function () {
				if (!$(document.activeElement).closest('#kmbkpe-inline-toolbar').length) {
					$('#kmbkpe-inline-toolbar').attr('hidden', true);
				}
			}, 160);
			var val = prop === 'text' && obj.type === 'text' ? $(this).html() : $(this).text();
			if (obj[prop] !== val) {
				obj[prop] = val;
				pushHistory();
				refreshInspector();
			}
		});
	}

	function updateInlineToolbar() {
		var sel = window.getSelection();
		var $tb = $('#kmbkpe-inline-toolbar');
		if (!sel || sel.isCollapsed || !sel.rangeCount) {
			$tb.attr('hidden', true);
			return;
		}
		var range = sel.getRangeAt(0);
		var rect = range.getBoundingClientRect();
		if (!rect || (!rect.width && !rect.height)) {
			$tb.attr('hidden', true);
			return;
		}
		$tb.css({
			left: Math.max(12, Math.min(window.innerWidth - 220, rect.left + rect.width / 2 - 95)) + 'px',
			top: Math.max(58, rect.top - 44) + 'px'
		}).removeAttr('hidden');
	}

	function renderElementMarkup(el) {
		var align = getBpProp(el, 'align', 'left');
		var fs = getBpProp(el, 'fontSize', el.type === 'heading' ? 32 : 16);
		switch (el.type) {
			case 'heading': {
				var tag = el.tag || 'h2';
				var $h = $('<' + tag + ' class="kmbkpe-heading"></' + tag + '>').text(el.text || 'Heading').css(buildTypoCss(el, { color: el.color || '#0f172a', fontSize: fs + 'px', textAlign: align }));
				wireInlineEdit($h, el, 'text');
				return $h;
			}
			case 'text': {
				var $t = $('<div class="kmbkpe-text"></div>').html(el.text || '').css(buildTypoCss(el, { color: el.color || '#475569', fontSize: fs + 'px', textAlign: align, lineHeight: el.lineHeight || 1.7 }));
				wireInlineEdit($t, el, 'text');
				return $t;
			}
			case 'button':
				return $('<div class="kmbkpe-btn-wrap"></div>').css('textAlign', align).append(
					$('<span class="kmbkpe-button"></span>').css(buildTypoCss(el, { backgroundColor: el.bg || primaryCol, color: el.color || '#fff', fontSize: fs + 'px', borderRadius: (el.radius || 10) + 'px', padding: '12px 24px', display: 'inline-flex', alignItems: 'center', gap: '6px', fontWeight: el.fontWeight || 600 })).text((el.text || 'Button') + (el.iconNudge ? ' →' : ''))
				);
			case 'icon-box': {
				var isSide = el.layout === 'left';
				return $('<div class="kmbkpe-icon-box ' + (isSide ? 'kmbkpe-icon-box-side' : '') + '"></div>')
					.css({ background: el.bg || '#ffffff', color: el.color || '#0f172a', borderRadius: (el.radius || 14) + 'px', textAlign: isSide ? 'left' : align })
					.html('<span class="kmbkpe-icon-badge" style="color:' + escHtml(el.accentColor || primaryCol) + ';">✦</span><div><h3 class="kmbkpe-icon-box-title">' + escHtml(el.title || 'Icon Box') + '</h3><p class="kmbkpe-icon-box-text">' + escHtml(el.text || '') + '</p></div>');
			}
			case 'icon-list': {
				var lLines = (el.items || 'check | First benefit\ncheck | Second benefit').split('\n').filter(Boolean);
				var $ul = $('<ul class="kmbkpe-icon-list"></ul>').css({ color: el.color || '#0f172a', fontSize: fs + 'px' });
				lLines.forEach(function (l) {
					var p = l.split('|');
					var txt = p.length > 1 ? p[1].trim() : p[0].trim();
					$ul.append('<li><span class="kmbkpe-il-icon" style="color:' + escHtml(el.accentColor || primaryCol) + ';">✓</span><span>' + escHtml(txt) + '</span></li>');
				});
				return $ul;
			}
			case 'pricing-table': {
				var feats = (el.features || 'Feature 1\nFeature 2').split('\n').filter(Boolean);
				var featHtml = feats.map(function (f) { return '<li><span style="color:' + escHtml(el.accentColor || primaryCol) + ';">✓</span> ' + escHtml(f.trim()) + '</li>'; }).join('');
				return $('<div class="kmbkpe-pricing-card' + (el.featured ? ' is-featured' : '') + '"></div>')
					.css({ background: el.bg || '#ffffff', color: el.color || '#0f172a', borderRadius: (el.radius || 16) + 'px', borderColor: el.featured ? (el.accentColor || primaryCol) : '#e2e8f0' })
					.html(
						(el.badge ? '<span class="kmbkpe-pricing-badge" style="background:' + escHtml(el.accentColor || primaryCol) + ';">' + escHtml(el.badge) + '</span>' : '') +
						'<h3 class="kmbkpe-pricing-plan">' + escHtml(el.plan || 'Pro Plan') + '</h3>' +
						'<div class="kmbkpe-pricing-price"><strong style="color:' + escHtml(el.accentColor || primaryCol) + ';">' + escHtml(el.price || '$49') + '</strong><span>' + escHtml(el.period || '/mo') + '</span></div>' +
						'<ul class="kmbkpe-pricing-features">' + featHtml + '</ul>' +
						'<span class="kmbkpe-pricing-cta" style="background:' + escHtml(el.accentColor || primaryCol) + ';">' + escHtml(el.ctaText || 'Get Started') + '</span>'
					);
			}
			case 'testimonial': {
				var stars = '';
				for (var si = 0; si < (parseInt(el.rating, 10) || 5); si++) stars += '★';
				return $('<figure class="kmbkpe-testimonial"></figure>')
					.css({ background: el.bg || '#ffffff', color: el.color || '#0f172a', borderRadius: (el.radius || 16) + 'px' })
					.html('<div class="kmbkpe-testi-stars" style="color:' + escHtml(el.accentColor || '#f59e0b') + ';">' + stars + '</div><blockquote class="kmbkpe-testi-quote">“' + escHtml(el.quote || '') + '”</blockquote><figcaption class="kmbkpe-testi-meta">' + (el.avatar ? '<img src="' + escHtml(el.avatar) + '" class="kmbkpe-testi-avatar" alt="" />' : '') + '<div><strong>' + escHtml(el.author || 'Customer') + '</strong><span>' + escHtml(el.role || '') + '</span></div></figcaption>');
			}
			case 'progress-bar': {
				var pct = Math.max(0, Math.min(100, parseInt(el.percent, 10) || 85));
				return $('<div class="kmbkpe-progress"></div>').html('<div class="kmbkpe-progress-head"><span style="color:' + escHtml(el.color || '#0f172a') + ';">' + escHtml(el.label || 'Progress') + '</span>' + (el.showPercent !== false ? '<strong>' + pct + '%</strong>' : '') + '</div><div class="kmbkpe-progress-track" style="background:' + escHtml(el.trackColor || '#e2e8f0') + ';"><div class="kmbkpe-progress-fill" style="width:' + pct + '%;background:' + escHtml(el.accentColor || primaryCol) + ';"></div></div>');
			}
			case 'social-links': {
				var sLines = (el.links || 'x | https://x.com\nlinkedin | https://linkedin.com').split('\n').filter(Boolean);
				var $sw = $('<div class="kmbkpe-social-wrap"></div>').css('justifyContent', align === 'center' ? 'center' : (align === 'right' ? 'flex-end' : 'flex-start'));
				if (el.mode === 'share') {
					['Share on X', 'LinkedIn', 'Facebook', 'Copy Link'].forEach(function (lbl) {
						$sw.append('<span class="kmbkpe-social-btn" style="border-color:' + escHtml(el.accentColor || primaryCol) + ';color:' + escHtml(el.accentColor || primaryCol) + ';">' + escHtml(lbl) + '</span>');
					});
				} else {
					sLines.forEach(function (l) {
						var p = l.split('|');
						$sw.append('<span class="kmbkpe-social-btn" style="background:' + escHtml(el.accentColor || primaryCol) + ';color:#fff;">' + escHtml((p[0] || 'Link').trim()) + '</span>');
					});
				}
				return $sw;
			}
			case 'toc':
				return $('<div class="kmbkpe-toc"></div>').css({ background: el.bg || '#f8fafc', color: el.color || '#0f172a', borderRadius: (el.radius || 12) + 'px' }).html('<strong class="kmbkpe-toc-title">' + escHtml(el.title || 'On This Page') + '</strong><ul class="kmbkpe-toc-list"><li>Auto-generated from page ' + escHtml(el.levels || 'h2,h3') + ' headings on live site</li></ul>');
			case 'video':
				return $('<div class="kmbkpe-video-wrap" style="border-radius:' + (el.radius || 14) + 'px;aspect-ratio:' + escHtml(el.ratio || '16/9') + ';background:#0f172a;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;gap:8px;"></div>').html('<div style="width:58px;height:58px;border-radius:999px;background:rgba(79,70,229,0.9);display:flex;align-items:center;justify-content:center;font-size:22px;">▶</div><div style="font-size:12px;opacity:0.85;">' + escHtml(el.videoUrl || 'Paste YouTube, Vimeo, or MP4 URL') + '</div>');
			case 'gallery': {
				var gLines = (el.images || placeholderImg).split('\n').filter(Boolean);
				var gCols = parseInt(el.columns, 10) || 3;
				var $g = $('<div class="kmbkpe-gallery"></div>').css({ gridTemplateColumns: 'repeat(' + gCols + ', minmax(0,1fr))', gap: (el.gap || 14) + 'px' });
				gLines.slice(0, 12).forEach(function (l) {
					var p = l.split('|');
					$g.append('<div class="kmbkpe-gallery-item" style="border-radius:' + (el.radius || 12) + 'px;"><img src="' + escHtml((p[0] || placeholderImg).trim()) + '" alt="" /></div>');
				});
				return $g;
			}
			case 'nav-menu': {
				var lines = (el.customLinks || 'Home | /\nAbout | /about\nContact | /contact').split('\n').filter(Boolean);
				var $nav = $('<div class="kmbkpe-nav-links"></div>');
				lines.forEach(function (l) {
					var p = l.split('|');
					$nav.append($('<span class="kmbkpe-nav-link"></span>').css('color', el.color || '#0f172a').text((p[0] || '').trim()));
				});
				return $nav;
			}
			case 'image':
				return $('<div class="kmbkpe-image-wrap"></div>').css('textAlign', align).append(
					$('<div class="kmbkpe-img-frame ' + (el.mask && el.mask !== 'none' ? 'kmbkpe-mask-' + el.mask : '') + '"></div>').css('borderRadius', (el.radius || 12) + 'px').append(
						$('<img />').attr('src', el.src || placeholderImg).attr('alt', el.alt || '').css({ maxWidth: '100%', display: 'block' })
					)
				);
			case 'image-slider': {
				var first = ((el.slides || '').split('\n')[0] || placeholderImg + ' | Slide 1').split('|');
				return $('<div class="kmbkpe-slider"></div>').css({ borderRadius: (el.radius || 14) + 'px', height: (el.height || 360) + 'px' }).append(
					$('<img />').attr('src', (first[0] || placeholderImg).trim()).css({ width: '100%', height: '100%', objectFit: 'cover' }),
					first[1] ? $('<div class="kmbkpe-slide-caption"></div>').text(first[1].trim()) : ''
				);
			}
			case 'tabs': {
				var tLines = (el.items || 'Overview | Content').split('\n').filter(Boolean);
				var $nav = $('<div class="kmbkpe-tabs-nav"></div>'), $panes = $('<div class="kmbkpe-tabs-panes"></div>');
				tLines.forEach(function (l, i) {
					var p = l.split('|');
					$nav.append('<button type="button" class="kmbkpe-tab-btn' + (i === 0 ? ' is-active' : '') + '">' + escHtml((p[0] || '').trim()) + '</button>');
					$panes.append('<div class="kmbkpe-tab-pane' + (i === 0 ? ' is-active' : '') + '">' + escHtml((p[1] || '').trim()) + '</div>');
				});
				return $('<div class="kmbkpe-tabs"></div>').append($nav, $panes);
			}
			case 'accordion': {
				var aLines = (el.items || 'Question | Answer').split('\n').filter(Boolean);
				var $acc = $('<div class="kmbkpe-accordion"></div>');
				aLines.forEach(function (l, i) {
					var p = l.split('|');
					$acc.append('<div class="kmbkpe-acc-item' + (i === 0 ? ' is-open' : '') + '" style="background:' + escHtml(el.bg || '#fff') + ';color:' + escHtml(el.color || '#0f172a') + ';"><div class="kmbkpe-acc-trigger"><span>' + escHtml((p[0] || '').trim()) + '</span><span>+</span></div><div class="kmbkpe-acc-panel"><div class="kmbkpe-acc-panel-inner">' + escHtml((p[1] || '').trim()) + '</div></div></div>');
				});
				return $acc;
			}
			case 'map':
				return $('<div style="background:#eef2ff;border:1px dashed #a5b4fc;border-radius:12px;padding:36px;text-align:center;color:#4f46e5;font-weight:600;">📍 Interactive Map (' + escHtml(el.lat || 49.03) + ', ' + escHtml(el.lng || -118.44) + ')</div>');
			case 'file-download':
				return $('<div></div>').append($('<span class="kmbkpe-download-btn">⬇ ' + escHtml(el.label || 'Download File') + '</span>'));
			case 'divider':
				return $('<hr />').css({ border: 0, borderTop: (el.thickness || 1) + 'px ' + (el.lineStyle || 'solid') + ' ' + (el.color || '#e2e8f0'), margin: '12px 0' });
			case 'spacer':
				return $('<div style="background:repeating-linear-gradient(45deg,rgba(79,70,229,0.04),rgba(79,70,229,0.04) 8px,transparent 8px,transparent 16px);border-radius:6px;"></div>').css('height', (el.height || 40) + 'px');
			case 'shortcode':
				return $('<div style="padding:14px 16px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:10px;font-family:monospace;font-size:13px;color:#475569;">Shortcode: ' + escHtml(el.shortcode || '[shortcode]') + '</div>');
			case 'custom-code':
				return $('<div></div>').html(el.code || '');
			// Pro blocks studio previews
			case 'component': {
				var cObj = cfgComponents.find(function (c) { return String(c.id) === String(el.componentId); });
				return $('<div style="padding:18px;background:#eef2ff;border:1px dashed #6366f1;border-radius:12px;text-align:center;color:#3730a3;font-weight:600;">Synced Saved Block: ' + escHtml(cObj ? cObj.title : 'Select a Saved Block in Content tab') + '</div>');
			}
			case 'query-loop':
				return $('<div style="padding:20px;background:#f8fafc;border:1px dashed #94a3b8;border-radius:12px;text-align:center;color:#334155;font-weight:600;">Blog Posts Grid (' + escHtml(el.columns || 3) + ' columns · live posts render on your site)</div>');
			case 'woo-grid':
				return $('<div style="padding:20px;background:#f0fdf4;border:1px dashed #86efac;border-radius:12px;text-align:center;color:#166534;font-weight:600;">WooCommerce Store Grid (' + escHtml(el.columns || 3) + ' cols · ' + escHtml(el.filterMode || 'all') + (el.category ? ' · ' + escHtml(el.category) : '') + ')</div>');
			case 'woo-single-product':
				return $('<div style="padding:22px;background:#f0fdf4;border:1px dashed #86efac;border-radius:12px;text-align:center;color:#166534;font-weight:600;">🛒 WooCommerce Single Product Showcase ' + (el.productId ? '(#' + escHtml(el.productId) + ')' : '(Current Product)') + '</div>');
			case 'woo-mini-cart':
				return $('<div style="text-align:' + align + ';"><span class="kmbkpe-mini-cart-btn" style="background:' + escHtml(el.bg || primaryCol) + ';color:' + escHtml(el.color || '#fff') + ';border-radius:' + (el.radius || 999) + 'px;">🛒 ' + escHtml(el.label || 'Cart') + ' <span class="kmbkpe-mini-cart-count">0</span></span></div>');
			case 'post-content':
				return $('<div style="padding:22px;background:#f8fafc;border:1px dashed #94a3b8;border-radius:12px;color:#334155;"><strong>Dynamic Post Content</strong><p style="margin:6px 0 0;font-size:13px;color:#64748b;">Automatically renders the active WordPress post body on Single Post templates.</p></div>');
			case 'post-featured-image':
				return $('<div style="padding:28px;background:#eef2ff;border:1px dashed #818cf8;border-radius:' + (el.radius || 14) + 'px;text-align:center;color:#3730a3;font-weight:600;">🖼 Dynamic Featured Image (' + escHtml(el.height || 420) + 'px)</div>');
			case 'post-meta':
				return $('<div class="kmbkpe-post-meta" style="color:' + escHtml(el.color || '#64748b') + ';"><span>By Author</span><span>•</span><span>Today</span><span>•</span><span>Category</span><span>•</span><span>3 min read</span></div>');
			case 'post-comments':
				return $('<div style="padding:20px;background:#f8fafc;border:1px dashed #94a3b8;border-radius:12px;text-align:center;color:#475569;font-weight:600;">💬 WordPress Comments Thread (renders live on posts)</div>');
			case 'breadcrumbs':
				return $('<div class="kmbkpe-breadcrumbs" style="color:' + escHtml(el.color || '#64748b') + ';">Home ' + escHtml(el.sep || '/') + ' Category ' + escHtml(el.sep || '/') + ' <strong>Current Page</strong></div>');
			case 'countdown':
				return $('<div class="kmbkpe-countdown" style="justify-content:' + (align === 'center' ? 'center' : (align === 'right' ? 'flex-end' : 'flex-start')) + ';">' + ['02|Days', '14|Hours', '36|Mins', '09|Secs'].map(function (c) { var p = c.split('|'); return '<div class="kmbkpe-cd-unit" style="background:' + escHtml(el.bg || '#0f172a') + ';color:' + escHtml(el.color || '#fff') + ';border-radius:' + (el.radius || 14) + 'px;"><strong>' + p[0] + '</strong><span>' + p[1] + '</span></div>'; }).join('') + '</div>');
			case 'form': {
				var fLines = (el.fields || 'Name | text\nEmail | email\nMessage | textarea').split('\n').filter(Boolean);
				var $f = $('<div class="kmbkpe-form"></div>').css('background', el.bg || '#ffffff');
				fLines.forEach(function (fl) {
					var p = fl.split('|');
					$f.append('<div class="kmbkpe-form-row"><label>' + escHtml((p[0] || 'Field').trim()) + '</label>' + ((p[1] || '').trim() === 'textarea' ? '<textarea rows="2" disabled></textarea>' : '<input type="text" disabled />') + '</div>');
				});
				$f.append('<button type="button" class="kmbkpe-form-submit" disabled>' + escHtml(el.submitText || 'Send Message') + '</button>');
				return $f;
			}
			case 'before-after':
				return $('<div style="padding:28px;background:#f8fafc;border:1px dashed #94a3b8;border-radius:12px;text-align:center;color:#334155;font-weight:600;">↔ Before &amp; After Image Slider (' + escHtml(el.height || 340) + 'px)</div>');
			case 'animated-headline': {
				var w0 = ((el.words || 'Effortless').split('\n')[0] || 'Effortless').trim();
				return $('<h2 class="kmbkpe-anim-headline"></h2>').css({ color: el.color || '#0f172a', fontSize: fs + 'px', textAlign: align }).html(escHtml(el.prefix || '') + ' <span style="color:' + escHtml(el.accentColor || primaryCol) + ';">' + escHtml(w0) + '</span> ' + escHtml(el.suffix || ''));
			}
			case 'effect-block':
				return $('<div class="kmbkpe-effect-block"></div>').css({ background: el.bg || '#0f172a', color: el.color || '#f8fafc', borderRadius: (el.radius || 16) + 'px', textAlign: align }).html('<span class="kmbkpe-effect-badge" style="color:' + escHtml(el.accentColor || '#818cf8') + ';border-color:' + escHtml(el.accentColor || '#818cf8') + ';">' + escHtml(el.badge || 'Highlight') + '</span><h3 class="kmbkpe-effect-title">' + escHtml(el.title || 'Feature Card') + '</h3><div class="kmbkpe-effect-body">' + escHtml(el.body || '') + '</div>');
			case 'marquee':
				return $('<div class="kmbkpe-marquee"></div>').css({ background: el.bg || '#0f172a', color: el.color || '#f8fafc', fontSize: (el.fontSize || 17) + 'px', padding: '12px 18px' }).text((el.items || 'Fast\nClean').split('\n').join('   •   '));
			case 'counter':
				return $('<div style="text-align:' + align + ';"><div class="kmbkpe-counter-num" style="color:' + escHtml(el.color || primaryCol) + ';font-size:' + (el.fontSize || 48) + 'px;">' + escHtml((el.prefix || '') + (el.target || 2500) + (el.suffix || '+')) + '</div><div class="kmbkpe-counter-label">' + escHtml(el.label || 'Happy Customers') + '</div></div>');
			case 'svg-draw':
				return $('<div style="text-align:center;"><svg viewBox="0 0 400 40" style="max-width:360px;width:100%;"><path d="M5,20 Q45,2 85,20 T165,20 T245,20 T325,20 T395,20" fill="none" stroke="' + escHtml(el.color || primaryCol) + '" stroke-width="' + (el.thickness || 3) + '" stroke-linecap="round"/></svg></div>');
			case 'clock':
				return $('<div style="text-align:' + align + ';"><span class="kmbkpe-live-clock" style="color:' + escHtml(el.color || '#0f172a') + ';font-size:' + (el.fontSize || 34) + 'px;">' + new Date().toLocaleTimeString() + '</span></div>');
			default:
				return $('<div style="padding:12px;color:#64748b;">' + escHtml(friendlyName(el.type)) + '</div>');
		}
	}

	function attachDragHandlers($el, node, acceptInside) {
		$el.attr('draggable', 'true');
		$el.on('dragstart', function (e) {
			e.stopPropagation();
			state.dragNodeId = node.id;
			e.originalEvent.dataTransfer.setData('text/plain', node.id);
		});
		$el.on('dragover', function (e) {
			e.preventDefault();
			e.stopPropagation();
			$el.addClass('kmbkpe-drag-over');
		});
		$el.on('dragleave', function (e) {
			e.stopPropagation();
			$el.removeClass('kmbkpe-drag-over');
		});
		$el.on('drop', function (e) {
			e.preventDefault();
			e.stopPropagation();
			$el.removeClass('kmbkpe-drag-over');
			var newType = e.originalEvent.dataTransfer.getData('text/kmbkpe-new-type');
			if (newType) {
				insertBlock(newType, node.id);
			} else if (state.dragNodeId) {
				moveNodeToTarget(state.dragNodeId, node.id, acceptInside);
				state.dragNodeId = null;
			}
		});
	}

	function renderNodeDom(el) {
		var isCnt = el.type === 'container';
		var $wrap = $('<div class="kmbkpe-builder-element ' + (isCnt ? 'kmbkpe-builder-container kmbkpe-container-node ' : '') + (state.selectedId === el.id ? 'is-selected ' : '') + (el.customClass || '') + '"></div>').attr('id', el.id);
		applyBoxCss($wrap, el, isCnt ? 20 : 0);
		if (el.shadow && el.shadow !== 'none') $wrap.addClass('kmbkpe-shadow-' + el.shadow);
		if (el.glass) $wrap.addClass('kmbkpe-glass');
		if (el.aurora) $wrap.addClass('kmbkpe-aurora');

		if (isCnt) {
			var lay = el.layout || 'flex-col';
			var cols = getBpProp(el, 'columns', 2);
			var gap = getBpProp(el, 'gap', 16);
			$wrap.css({ background: el.bgGradient || el.bg || 'transparent', borderRadius: (el.radius || 12) + 'px' });
			if (lay === 'grid') $wrap.css({ display: 'grid', gridTemplateColumns: el.gridTemplate || ('repeat(' + cols + ', minmax(0,1fr))'), gap: gap + 'px' });
			else if (lay === 'flex-row') $wrap.css({ display: 'flex', flexDirection: 'row', flexWrap: 'wrap', gap: gap + 'px', justifyContent: el.justifyContent || 'flex-start' });
			else $wrap.css({ display: 'flex', flexDirection: 'column', gap: gap + 'px', justifyContent: el.justifyContent || 'flex-start' });

			if (Array.isArray(el.children) && el.children.length) {
				el.children.forEach(function (ch) { $wrap.append(renderNodeDom(ch)); });
			} else {
				$wrap.append('<div style="padding:18px;text-align:center;font-size:12px;color:#94a3b8;">Empty Box — select and add blocks from the left</div>');
			}
		} else {
			$wrap.append(renderElementMarkup(el));
		}

		$wrap.append(buildMiniTab(el, false));
		$wrap.on('click', function (e) { e.stopPropagation(); selectNode(el.id); });
		$wrap.on('contextmenu', function (e) { openContextMenu(e, el.id); });
		attachDragHandlers($wrap, el, isCnt);
		return $wrap;
	}

	function renderCanvas() {
		var $art = $('#kmbkpe-artboard').empty();
		state.tree.forEach(function (sec) {
			var cols = getBpProp(sec, 'columns', 1);
			var gap = getBpProp(sec, 'gap', 24);
			var lay = sec.layout || 'block';
			var $sec = $('<section class="kmbkpe-section kmbkpe-builder-section ' + (state.selectedId === sec.id ? 'is-selected ' : '') + (sec.customClass || '') + '"></section>').attr('id', sec.id);
			applyBoxCss($sec, sec, defaultPad);
			$sec.css({
				backgroundColor: sec.bg || '#ffffff',
				borderRadius: (sec.radius || 0) + 'px',
				opacity: sec.opacity !== undefined ? sec.opacity : 1
			});
			if (sec.bgGradient) {
				$sec.css('backgroundImage', sec.bgGradient);
			} else if (sec.bgImage) {
				$sec.css({ backgroundImage: 'url("' + sec.bgImage + '")', backgroundSize: 'cover', backgroundPosition: 'center' });
			}
			if (sec.shadow && sec.shadow !== 'none') $sec.addClass('kmbkpe-shadow-' + sec.shadow);
			if (sec.aurora) $sec.addClass('kmbkpe-aurora');

			var $inner = $('<div class="kmbkpe-section-inner"></div>');
			if (sec.widthMode !== 'full') $inner.css({ maxWidth: boxedWidth + 'px', margin: '0 auto' });
			if (lay === 'grid') $inner.css({ display: 'grid', gridTemplateColumns: sec.gridTemplate || ('repeat(' + cols + ', minmax(0,1fr))'), gap: gap + 'px', alignItems: sec.valign || 'stretch' });
			else if (lay === 'flex-row') $inner.css({ display: 'flex', flexDirection: 'row', flexWrap: 'wrap', gap: gap + 'px', alignItems: sec.valign || 'stretch', justifyContent: sec.justifyContent || 'flex-start' });
			else if (lay === 'flex-col') $inner.css({ display: 'flex', flexDirection: 'column', gap: gap + 'px', justifyContent: sec.justifyContent || 'flex-start' });

			if (Array.isArray(sec.children) && sec.children.length) {
				sec.children.forEach(function (el) { $inner.append(renderNodeDom(el)); });
			} else {
				$inner.append('<div style="padding:28px;text-align:center;color:#94a3b8;font-size:13px;">Empty Section — click + Add Blocks on the left to drop content in</div>');
			}

			$sec.append($inner, buildMiniTab(sec, true));
			$sec.on('click', function (e) { e.stopPropagation(); selectNode(sec.id); });
			$sec.on('contextmenu', function (e) { openContextMenu(e, sec.id); });
			attachDragHandlers($sec, sec, true);
			$art.append($sec);
		});

		renderLayersTree();
		syncLiveCustomCss();
	}

	function renderLayersTree() {
		var q = ($('#kmbkpe-nav-search').val() || '').toLowerCase();
		var $tree = $('#kmbkpe-tree-view').empty();
		function walk(list, depth) {
			(list || []).forEach(function (n) {
				var label = friendlyName(n.type) + (n.text ? ' — ' + String(n.text).replace(/<[^>]+>/g, '').slice(0, 22) : '');
				if (!q || label.toLowerCase().indexOf(q) !== -1) {
					var $row = $('<div class="kmbkpe-tree-node' + (state.selectedId === n.id ? ' active' : '') + '"></div>')
						.css('paddingLeft', (10 + depth * 16) + 'px')
						.text(label)
						.on('click', function () { selectNode(n.id); });
					$tree.append($row);
				}
				if (Array.isArray(n.children)) walk(n.children, depth + 1);
			});
		}
		walk(state.tree, 0);
	}

	function selectNode(id) {
		state.selectedId = id;
		setSidebarMode('edit');
		renderCanvas();
		refreshInspector();
	}

	// =================================================================
	// PLAIN-ENGLISH INSPECTOR
	// =================================================================
	function refreshInspector() {
		var node = getSelectedNode();
		var $body = $('#kmbkpe-inspector-fields').empty();
		$('#kmbkpe-bp-badge').text('Editing ' + DEVICE_LABELS[state.device]);

		if (!node) {
			$('#kmbkpe-inspect-title').text('Nothing Selected');
			$('#kmbkpe-inspect-actions').hide();
			$body.html('<div class="kmbkpe-empty-state"><h4>Click anything on the page</h4><p>Select any section, heading, button, or photo on the right to customize it. Double-click text to type directly on the page.</p><button type="button" class="kmbkpe-btn-secondary" id="kmbkpe-empty-add-btn">+ Browse Blocks to Add</button></div>');
			$('#kmbkpe-empty-add-btn').on('click', function () { setSidebarMode('insert'); });
			return;
		}

		$('#kmbkpe-inspect-title').text(friendlyName(node.type));
		$('#kmbkpe-inspect-actions').show();

		var isSec = node.type === 'section';
		var isCnt = node.type === 'container';

		if (state.inspectorTab === 'content') renderContentTab($body, node, isSec, isCnt);
		else if (state.inspectorTab === 'design') renderDesignTab($body, node, isSec, isCnt);
		else if (state.inspectorTab === 'animate') renderAnimateTab($body, node, isSec);
		else renderMoreTab($body, node);
	}

	function addField($body, label, $ctrl, help) {
		var $g = $('<div class="kmbkpe-form-group"><label>' + escHtml(label) + '</label></div>').append($ctrl);
		if (help) $g.append('<p class="kmbkpe-help-note">' + escHtml(help) + '</p>');
		$body.append($g);
	}

	function renderContentTab($body, node, isSec, isCnt) {
		if (isSec || isCnt) {
			if (isSec) {
				var $w = $('<select><option value="boxed">Centered Page Width (' + boxedWidth + 'px)</option><option value="full">Edge-to-Edge Full Width</option></select>').val(node.widthMode || 'boxed');
				$w.on('change', function () { node.widthMode = $(this).val(); pushHistory(); renderCanvas(); });
				addField($body, 'Section Width', $w);
			}
			var $l = $('<select><option value="block">Stacked Top-to-Bottom</option><option value="grid">Multi-Column Grid</option><option value="flex-row">Side-by-Side Row</option><option value="flex-col">Vertical Stack</option></select>').val(node.layout || 'block');
			$l.on('change', function () { node.layout = $(this).val(); pushHistory(); renderCanvas(); refreshInspector(); });
			addField($body, 'How Items Are Arranged', $l);

			if (node.layout === 'grid') {
				var $co = $('<input type="number" min="1" max="6" />').val(getBpProp(node, 'columns', 2));
				$co.on('input', function () { setBpProp(node, 'columns', parseInt($(this).val(), 10) || 1); renderCanvas(); });
				addField($body, 'Columns on ' + DEVICE_LABELS[state.device], $co);

				var $gt = $('<input type="text" placeholder="e.g. 2fr 1fr or 280px 1fr" />').val(node.gridTemplate || '');
				$gt.on('input', function () { node.gridTemplate = $(this).val(); renderCanvas(); });
				addField($body, 'Custom Column Proportions (Optional)', $gt, 'Leave blank for equal columns.');
			}
			var $va = $('<select><option value="stretch">Stretch Equal Height</option><option value="flex-start">Align Top</option><option value="center">Align Vertically Center</option><option value="flex-end">Align Bottom</option></select>').val(node.valign || 'stretch');
			$va.on('change', function () { node.valign = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Vertical Alignment', $va);

			if (node.layout === 'flex-row' || node.layout === 'flex-col') {
				var $jc = $('<select><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="space-between">Space Between</option><option value="space-around">Space Around</option></select>').val(node.justifyContent || 'flex-start');
				$jc.on('change', function () { node.justifyContent = $(this).val(); pushHistory(); renderCanvas(); });
				addField($body, 'Justify Items', $jc);
			}
			var $gp = $('<input type="number" min="0" max="120" />').val(getBpProp(node, 'gap', 20));
			$gp.on('input', function () { setBpProp(node, 'gap', parseInt($(this).val(), 10) || 0); renderCanvas(); });
			addField($body, 'Space Between Items (px)', $gp);
		}

		if (node.type === 'heading' || node.type === 'text') {
			if (node.type === 'heading') {
				var $tag = $('<select><option value="h1">Main Page Title (H1)</option><option value="h2">Section Heading (H2)</option><option value="h3">Subheading (H3)</option><option value="h4">Small Heading (H4)</option></select>').val(node.tag || 'h2');
				$tag.on('change', function () { node.tag = $(this).val(); pushHistory(); renderCanvas(); });
				addField($body, 'Heading Level', $tag);
			}
			var $tx = $('<textarea rows="4"></textarea>').val(node.text || '');
			$tx.on('input', function () { node.text = $(this).val(); renderCanvas(); });
			addField($body, 'Text Content', $tx, 'Tip: You can also click directly on the text on the page to type.');
		}

		if (node.type === 'button') {
			var $bt = $('<input type="text" />').val(node.text || '');
			$bt.on('input', function () { node.text = $(this).val(); renderCanvas(); });
			addField($body, 'Button Label', $bt);

			var $bu = $('<input type="text" placeholder="https://..." />').val(node.url || '#');
			$bu.on('input', function () { node.url = $(this).val(); });
			addField($body, 'Link Destination (URL)', $bu);

			var $ar = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Show subtle animated arrow (→)</label>');
			$ar.find('input').prop('checked', !!node.iconNudge).on('change', function () { node.iconNudge = $(this).is(':checked'); pushHistory(); renderCanvas(); });
			$body.append($ar);

			var $nt = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Open link in new tab</label>');
			$nt.find('input').prop('checked', !!node.newTab).on('change', function () { node.newTab = $(this).is(':checked'); pushHistory(); });
			$body.append($nt);
		}

		if (node.type === 'icon-box') {
			var $ic = $('<select></select>');
			ICON_CHOICES.forEach(function (k) { $ic.append('<option value="' + k + '">' + k + '</option>'); });
			$ic.val(node.icon || 'sparkles').on('change', function () { node.icon = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Icon', $ic);

			var $il = $('<select><option value="top">Icon Above Text</option><option value="left">Icon Left of Text</option></select>').val(node.layout || 'top');
			$il.on('change', function () { node.layout = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Icon Position', $il);

			var $it = $('<input type="text" />').val(node.title || '');
			$it.on('input', function () { node.title = $(this).val(); renderCanvas(); });
			addField($body, 'Title', $it);

			var $ib = $('<textarea rows="3"></textarea>').val(node.text || '');
			$ib.on('input', function () { node.text = $(this).val(); renderCanvas(); });
			addField($body, 'Description', $ib);

			var $iac = $('<input type="color" />').val(node.accentColor || primaryCol);
			$iac.on('input', function () { node.accentColor = $(this).val(); renderCanvas(); });
			addField($body, 'Icon Accent Color', $iac);
		}

		if (node.type === 'icon-list') {
			var $ili = $('<textarea rows="5"></textarea>').val(node.items || '');
			$ili.on('input', function () { node.items = $(this).val(); renderCanvas(); });
			addField($body, 'Checklist Items (icon | Label — one per line)', $ili, 'Icons: check, star, bolt, shield, heart, rocket, globe, mail, phone, clock, lock, award');
			var $ilc = $('<input type="color" />').val(node.accentColor || primaryCol);
			$ilc.on('input', function () { node.accentColor = $(this).val(); renderCanvas(); });
			addField($body, 'Icon Color', $ilc);
		}

		if (node.type === 'pricing-table') {
			var $pp = $('<input type="text" />').val(node.plan || '');
			$pp.on('input', function () { node.plan = $(this).val(); renderCanvas(); });
			addField($body, 'Plan Name', $pp);

			var $pb = $('<input type="text" placeholder="Most Popular" />').val(node.badge || '');
			$pb.on('input', function () { node.badge = $(this).val(); renderCanvas(); });
			addField($body, 'Top Ribbon Badge (Optional)', $pb);

			var $pm = $('<input type="text" placeholder="$49" />').val(node.price || '');
			$pm.on('input', function () { node.price = $(this).val(); renderCanvas(); });
			addField($body, 'Monthly Price', $pm);

			var $py = $('<input type="text" placeholder="$39" />').val(node.yearlyPrice || '');
			$py.on('input', function () { node.yearlyPrice = $(this).val(); });
			addField($body, 'Yearly Price (Optional Toggle)', $py);

			var $pper = $('<input type="text" placeholder="/mo" />').val(node.period || '/mo');
			$pper.on('input', function () { node.period = $(this).val(); renderCanvas(); });
			addField($body, 'Billing Period Label', $pper);

			var $pf = $('<textarea rows="4"></textarea>').val(node.features || '');
			$pf.on('input', function () { node.features = $(this).val(); renderCanvas(); });
			addField($body, 'Included Features (one per line)', $pf);

			var $pcta = $('<input type="text" />').val(node.ctaText || 'Get Started');
			$pcta.on('input', function () { node.ctaText = $(this).val(); renderCanvas(); });
			addField($body, 'Button Label', $pcta);

			var $purl = $('<input type="text" placeholder="https://..." />').val(node.ctaUrl || '#');
			$purl.on('input', function () { node.ctaUrl = $(this).val(); });
			addField($body, 'Button Link URL', $purl);

			var $pac = $('<input type="color" />').val(node.accentColor || primaryCol);
			$pac.on('input', function () { node.accentColor = $(this).val(); renderCanvas(); });
			addField($body, 'Plan Accent Color', $pac);

			var $pft = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Highlight as Featured Plan</label>');
			$pft.find('input').prop('checked', !!node.featured).on('change', function () { node.featured = $(this).is(':checked'); pushHistory(); renderCanvas(); });
			$body.append($pft);

			var $ptg = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Show Monthly / Yearly price switch</label>');
			$ptg.find('input').prop('checked', !!node.showToggle).on('change', function () { node.showToggle = $(this).is(':checked'); pushHistory(); });
			$body.append($ptg);
		}

		if (node.type === 'testimonial') {
			var $tq = $('<textarea rows="4"></textarea>').val(node.quote || '');
			$tq.on('input', function () { node.quote = $(this).val(); renderCanvas(); });
			addField($body, 'Customer Quote', $tq);

			var $ta = $('<input type="text" />').val(node.author || '');
			$ta.on('input', function () { node.author = $(this).val(); renderCanvas(); });
			addField($body, 'Author Name', $ta);

			var $tr = $('<input type="text" />').val(node.role || '');
			$tr.on('input', function () { node.role = $(this).val(); renderCanvas(); });
			addField($body, 'Role / Company', $tr);

			$body.append(makeMediaInput('Author Avatar (Optional)', node.avatar, function (u) { node.avatar = u; pushHistory(); renderCanvas(); }));

			var $trt = $('<input type="number" min="1" max="5" />').val(node.rating || 5);
			$trt.on('input', function () { node.rating = parseInt($(this).val(), 10) || 5; renderCanvas(); });
			addField($body, 'Star Rating (1–5)', $trt);
		}

		if (node.type === 'progress-bar') {
			var $pl = $('<input type="text" />').val(node.label || '');
			$pl.on('input', function () { node.label = $(this).val(); renderCanvas(); });
			addField($body, 'Bar Label', $pl);

			var $ppct = $('<input type="number" min="0" max="100" />').val(node.percent || 85);
			$ppct.on('input', function () { node.percent = parseInt($(this).val(), 10) || 0; renderCanvas(); });
			addField($body, 'Percentage (0–100)', $ppct);

			var $pbc = $('<input type="color" />').val(node.accentColor || primaryCol);
			$pbc.on('input', function () { node.accentColor = $(this).val(); renderCanvas(); });
			addField($body, 'Fill Color', $pbc);
		}

		if (node.type === 'social-links') {
			var $sm = $('<select><option value="profile">Profile Links</option><option value="share">Page Share Buttons</option></select>').val(node.mode || 'profile');
			$sm.on('change', function () { node.mode = $(this).val(); pushHistory(); renderCanvas(); refreshInspector(); });
			addField($body, 'Button Mode', $sm);

			if (node.mode !== 'share') {
				var $slk = $('<textarea rows="4"></textarea>').val(node.links || '');
				$slk.on('input', function () { node.links = $(this).val(); renderCanvas(); });
				addField($body, 'Social Profiles (network | URL — one per line)', $slk, 'Networks: x, facebook, instagram, linkedin, youtube, globe, mail');
			}
			var $sac = $('<input type="color" />').val(node.accentColor || primaryCol);
			$sac.on('input', function () { node.accentColor = $(this).val(); renderCanvas(); });
			addField($body, 'Button Accent Color', $sac);
		}

		if (node.type === 'toc') {
			var $tct = $('<input type="text" />').val(node.title || 'On This Page');
			$tct.on('input', function () { node.title = $(this).val(); renderCanvas(); });
			addField($body, 'Heading Label', $tct);
			var $tcl = $('<select><option value="h2">H2 Only</option><option value="h2,h3">H2 &amp; H3</option><option value="h2,h3,h4">H2, H3 &amp; H4</option></select>').val(node.levels || 'h2,h3');
			$tcl.on('change', function () { node.levels = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Headings to Include', $tcl);
		}

		if (node.type === 'video') {
			var $vu = $('<input type="text" placeholder="https://www.youtube.com/watch?v=... or .mp4" />').val(node.videoUrl || '');
			$vu.on('input', function () { node.videoUrl = $(this).val(); renderCanvas(); });
			addField($body, 'Video URL (YouTube, Vimeo, or MP4)', $vu, 'YouTube & Vimeo use lightweight click-to-play facades for instant page loads.');
			$body.append(makeMediaInput('Custom Poster Thumbnail (Optional)', node.poster, function (u) { node.poster = u; pushHistory(); }));
			var $vr = $('<select><option value="16/9">16:9 Widescreen</option><option value="4/3">4:3 Classic</option><option value="1/1">1:1 Square</option><option value="9/16">9:16 Vertical</option></select>').val(node.ratio || '16/9');
			$vr.on('change', function () { node.ratio = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Aspect Ratio', $vr);
		}

		if (node.type === 'gallery') {
			var $gi = $('<textarea rows="5"></textarea>').val(node.images || '');
			$gi.on('input', function () { node.images = $(this).val(); renderCanvas(); });
			addField($body, 'Gallery Images (Image URL | Caption — one per line)', $gi);

			var $gadd = $('<button type="button" class="kmbkpe-mini-pill" style="margin-bottom:12px;">+ Pick Image from Media Library</button>').on('click', function () {
				openMediaPicker(function (item) {
					node.images = (node.images ? node.images.trim() + '\n' : '') + item.url + ' | ' + (item.title || '');
					pushHistory(); renderCanvas(); refreshInspector();
				});
			});
			$body.append($gadd);

			var $gc = $('<input type="number" min="2" max="5" />').val(node.columns || 3);
			$gc.on('input', function () { node.columns = parseInt($(this).val(), 10) || 3; renderCanvas(); });
			addField($body, 'Gallery Columns', $gc);

			var $glb = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Enable prev/next Lightbox gallery</label>');
			$glb.find('input').prop('checked', node.lightbox !== false).on('change', function () { node.lightbox = $(this).is(':checked'); pushHistory(); });
			$body.append($glb);
		}

		if (node.type === 'image') {
			$body.append(makeMediaInput('Image', node.src, function (u) { node.src = u; pushHistory(); renderCanvas(); }));
			var $alt = $('<input type="text" placeholder="Describe this image for accessibility & SEO" />').val(node.alt || '');
			$alt.on('input', function () { node.alt = $(this).val(); });
			addField($body, 'Image Description (Alt Text)', $alt);

			var $mask = $('<select><option value="none">Standard Rectangle</option><option value="circle">Circle</option><option value="arch">Arch Frame</option><option value="blob">Organic Blob</option><option value="angled">Angled Cut</option></select>').val(node.mask || 'none');
			$mask.on('change', function () { node.mask = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Image Shape', $mask);

			var $lb = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Open full-size lightbox when clicked</label>');
			$lb.find('input').prop('checked', !!node.lightbox).on('change', function () { node.lightbox = $(this).is(':checked'); pushHistory(); });
			$body.append($lb);
		}

		if (node.type === 'image-slider') {
			var $sl = $('<textarea rows="4"></textarea>').val(node.slides || '');
			$sl.on('input', function () { node.slides = $(this).val(); renderCanvas(); });
			addField($body, 'Slides (Image URL | Caption — one per line)', $sl);
			var $sh = $('<input type="number" min="180" max="800" />').val(node.height || 360);
			$sh.on('input', function () { node.height = parseInt($(this).val(), 10) || 360; renderCanvas(); });
			addField($body, 'Slider Height (px)', $sh);
			var $sa = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Auto-advance slides</label>');
			$sa.find('input').prop('checked', !!node.autoplay).on('change', function () { node.autoplay = $(this).is(':checked'); pushHistory(); });
			$body.append($sa);
		}

		if (node.type === 'tabs' || node.type === 'accordion') {
			var $it = $('<textarea rows="5"></textarea>').val(node.items || '');
			$it.on('input', function () { node.items = $(this).val(); renderCanvas(); });
			addField($body, node.type === 'tabs' ? 'Tabs (Title | Content — one per line)' : 'Questions & Answers (Question | Answer — one per line)', $it);
		}

		if (node.type === 'nav-menu') {
			if (cfgMenus.length) {
				var $ms = $('<select><option value="">Use custom links below</option></select>');
				cfgMenus.forEach(function (m) { $ms.append('<option value="' + escHtml(m.slug) + '">' + escHtml(m.name) + '</option>'); });
				$ms.val(node.menuSlug || '').on('change', function () { node.menuSlug = $(this).val(); pushHistory(); });
				addField($body, 'WordPress Menu', $ms);
			}
			var $ml = $('<textarea rows="4"></textarea>').val(node.customLinks || '');
			$ml.on('input', function () { node.customLinks = $(this).val(); renderCanvas(); });
			addField($body, 'Menu Links (Label | URL — one per line)', $ml);
		}

		if (node.type === 'map') {
			var $la = $('<input type="text" />').val(node.lat || 49.0333);
			$la.on('input', function () { node.lat = $(this).val(); renderCanvas(); });
			addField($body, 'Latitude', $la);
			var $ln = $('<input type="text" />').val(node.lng || -118.4400);
			$ln.on('input', function () { node.lng = $(this).val(); renderCanvas(); });
			addField($body, 'Longitude', $ln);
			var $mh = $('<input type="number" min="180" max="700" />').val(node.height || 320);
			$mh.on('input', function () { node.height = parseInt($(this).val(), 10) || 320; });
			addField($body, 'Map Height (px)', $mh);
		}

		if (node.type === 'file-download') {
			var $dl = $('<input type="text" />').val(node.label || '');
			$dl.on('input', function () { node.label = $(this).val(); renderCanvas(); });
			addField($body, 'Download Button Label', $dl);
			var $du = $('<input type="text" placeholder="https://.../brochure.pdf" />').val(node.fileUrl || '#');
			$du.on('input', function () { node.fileUrl = $(this).val(); });
			addField($body, 'File URL', $du);
		}

		if (node.type === 'spacer') {
			var $sp = $('<input type="number" min="8" max="300" />').val(node.height || 40);
			$sp.on('input', function () { node.height = parseInt($(this).val(), 10) || 40; renderCanvas(); });
			addField($body, 'Blank Space Height (px)', $sp);
		}

		if (node.type === 'divider') {
			var $dt = $('<input type="number" min="1" max="12" />').val(node.thickness || 1);
			$dt.on('input', function () { node.thickness = parseInt($(this).val(), 10) || 1; renderCanvas(); });
			addField($body, 'Line Thickness (px)', $dt);
		}

		if (node.type === 'shortcode') {
			var $sc = $('<input type="text" placeholder="[my_shortcode]" />').val(node.shortcode || '');
			$sc.on('input', function () { node.shortcode = $(this).val(); renderCanvas(); });
			addField($body, 'WordPress Shortcode', $sc);
		}

		if (node.type === 'custom-code') {
			var $cc = $('<textarea class="kmbkpe-code-area" rows="6"></textarea>').val(node.code || '');
			$cc.on('input', function () { node.code = $(this).val(); renderCanvas(); });
			addField($body, 'HTML or Embed Code', $cc);
		}

		// Pro block Content fields
		if (node.type === 'component') {
			var $cs = $('<select><option value="0">-- Choose a Saved Block --</option></select>');
			cfgComponents.forEach(function (c) { $cs.append('<option value="' + c.id + '">' + escHtml(c.title) + '</option>'); });
			$cs.val(node.componentId || 0).on('change', function () { node.componentId = parseInt($(this).val(), 10) || 0; pushHistory(); renderCanvas(); });
			addField($body, 'Saved Synced Block', $cs, 'Editing a saved block updates every page where it is used.');
		}
		if (node.type === 'query-loop' || node.type === 'woo-grid') {
			var $qc = $('<input type="number" min="1" max="4" />').val(node.columns || 3);
			$qc.on('input', function () { node.columns = parseInt($(this).val(), 10) || 3; renderCanvas(); });
			addField($body, 'Grid Columns', $qc);
			var $ql = $('<input type="number" min="1" max="24" />').val(node.limit || 3);
			$ql.on('input', function () { node.limit = parseInt($(this).val(), 10) || 3; });
			addField($body, 'Items to Show', $ql);
			if (node.type === 'query-loop') {
				var $qpt = $('<input type="text" placeholder="post" />').val(node.postType || 'post');
				$qpt.on('input', function () { node.postType = $(this).val(); });
				addField($body, 'Post Type Slug (post, page, or any CPT)', $qpt);

				var $qf = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Show live search &amp; taxonomy filter bar</label>');
				$qf.find('input').prop('checked', !!node.showFilters).on('change', function () { node.showFilters = $(this).is(':checked'); pushHistory(); });
				$body.append($qf);

				[['hideThumb', 'Hide Featured Image'], ['hideDate', 'Hide Date'], ['hideExcerpt', 'Hide Excerpt'], ['hideReadMore', 'Hide Read More Link']].forEach(function (pair) {
					var $c = $('<label class="kmbkpe-check-row"><input type="checkbox" /> ' + pair[1] + '</label>');
					$c.find('input').prop('checked', !!node[pair[0]]).on('change', function () { node[pair[0]] = $(this).is(':checked'); pushHistory(); });
					$body.append($c);
				});
			} else {
				var $wc = $('<input type="text" placeholder="e.g. apparel, hoodies (optional)" />').val(node.category || '');
				$wc.on('input', function () { node.category = $(this).val(); renderCanvas(); });
				addField($body, 'Product Category Slug (Optional)', $wc);

				var $wfm = $('<select><option value="all">All Products</option><option value="featured">Featured Products</option><option value="on_sale">On Sale</option><option value="best_selling">Best Selling</option></select>').val(node.filterMode || 'all');
				$wfm.on('change', function () { node.filterMode = $(this).val(); pushHistory(); renderCanvas(); });
				addField($body, 'Product Filter', $wfm);

				var $wob = $('<select><option value="date">Newest First</option><option value="price">Price: Low to High</option><option value="price_desc">Price: High to Low</option><option value="title">Alphabetical</option></select>').val(node.orderby || 'date');
				$wob.on('change', function () { node.orderby = $(this).val(); pushHistory(); });
				addField($body, 'Sort Order', $wob);
			}
		}
		if (node.type === 'woo-single-product') {
			var $pid = $('<input type="number" min="0" placeholder="0 = Current Product" />').val(node.productId || 0);
			$pid.on('input', function () { node.productId = parseInt($(this).val(), 10) || 0; renderCanvas(); });
			addField($body, 'Product ID (0 = Auto-detect Current Product)', $pid);
		}
		if (node.type === 'woo-mini-cart') {
			var $mcl = $('<input type="text" />').val(node.label || 'Cart');
			$mcl.on('input', function () { node.label = $(this).val(); renderCanvas(); });
			addField($body, 'Button Label', $mcl);
		}
		if (node.type === 'post-featured-image') {
			var $fih = $('<input type="number" min="160" max="800" />').val(node.height || 420);
			$fih.on('input', function () { node.height = parseInt($(this).val(), 10) || 420; renderCanvas(); });
			addField($body, 'Image Height (px)', $fih);
		}
		if (node.type === 'post-meta') {
			[['showAuthor', 'Show Author'], ['showDate', 'Show Publish Date'], ['showCats', 'Show Categories'], ['showReadTime', 'Show Reading Time']].forEach(function (pair) {
				var $c = $('<label class="kmbkpe-check-row"><input type="checkbox" /> ' + pair[1] + '</label>');
				$c.find('input').prop('checked', node[pair[0]] !== false).on('change', function () { node[pair[0]] = $(this).is(':checked'); pushHistory(); });
				$body.append($c);
			});
		}
		if (node.type === 'breadcrumbs') {
			var $bsep = $('<input type="text" maxlength="4" />').val(node.sep || '/');
			$bsep.on('input', function () { node.sep = $(this).val(); renderCanvas(); });
			addField($body, 'Separator Character', $bsep);
		}
		if (node.type === 'countdown') {
			var $cdm = $('<select><option value="evergreen">Evergreen (Per Visitor)</option><option value="fixed">Fixed Date &amp; Time</option></select>').val(node.mode || 'evergreen');
			$cdm.on('change', function () { node.mode = $(this).val(); pushHistory(); refreshInspector(); });
			addField($body, 'Countdown Mode', $cdm);
			if (node.mode === 'fixed') {
				var $cdt = $('<input type="text" placeholder="2027-01-01T00:00:00Z" />').val(node.targetDate || '');
				$cdt.on('input', function () { node.targetDate = $(this).val(); });
				addField($body, 'Target ISO Date/Time', $cdt);
			} else {
				var $cdh = $('<input type="number" min="1" max="720" />').val(node.evergreenHours || 48);
				$cdh.on('input', function () { node.evergreenHours = parseInt($(this).val(), 10) || 48; });
				addField($body, 'Evergreen Duration (Hours)', $cdh);
			}
			var $cde = $('<input type="text" />').val(node.expiredText || 'This offer has ended.');
			$cde.on('input', function () { node.expiredText = $(this).val(); });
			addField($body, 'Expired Message', $cde);
		}
		if (node.type === 'form') {
			var $ff = $('<textarea rows="5"></textarea>').val(node.fields || '');
			$ff.on('input', function () { node.fields = $(this).val(); renderCanvas(); });
			addField($body, 'Form Fields (Label | type | required or Options)', $ff, 'Types: text, email, tel, textarea, select, radio, checkbox, consent, hidden, file. For select/radio put comma-separated options in column 3.');
			var $fb = $('<input type="text" />').val(node.submitText || 'Send Message');
			$fb.on('input', function () { node.submitText = $(this).val(); renderCanvas(); });
			addField($body, 'Submit Button Label', $fb);
			var $fre = $('<input type="text" placeholder="Defaults to WordPress Admin Email" />').val(node.recipientEmail || '');
			$fre.on('input', function () { node.recipientEmail = $(this).val(); });
			addField($body, 'Recipient Email (Optional)', $fre);
			var $fsu = $('<input type="text" placeholder="New Form Submission" />').val(node.emailSubject || '');
			$fsu.on('input', function () { node.emailSubject = $(this).val(); });
			addField($body, 'Email Subject Line', $fsu);
			var $frd = $('<input type="text" placeholder="https://yoursite.com/thank-you" />').val(node.redirectUrl || '');
			$frd.on('input', function () { node.redirectUrl = $(this).val(); });
			addField($body, 'Redirect URL After Submit (Optional)', $frd);
			var $fw = $('<input type="text" placeholder="Optional webhook URL (Zapier / Make)" />').val(node.webhookUrl || '');
			$fw.on('input', function () { node.webhookUrl = $(this).val(); });
			addField($body, 'Send Copy to Webhook (Optional)', $fw);
			var $far = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Send confirmation autoresponder email to visitor</label>');
			$far.find('input').prop('checked', !!node.sendAutoresponder).on('change', function () { node.sendAutoresponder = $(this).is(':checked'); pushHistory(); });
			$body.append($far);
			var $fts = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Protect with Cloudflare Turnstile (configure keys in Site Tools)</label>');
			$fts.find('input').prop('checked', !!node.useTurnstile).on('change', function () { node.useTurnstile = $(this).is(':checked'); pushHistory(); });
			$body.append($fts);
		}
		if (node.type === 'before-after') {
			$body.append(makeMediaInput('Before Image', node.beforeSrc, function (u) { node.beforeSrc = u; pushHistory(); }));
			$body.append(makeMediaInput('After Image', node.afterSrc, function (u) { node.afterSrc = u; pushHistory(); }));
		}
		if (node.type === 'animated-headline') {
			var $ap = $('<input type="text" />').val(node.prefix || '');
			$ap.on('input', function () { node.prefix = $(this).val(); renderCanvas(); });
			addField($body, 'Text Before Animated Word', $ap);
			var $aw = $('<textarea rows="3"></textarea>').val(node.words || '');
			$aw.on('input', function () { node.words = $(this).val(); renderCanvas(); });
			addField($body, 'Rotating Words (one per line)', $aw);
			var $as = $('<input type="text" />').val(node.suffix || '');
			$as.on('input', function () { node.suffix = $(this).val(); renderCanvas(); });
			addField($body, 'Text After Animated Word', $as);
		}
		if (node.type === 'effect-block') {
			var $eb = $('<input type="text" />').val(node.badge || '');
			$eb.on('input', function () { node.badge = $(this).val(); renderCanvas(); });
			addField($body, 'Small Top Badge', $eb);
			var $et = $('<input type="text" />').val(node.title || '');
			$et.on('input', function () { node.title = $(this).val(); renderCanvas(); });
			addField($body, 'Card Heading', $et);
			var $ed = $('<textarea rows="3"></textarea>').val(node.body || '');
			$ed.on('input', function () { node.body = $(this).val(); renderCanvas(); });
			addField($body, 'Card Description', $ed);
		}
		if (node.type === 'marquee') {
			var $mq = $('<textarea rows="4"></textarea>').val(node.items || '');
			$mq.on('input', function () { node.items = $(this).val(); renderCanvas(); });
			addField($body, 'Scrolling Phrases (one per line)', $mq);
		}
		if (node.type === 'counter') {
			var $ct = $('<input type="number" />').val(node.target || 2500);
			$ct.on('input', function () { node.target = $(this).val(); renderCanvas(); });
			addField($body, 'Target Number', $ct);
			var $cl = $('<input type="text" />').val(node.label || '');
			$cl.on('input', function () { node.label = $(this).val(); renderCanvas(); });
			addField($body, 'Caption Below Number', $cl);
		}
	}

	function renderDesignTab($body, node, isSec, isCnt) {
		ensureNodeMaps(node);

		// State pills
		$body.append('<div class="kmbkpe-group-heading">Interaction State</div>');
		var $pills = $('<div class="kmbkpe-state-pills"></div>');
		[['normal', 'Normal'], ['hover', 'On Hover'], ['focus', 'When Focused']].forEach(function (st) {
			var $p = $('<button type="button" class="kmbkpe-pill-btn' + (state.styleState === st[0] ? ' active' : '') + '">' + st[1] + '</button>');
			$p.on('click', function () { state.styleState = st[0]; refreshInspector(); });
			$pills.append($p);
		});
		$body.append($pills);

		if (state.styleState !== 'normal') {
			var stObj = node.states[state.styleState];
			var $sbg = $('<input type="color" />').val(stObj.bg || primaryCol);
			$sbg.on('input', function () { stObj.bg = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'State Background Color', $sbg);

			var $sco = $('<input type="color" />').val(stObj.color || '#ffffff');
			$sco.on('input', function () { stObj.color = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'State Text Color', $sco);

			var $sbc = $('<input type="color" />').val(stObj.borderColor || primaryCol);
			$sbc.on('input', function () { stObj.borderColor = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'State Border Color', $sbc);

			var $ssc = $('<input type="number" step="0.01" min="0.85" max="1.25" />').val(stObj.scale || 1);
			$ssc.on('input', function () { stObj.scale = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'Zoom Scale (e.g. 1.03)', $ssc);

			var $sty = $('<input type="number" min="-30" max="30" />').val(stObj.translateY || 0);
			$sty.on('input', function () { stObj.translateY = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'Vertical Shift / Lift (px, e.g. -4)', $sty);

			var $sop = $('<input type="number" step="0.05" min="0.1" max="1" />').val(stObj.opacity !== undefined ? stObj.opacity : '');
			$sop.on('input', function () { stObj.opacity = $(this).val(); syncLiveCustomCss(); });
			addField($body, 'Opacity (0.1 – 1.0)', $sop);

			var $ssh = $('<select><option value="none">Unchanged</option><option value="soft">Soft Shadow</option><option value="elevated">Elevated Card</option><option value="glow">Brand Glow</option></select>').val(stObj.shadow || 'none');
			$ssh.on('change', function () { stObj.shadow = $(this).val(); pushHistory(); syncLiveCustomCss(); });
			addField($body, 'State Shadow', $ssh);
			return;
		}

		$body.append('<div class="kmbkpe-group-heading">Spacing (' + DEVICE_LABELS[state.device] + ')</div>');

		function makeTrblRow(label, prefix, fallback) {
			var $grid = $('<div class="kmbkpe-trbl-grid"></div>');
			[['Top', 'Top'], ['Right', 'Right'], ['Bottom', 'Bot'], ['Left', 'Left']].forEach(function (pair) {
				var prop = prefix + pair[0];
				var curVal = getBpProp(node, prop, '');
				var $cell = $('<div class="kmbkpe-trbl-cell"><span>' + pair[1] + '</span><input type="text" placeholder="' + fallback + '" /></div>');
				$cell.find('input').val(curVal).on('input', function () {
					setBpProp(node, prop, $(this).val());
					renderCanvas();
				});
				$grid.append($cell);
			});
			addField($body, label, $grid, 'Accepts px, rem, %, or auto (blank uses uniform fallback).');
		}

		makeTrblRow('Padding (Top / Right / Bottom / Left)', 'padding', isSec ? defaultPad : (isCnt ? 20 : 0));
		makeTrblRow('Margin (Top / Right / Bottom / Left)', 'margin', 0);

		if (isSec || isCnt) {
			var $mh = $('<input type="text" placeholder="e.g. 520px or 80vh" />').val(node.minHeight || '');
			$mh.on('input', function () { node.minHeight = $(this).val(); renderCanvas(); });
			addField($body, 'Minimum Height (Optional)', $mh);
		}

		if (!isSec && !isCnt) {
			$body.append('<div class="kmbkpe-group-heading">Typography (' + DEVICE_LABELS[state.device] + ')</div>');

			var $ff = $('<input type="text" placeholder="Inherit site font (or e.g. Playfair Display)" />').val(node.fontFamily || '');
			$ff.on('input', function () { node.fontFamily = $(this).val(); renderCanvas(); });
			addField($body, 'Font Family', $ff);

			var $fs = $('<input type="number" min="10" max="140" />').val(getBpProp(node, 'fontSize', node.type === 'heading' ? 32 : 16));
			$fs.on('input', function () { setBpProp(node, 'fontSize', parseInt($(this).val(), 10) || 16); renderCanvas(); });
			addField($body, 'Text Size (px)', $fs);

			var $fw = $('<select><option value="">Default</option><option value="300">Light (300)</option><option value="400">Regular (400)</option><option value="500">Medium (500)</option><option value="600">Semi-Bold (600)</option><option value="700">Bold (700)</option><option value="800">Extra Bold (800)</option></select>').val(node.fontWeight || '');
			$fw.on('change', function () { node.fontWeight = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Font Weight', $fw);

			var $lh = $('<input type="text" placeholder="e.g. 1.5" />').val(node.lineHeight || '');
			$lh.on('input', function () { node.lineHeight = $(this).val(); renderCanvas(); });
			addField($body, 'Line Height', $lh);

			var $ls = $('<input type="text" placeholder="e.g. -0.02em or 1px" />').val(node.letterSpacing || '');
			$ls.on('input', function () { node.letterSpacing = $(this).val(); renderCanvas(); });
			addField($body, 'Letter Spacing', $ls);

			var $tt = $('<select><option value="none">Normal Case</option><option value="uppercase">UPPERCASE</option><option value="capitalize">Capitalize</option><option value="lowercase">lowercase</option></select>').val(node.textTransform || 'none');
			$tt.on('change', function () { node.textTransform = $(this).val(); pushHistory(); renderCanvas(); });
			addField($body, 'Text Transform', $tt);

			var $al = $('<select><option value="left">Align Left</option><option value="center">Align Center</option><option value="right">Align Right</option></select>').val(getBpProp(node, 'align', 'left'));
			$al.on('change', function () { setBpProp(node, 'align', $(this).val()); pushHistory(); renderCanvas(); });
			addField($body, 'Alignment', $al);

			var $mw = $('<input type="text" placeholder="e.g. 680px" />').val(node.maxWidth || '');
			$mw.on('input', function () { node.maxWidth = $(this).val(); renderCanvas(); });
			addField($body, 'Max Text Width (Optional)', $mw);
		}

		$body.append('<div class="kmbkpe-group-heading">Colors, Gradients &amp; Surface</div>');
		var $bg = $('<input type="color" />').val(node.bg && node.bg.indexOf('#') === 0 ? node.bg : '#ffffff');
		$bg.on('input', function () { node.bg = $(this).val(); renderCanvas(); });
		addField($body, 'Background Color', $bg);

		if (isSec || isCnt) {
			var $bgg = $('<input type="text" placeholder="linear-gradient(135deg, #4f46e5, #06b6d4)" />').val(node.bgGradient || '');
			$bgg.on('input', function () { node.bgGradient = $(this).val(); renderCanvas(); });
			addField($body, 'Background Gradient (CSS)', $bgg);
		}

		if (isSec) {
			$body.append(makeMediaInput('Background Photo (Optional)', node.bgImage, function (u) { node.bgImage = u; pushHistory(); renderCanvas(); }));
			var $bgo = $('<input type="text" placeholder="rgba(15, 23, 42, 0.55) or #0f172a" />').val(node.bgOverlay || '');
			$bgo.on('input', function () { node.bgOverlay = $(this).val(); });
			addField($body, 'Background Overlay Color', $bgo);
			var $bgoo = $('<input type="number" step="0.05" min="0" max="1" />').val(node.bgOverlayOpacity !== undefined ? node.bgOverlayOpacity : 0.45);
			$bgoo.on('input', function () { node.bgOverlayOpacity = $(this).val(); });
			addField($body, 'Overlay Opacity (0–1)', $bgoo);
			var $bgv = $('<input type="text" placeholder="https://.../hero-loop.mp4" />').val(node.bgVideo || '');
			$bgv.on('input', function () { node.bgVideo = $(this).val(); });
			addField($body, 'Ambient Background Video (.mp4 URL)', $bgv);
		}

		if (!isSec && !isCnt) {
			var $co = $('<input type="color" />').val(node.color && node.color.indexOf('#') === 0 ? node.color : '#0f172a');
			$co.on('input', function () { node.color = $(this).val(); renderCanvas(); });
			addField($body, 'Text / Accent Color', $co);
		}

		var $rd = $('<input type="number" min="0" max="100" />').val(node.radius || 0);
		$rd.on('input', function () { node.radius = parseInt($(this).val(), 10) || 0; renderCanvas(); });
		addField($body, 'Rounded Corners (px)', $rd);

		var $bw = $('<input type="number" min="0" max="12" />').val(node.borderWidth || 0);
		$bw.on('input', function () { node.borderWidth = parseInt($(this).val(), 10) || 0; renderCanvas(); });
		addField($body, 'Border Thickness (px)', $bw);

		var $bc = $('<input type="color" />').val(node.borderColor || '#e2e8f0');
		$bc.on('input', function () { node.borderColor = $(this).val(); renderCanvas(); });
		addField($body, 'Border Color', $bc);

		var $sh = $('<select><option value="none">No Shadow</option><option value="soft">Soft Studio Shadow</option><option value="crisp">Crisp Hairline</option><option value="elevated">Elevated Card</option><option value="glow">Subtle Brand Glow</option></select>').val(node.shadow || 'none');
		$sh.on('change', function () { node.shadow = $(this).val(); pushHistory(); renderCanvas(); });
		addField($body, 'Shadow Style', $sh);

		if (isSec && isPro) {
			var $sb = $('<select><option value="none">Straight Edge</option><option value="wave">Gentle Wave</option><option value="slant">Modern Slant</option><option value="curve">Smooth Curve</option><option value="peaks">Peaks</option></select>').val(node.shapeBottom || 'none');
			$sb.on('change', function () { node.shapeBottom = $(this).val(); pushHistory(); });
			addField($body, 'Bottom Decorative Edge (Pro)', $sb);
		}
	}

	function makeRangeNumberField(val, min, max, step, onChange) {
		var $wrap = $('<div class="kmbkpe-range-row"></div>');
		var $rng = $('<input type="range" />').attr({ min: min, max: max, step: step }).val(val);
		var $num = $('<input type="number" />').attr({ min: min, max: max, step: step }).val(val);
		$rng.on('input', function () {
			var v = parseInt($(this).val(), 10);
			$num.val(v);
			onChange(v, false);
		}).on('change', function () {
			onChange(parseInt($(this).val(), 10), true);
		});
		$num.on('change', function () {
			var v = Math.max(min, Math.min(max, parseInt($(this).val(), 10) || min));
			$(this).val(v);
			$rng.val(v);
			onChange(v, true);
		});
		$wrap.append($rng, $num);
		return $wrap;
	}

	function renderAnimateTab($body, obj, isSection) {
		$body.append('<div class="kmbkpe-group-heading">Scroll Entrance</div>');
		var $ent = $('<select>' +
			'<option value="none">No Animation</option>' +
			'<option value="fade-in">Gentle Fade In</option>' +
			'<option value="fade-up">Slide Up &amp; Fade</option>' +
			'<option value="fade-down">Slide Down &amp; Fade</option>' +
			'<option value="fade-left">Slide From Right</option>' +
			'<option value="fade-right">Slide From Left</option>' +
			'<option value="zoom-in">Soft Zoom In</option>' +
			'<option value="zoom-out">Soft Zoom Out</option>' +
			'<option value="clip-left">Wipe From Left</option>' +
			'<option value="clip-right">Wipe From Right</option>' +
			'<option value="clip-up">Wipe From Bottom</option>' +
			'<option value="clip-down">Wipe From Top</option>' +
			'<option value="blur-focus">Blur to Sharp</option>' +
			'<option value="flip-3d">3D Perspective Flip</option>' +
			'<option value="skew-settle">Dynamic Skew Settle</option>' +
			'<option value="spring-pop">Playful Spring Pop</option>' +
			'</select>').val(obj.entrance || 'none');
		$ent.on('change', function () {
			obj.entrance = $(this).val();
			pushHistory();
			refreshInspector();
			previewEntranceEffect(obj.id, obj.entrance, obj);
		});
		addField($body, 'When Scrolled Into View', $ent);

		var curEnt = obj.entrance || 'none';
		if (curEnt !== 'none') {
			var isFadeDir = /^fade-(up|down|left|right)$/.test(curEnt);
			var isClipDir = /^clip-(up|down|left|right)$/.test(curEnt);
			if (isFadeDir || isClipDir) {
				var prefix = isFadeDir ? 'fade-' : 'clip-';
				var curDir = curEnt.replace(prefix, '');
				var $dir = $('<select>' +
					'<option value="up">From Bottom (Up)</option>' +
					'<option value="down">From Top (Down)</option>' +
					'<option value="left">' + (isFadeDir ? 'From Right (Left)' : 'From Left') + '</option>' +
					'<option value="right">' + (isFadeDir ? 'From Left (Right)' : 'From Right') + '</option>' +
					'</select>').val(curDir);
				$dir.on('change', function () {
					obj.entrance = prefix + $(this).val();
					pushHistory();
					refreshInspector();
					previewEntranceEffect(obj.id, obj.entrance, obj);
				});
				addField($body, 'Direction', $dir);
			} else {
				var $dir2 = $('<select>' +
					'<option value="none">In Place (Center)</option>' +
					'<option value="up">Slide Up (From Bottom)</option>' +
					'<option value="down">Slide Down (From Top)</option>' +
					'<option value="left">Slide Left (From Right)</option>' +
					'<option value="right">Slide Right (From Left)</option>' +
					'</select>').val(obj.entranceDirection || 'none');
				$dir2.on('change', function () {
					obj.entranceDirection = $(this).val();
					pushHistory();
					refreshInspector();
					previewEntranceEffect(obj.id, obj.entrance, obj);
				});
				addField($body, 'Direction', $dir2);
			}

			var curDur = parseInt(obj.entranceDuration, 10) || 700;
			var $presets = $('<div class="kmbkpe-speed-presets"></div>');
			[[350, 'Fast'], [700, 'Normal'], [1100, 'Slow'], [1600, 'Cinematic']].forEach(function (p) {
				var $pb = $('<button type="button">' + p[1] + '</button>');
				if (curDur === p[0]) $pb.addClass('is-active');
				$pb.on('click', function () {
					obj.entranceDuration = p[0];
					pushHistory();
					refreshInspector();
					previewEntranceEffect(obj.id, obj.entrance, obj);
				});
				$presets.append($pb);
			});
			addField($body, 'Speed Preset', $presets);

			addField($body, 'Duration (ms)', makeRangeNumberField(curDur, 150, 2500, 50, function (v, commit) {
				obj.entranceDuration = v;
				if (commit) {
					pushHistory();
					refreshInspector();
					previewEntranceEffect(obj.id, obj.entrance, obj);
				}
			}));

			var curDelay = parseInt(obj.entranceDelay, 10) || 0;
			addField($body, 'Start Delay (ms)', makeRangeNumberField(curDelay, 0, 2000, 50, function (v, commit) {
				obj.entranceDelay = v;
				if (commit) {
					pushHistory();
					previewEntranceEffect(obj.id, obj.entrance, obj);
				}
			}));

			var $ease = $('<select>' +
				'<option value="smooth">Smooth (Default)</option>' +
				'<option value="ease-out">Ease Out</option>' +
				'<option value="ease-in-out">Ease In-Out</option>' +
				'<option value="snappy">Snappy</option>' +
				'<option value="bounce">Playful Bounce</option>' +
				'<option value="linear">Linear (Constant)</option>' +
				'</select>').val(obj.entranceEasing || 'smooth');
			$ease.on('change', function () {
				obj.entranceEasing = $(this).val();
				pushHistory();
				previewEntranceEffect(obj.id, obj.entrance, obj);
			});
			addField($body, 'Easing / Feel', $ease);

			var hasMove = isFadeDir || (obj.entranceDirection && obj.entranceDirection !== 'none') || curEnt === 'skew-settle' || curEnt === 'flip-3d';
			if (hasMove) {
				var curDist = parseInt(obj.entranceDistance, 10) || 26;
				addField($body, 'Travel Distance (px)', makeRangeNumberField(curDist, 8, 120, 2, function (v, commit) {
					obj.entranceDistance = v;
					if (commit) {
						pushHistory();
						previewEntranceEffect(obj.id, obj.entrance, obj);
					}
				}));
			}
		}

		var $rep = $('<button type="button" class="kmbkpe-replay-btn">▶ Preview Entrance Animation</button>').on('click', function () {
			previewEntranceEffect(obj.id, obj.entrance || 'fade-up', obj);
		});
		$body.append($rep);

		if (isSection) {
			var $st = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Animate items one after another (staggered)</label>');
			$st.find('input').prop('checked', !!obj.staggerChildren).on('change', function () {
				obj.staggerChildren = $(this).is(':checked');
				pushHistory();
				refreshInspector();
			});
			$body.append($st);
			if (obj.staggerChildren) {
				var curStep = parseInt(obj.staggerStep, 10) || 80;
				addField($body, 'Stagger Interval (ms)', makeRangeNumberField(curStep, 20, 300, 10, function (v, commit) {
					obj.staggerStep = v;
					if (commit) pushHistory();
				}));
			}
		}

		$body.append('<div class="kmbkpe-group-heading">Hover Interaction</div>');
		var $hf = $('<select><option value="none">None</option><option value="lift">Soft Lift Up</option><option value="img-zoom">Smooth Photo Zoom</option><option value="grayscale">Grayscale to Color</option><option value="underline">Animated Underline</option>' + (isPro ? '<option value="magnetic">Magnetic Pull (Pro)</option><option value="tilt-3d">3D Card Tilt (Pro)</option><option value="spotlight">Cursor Spotlight (Pro)</option>' : '') + '</select>').val(obj.hoverFx || 'none');
		$hf.on('change', function () { obj.hoverFx = $(this).val(); pushHistory(); });
		addField($body, 'When Visitor Hovers Mouse', $hf);

		$body.append('<div class="kmbkpe-group-heading">Visual Surface Flair</div>');
		[['glass', 'Frosted Glass Surface'], ['ambientFloat', 'Gentle Floating Motion'], ['gradientRing', 'Gradient Accent Border']].forEach(function (pair) {
			var $c = $('<label class="kmbkpe-check-row"><input type="checkbox" /> ' + pair[1] + '</label>');
			$c.find('input').prop('checked', !!obj[pair[0]]).on('change', function () { obj[pair[0]] = $(this).is(':checked'); pushHistory(); renderCanvas(); });
			$body.append($c);
		});
	}

	function renderMoreTab($body, obj) {
		ensureNodeMaps(obj);
		$body.append('<div class="kmbkpe-group-heading">Responsive Visibility &amp; Positioning</div>');
		[['hideOnDesktop', 'Hide on Desktop'], ['hideOnTablet', 'Hide on Tablet'], ['hideOnMobile', 'Hide on Phone']].forEach(function (pair) {
			var $hd = $('<label class="kmbkpe-check-row"><input type="checkbox" /> ' + pair[1] + '</label>');
			$hd.find('input').prop('checked', !!obj[pair[0]]).on('change', function () {
				obj[pair[0]] = $(this).is(':checked');
				pushHistory();
			});
			$body.append($hd);
		});

		if (obj.type === 'section' || obj.type === 'container') {
			var $mr = $('<label class="kmbkpe-check-row"><input type="checkbox" /> Reverse column stacking order on Phone</label>');
			$mr.find('input').prop('checked', !!obj.mobileReverse).on('change', function () { obj.mobileReverse = $(this).is(':checked'); pushHistory(); });
			$body.append($mr);
		}

		var $pos = $('<select><option value="">Default (Static/Relative)</option><option value="sticky">Sticky (Pin while scrolling)</option><option value="relative">Relative</option></select>').val(obj.position || '');
		$pos.on('change', function () { obj.position = $(this).val(); pushHistory(); });
		addField($body, 'Position Mode', $pos);

		var $zi = $('<input type="number" placeholder="Auto" />').val(obj.zIndex !== undefined ? obj.zIndex : '');
		$zi.on('input', function () { obj.zIndex = $(this).val(); renderCanvas(); });
		addField($body, 'Z-Index Stacking Order', $zi);

		if (isPro) {
			$body.append('<div class="kmbkpe-group-heading">Who Can See This (Pro)</div>');
			var $cond = $('<select><option value="always">Everyone</option><option value="logged_in">Logged-in Members Only</option><option value="logged_out">Logged-out Visitors Only</option><option value="admin_only">Site Admins Only</option><option value="role_subscriber">Role: Subscriber</option><option value="role_customer">Role: WooCommerce Customer</option><option value="role_editor">Role: Editor</option><option value="woo_cart_not_empty">WooCommerce Cart Has Items</option><option value="schedule">Date Schedule Window</option><option value="url_query">URL Query Parameter Match</option><option value="post_meta">Post Meta / Custom Field Match</option></select>').val(obj.condition || 'always');
			$cond.on('change', function () { obj.condition = $(this).val(); pushHistory(); refreshInspector(); });
			addField($body, 'Visibility Rule', $cond);

			if (obj.condition === 'schedule') {
				var $cs = $('<input type="text" placeholder="2026-12-01 00:00" />').val(obj.condStart || '');
				$cs.on('input', function () { obj.condStart = $(this).val(); });
				addField($body, 'Show Starting (YYYY-MM-DD HH:MM)', $cs);
				var $ce = $('<input type="text" placeholder="2026-12-31 23:59" />').val(obj.condEnd || '');
				$ce.on('input', function () { obj.condEnd = $(this).val(); });
				addField($body, 'Hide After (YYYY-MM-DD HH:MM)', $ce);
			} else if (obj.condition === 'url_query') {
				var $cq = $('<input type="text" placeholder="e.g. utm_source=newsletter or promo=1" />').val(obj.condQuery || '');
				$cq.on('input', function () { obj.condQuery = $(this).val(); });
				addField($body, 'Required Query Param (key=value or key)', $cq);
			} else if (obj.condition === 'post_meta') {
				var $cmk = $('<input type="text" placeholder="e.g. featured_badge" />').val(obj.condMetaKey || '');
				$cmk.on('input', function () { obj.condMetaKey = $(this).val(); });
				addField($body, 'Post Meta / ACF Field Key', $cmk);
				var $cmv = $('<input type="text" placeholder="Leave blank to check non-empty" />').val(obj.condMetaVal || '');
				$cmv.on('input', function () { obj.condMetaVal = $(this).val(); });
				addField($body, 'Expected Meta Value (Optional)', $cmv);
			}

			$body.append('<div class="kmbkpe-group-heading">Click Action (Pro)</div>');
			var $ia = $('<select><option value="none">No Special Action</option><option value="open-popup">Open a Popup Modal</option><option value="scroll-to">Smooth Scroll to Section</option><option value="toggle-show">Show / Hide Another Section</option><option value="copy-text">Copy Text to Clipboard</option></select>').val(obj.intAction || 'none');
			$ia.on('change', function () { obj.intTrigger = $(this).val() === 'none' ? 'none' : 'click'; obj.intAction = $(this).val(); pushHistory(); });
			addField($body, 'When Clicked', $ia);

			var $it = $('<input type="text" placeholder="#section-id or #kmbkpe-popup-123" />').val(obj.intTarget || '');
			$it.on('input', function () { obj.intTarget = $(this).val(); });
			addField($body, 'Target Selector (Optional)', $it);
		}

		if (cfgDesign.classes && cfgDesign.classes.length) {
			$body.append('<div class="kmbkpe-group-heading">Saved Brand Style Presets</div>');
			var $chips = $('<div class="kmbkpe-class-chips"></div>');
			var cur = (obj.customClass || '').split(/\s+/).filter(Boolean);
			cfgDesign.classes.forEach(function (cl) {
				var on = cur.indexOf(cl.name) !== -1;
				var $ch = $('<button type="button" class="kmbkpe-pill-btn' + (on ? ' active' : '') + '">' + escHtml(cl.name) + '</button>');
				$ch.on('click', function () {
					var arr = (obj.customClass || '').split(/\s+/).filter(Boolean);
					var idx = arr.indexOf(cl.name);
					if (idx === -1) arr.push(cl.name);
					else arr.splice(idx, 1);
					obj.customClass = arr.join(' ');
					pushHistory(); renderCanvas(); refreshInspector();
				});
				$chips.append($ch);
			});
			$body.append($chips);
		}

		if ((cfgDesign.typography || []).length) {
			$body.append('<div class="kmbkpe-group-heading">Typography Tokens</div>');
			var $typeChips = $('<div class="kmbkpe-class-chips"></div>');
			cfgDesign.typography.forEach(function (style) {
				var className = 'kmbkpe-type-' + designSlug(style.slug || style.name);
				var current = (obj.customClass || '').split(/\s+/).filter(Boolean);
				var $chip = $('<button type="button" class="kmbkpe-pill-btn"></button>').text(style.name || className).toggleClass('active', current.indexOf(className) !== -1);
				$chip.on('click', function () {
					var classes = (obj.customClass || '').split(/\s+/).filter(Boolean);
					var index = classes.indexOf(className);
					if (index === -1) classes.push(className);
					else classes.splice(index, 1);
					obj.customClass = classes.join(' ');
					pushHistory(); renderCanvas(); refreshInspector();
				});
				$typeChips.append($chip);
			});
			$body.append($typeChips);
		}

		if ((cfgDesign.spacing || []).length) {
			$body.append('<div class="kmbkpe-group-heading">Padding Tokens</div>');
			var $spaceChips = $('<div class="kmbkpe-class-chips"></div>');
			cfgDesign.spacing.forEach(function (space) {
				var className = 'kmbkpe-space-token-' + designSlug(space.slug || space.name);
				var current = (obj.customClass || '').split(/\s+/).filter(Boolean);
				var $chip = $('<button type="button" class="kmbkpe-pill-btn"></button>').text(space.name || className).toggleClass('active', current.indexOf(className) !== -1);
				$chip.on('click', function () {
					var classes = (obj.customClass || '').split(/\s+/).filter(Boolean);
					var index = classes.indexOf(className);
					if (index === -1) classes.push(className);
					else classes.splice(index, 1);
					obj.customClass = classes.join(' ');
					pushHistory(); renderCanvas(); refreshInspector();
				});
				$spaceChips.append($chip);
			});
			$body.append($spaceChips);
		}

		$body.append('<div class="kmbkpe-group-heading">Advanced CSS</div>');
		var $cl = $('<input type="text" placeholder="my-custom-class" />').val(obj.customClass || '');
		$cl.on('input', function () { obj.customClass = $(this).val(); renderCanvas(); });
		addField($body, 'CSS Class Name', $cl);

		var $css = $('<textarea class="kmbkpe-code-area" rows="5" placeholder="selector { border: 1px solid #e2e8f0; }"></textarea>').val(obj.customCss || '');
		$css.on('input', function () { obj.customCss = $(this).val(); syncLiveCustomCss(); });
		addField($body, 'Custom CSS for This Block', $css, 'Use the word "selector" to style only this selected item.');
	}

	// =================================================================
	// STARTER LAYOUTS
	// =================================================================
	function buildStarterSection(key) {
		var sec = makeDefaultNode('section');
		sec.children = [];
		if (key === 'hero') {
			sec.padding = 72; sec.bg = '#f8fafc';
			var h = makeDefaultNode('heading'); h.tag = 'h1'; h.text = 'Build a Website Visitors Love'; h.fontSize = 46; h.align = 'center'; h.entrance = 'fade-up';
			var p = makeDefaultNode('text'); p.text = 'Share your story clearly with clean layouts, crisp typography, and zero clutter — designed in minutes with KMBK Page Engine.'; p.fontSize = 18; p.align = 'center'; p.maxWidth = '660px';
			var b = makeDefaultNode('button'); b.text = 'Start Today'; b.align = 'center';
			sec.children = [h, p, b];
		} else if (key === 'features') {
			sec.layout = 'grid'; sec.columns = 3; sec.gap = 24; sec.bg = '#ffffff';
			[
				['bolt', 'Fast & Lightweight', 'Zero bloated runtime JS — conditional asset loading keeps your Core Web Vitals green.'],
				['layers', 'Looks Great on Phones', 'Customize Desktop, Tablet, and Phone breakpoints with responsive spacing and stacking.'],
				['sparkles', 'Easy to Customize', 'Double-click any text to edit inline, copy & paste styles, or swap colors globally.']
			].forEach(function (item) {
				var ib = makeDefaultNode('icon-box');
				ib.icon = item[0]; ib.title = item[1]; ib.text = item[2]; ib.bg = '#f8fafc';
				sec.children.push(ib);
			});
		} else if (key === 'split') {
			sec.layout = 'grid'; sec.columns = 2; sec.gap = 36; sec.valign = 'center';
			var img = makeDefaultNode('image'); img.radius = 16;
			var col = makeDefaultNode('container'); col.bg = 'transparent'; col.shadow = 'none'; col.padding = 0;
			col.children[0].text = 'Tell Your Story Simply'; col.children[0].fontSize = 34;
			col.children[1].text = 'Pair a crisp photo with a clear headline and button. On phones, these two columns automatically stack cleanly.';
			col.children.push(makeDefaultNode('button'));
			sec.children = [img, col];
		} else if (key === 'pricing') {
			sec.layout = 'grid'; sec.columns = 3; sec.gap = 24; sec.bg = '#f8fafc';
			[
				{ plan: 'Starter', badge: '', price: '$19', yearlyPrice: '$15', featured: false, features: '1 WordPress Site\n26 Native Free Blocks\nBlank Canvas & Full-Width\nCommunity Support' },
				{ plan: 'Pro Studio', badge: 'Most Popular', price: '$49', yearlyPrice: '$39', featured: true, features: 'Unlimited Sites\nTheme Builder & Popups\nWooCommerce & Dynamic Data\nPriority Email Support' },
				{ plan: 'Agency', badge: 'Best Value', price: '$99', yearlyPrice: '$79', featured: false, features: 'Unlimited Client Sites\nWhite-Label Ready\nSaved Synced Components\nDedicated Priority Support' }
			].forEach(function (cfgPlan) {
				var pc = makeDefaultNode('pricing-table');
				$.extend(pc, cfgPlan);
				sec.children.push(pc);
			});
		} else if (key === 'testimonials') {
			sec.layout = 'grid'; sec.columns = 3; sec.gap = 24; sec.bg = '#ffffff';
			[
				['Jordan Avery', 'Founder, Northstar Studio', 'Cutting out heavy builder bloat improved our mobile Lighthouse score from 61 to 98 overnight.'],
				['Maya Lin', 'Lead Designer, BrightPath', 'Copy-paste styles and inline editing let our whole marketing team ship landing pages in half the time.'],
				['Samir Patel', 'Owner, Pacific Roast Co.', 'The starter layouts and self-hosted Google Fonts gave us a crisp storefront without touching code.']
			].forEach(function (t) {
				var tm = makeDefaultNode('testimonial');
				tm.author = t[0]; tm.role = t[1]; tm.quote = t[2];
				sec.children.push(tm);
			});
		} else if (key === 'team') {
			sec.layout = 'grid'; sec.columns = 3; sec.gap = 24; sec.bg = '#f8fafc';
			[
				['Alex Rivera', 'Creative Director'],
				['Taylor Chen', 'Lead Engineer'],
				['Morgan Brooks', 'Customer Success']
			].forEach(function (m) {
				var card = makeDefaultNode('container');
				card.bg = '#ffffff'; card.padding = 24; card.radius = 16; card.shadow = 'soft';
				var av = makeDefaultNode('image'); av.mask = 'circle'; av.align = 'center';
				var nh = makeDefaultNode('heading'); nh.tag = 'h3'; nh.text = m[0]; nh.fontSize = 20; nh.align = 'center';
				var nt = makeDefaultNode('text'); nt.text = m[1]; nt.align = 'center'; nt.fontSize = 14;
				card.children = [av, nh, nt];
				sec.children.push(card);
			});
		} else if (key === 'contact') {
			sec.layout = 'grid'; sec.columns = 2; sec.gap = 32; sec.valign = 'center'; sec.bg = '#ffffff';
			var left = makeDefaultNode('container'); left.bg = '#f8fafc'; left.padding = 28; left.radius = 16;
			left.children[0].text = 'Get in Touch'; left.children[0].fontSize = 30;
			left.children[1].text = 'Have a question about a project or plan? Reach out anytime and our team will respond within one business day.';
			var clist = makeDefaultNode('icon-list');
			clist.items = 'mail | hello@example.com\nphone | (555) 234-5678\nmap-pin | 123 Main Street, Suite 200';
			left.children.push(clist);
			sec.children = [left, makeDefaultNode('map')];
		} else if (key === 'faq') {
			sec.bg = '#f8fafc';
			var fh = makeDefaultNode('heading'); fh.text = 'Frequently Asked Questions'; fh.align = 'center';
			sec.children = [fh, makeDefaultNode('accordion')];
		} else if (key === 'cta') {
			sec.bg = '#0f172a'; sec.radius = 18; sec.padding = 56;
			var ch = makeDefaultNode('heading'); ch.text = 'Ready to Launch Your Next Page?'; ch.color = '#ffffff'; ch.align = 'center';
			var cp = makeDefaultNode('text'); cp.text = 'Publish your changes anytime and preview on desktop, tablet, or phone in one click.'; cp.color = '#cbd5e1'; cp.align = 'center';
			var cb = makeDefaultNode('button'); cb.text = 'Get Started Free'; cb.align = 'center'; cb.bg = '#4f46e5';
			sec.children = [ch, cp, cb];
		} else if (key === 'query') {
			var qh = makeDefaultNode('heading'); qh.text = 'Latest Articles'; qh.align = 'center';
			sec.children = [qh, makeDefaultNode('query-loop')];
		} else if (key === 'store') {
			var sh = makeDefaultNode('heading'); sh.text = 'Featured Products'; sh.align = 'center';
			sec.children = [sh, makeDefaultNode('woo-grid')];
		}
		return sec;
	}

	function insertStarterTemplate(key) {
		var keys = [key];
		if (key === 'full-saas') keys = ['hero', 'features', 'pricing', 'testimonials', 'faq', 'cta'];
		else if (key === 'full-local') keys = ['hero', 'split', 'features', 'testimonials', 'contact'];

		var firstSec = null;
		keys.forEach(function (k) {
			var s = buildStarterSection(k);
			if (!firstSec) firstSec = s;
			state.tree.push(s);
		});
		if (firstSec) state.selectedId = firstSec.id;
		pushHistory(); renderCanvas(); setSidebarMode('edit'); refreshInspector();
		$('#kmbkpe-templates-modal').hide();
		showToast(keys.length > 1 ? 'Inserted full starter page!' : 'Added starter section!');
	}

	// =================================================================
	// SAVE / LOAD / HISTORY / COMMAND PALETTE
	// =================================================================
	function savePage(mode) {
		var $btn = mode === 'draft' ? $('#kmbkpe-draft-btn') : $('#kmbkpe-save-btn');
		var orig = $btn.text();
		$btn.prop('disabled', true).text('Saving...');
		$.post(cfg.ajaxUrl, {
			action: 'kmbk_page_engine_save_page',
			nonce: cfg.nonce,
			post_id: cfg.postId,
			title: $('#kmbkpe-page-title').val(),
			page_template: $('#kmbkpe-page-template').val() || 'default',
			save_mode: mode,
			tree: JSON.stringify(state.tree)
		}, function (res) {
			$btn.prop('disabled', false).text(orig);
			if (res && res.success) {
				showToast(res.data.message || 'Saved!');
			} else {
				showToast('Could not save — please try again.');
			}
		}).fail(function () {
			$btn.prop('disabled', false).text(orig);
			showToast('Connection error while saving.');
		});
	}

	function openRevisionsModal() {
		var $list = $('#kmbkpe-revisions-list').html('<p style="color:var(--kmbkpe-muted);text-align:center;padding:16px;">Loading saved history...</p>');
		$('#kmbkpe-revisions-modal').css('display', 'flex');
		$.post(cfg.ajaxUrl, { action: 'kmbk_page_engine_get_revisions', nonce: cfg.nonce, post_id: cfg.postId }, function (res) {
			$list.empty();
			if (!res || !res.success || !res.data.revisions.length) {
				$list.html('<p style="color:var(--kmbkpe-muted);text-align:center;padding:16px;">No previous saves yet. Save Draft or Publish to create your first snapshot.</p>');
				return;
			}
			res.data.revisions.forEach(function (rev) {
				var $row = $('<div class="kmbkpe-rev-row"><div><strong>' + escHtml(rev.date) + '</strong><div class="kmbkpe-subhint">' + escHtml(rev.author + ' · ' + rev.mode) + '</div></div><button type="button" class="kmbkpe-mini-pill">Restore</button></div>');
				$row.find('button').on('click', function () {
					try {
						var parsed = JSON.parse(rev.tree);
						if (Array.isArray(parsed)) {
							state.tree = parsed;
							state.selectedId = null;
							pushHistory(); renderCanvas(); refreshInspector();
							$('#kmbkpe-revisions-modal').hide();
							showToast('Restored version from ' + rev.date);
						}
					} catch (e) {}
				});
				$list.append($row);
			});
		});
	}

	function openCommandPalette() {
		$('#kmbkpe-cmd-modal').css('display', 'flex');
		$('#kmbkpe-cmd-input').val('').focus();
		renderCommandList('');
	}

	function renderCommandList(q) {
		q = (q || '').toLowerCase();
		var $list = $('#kmbkpe-cmd-list').empty();
		var items = [
			{ label: 'Publish Page', tag: 'Action', fn: function () { savePage('publish'); } },
			{ label: 'Save Draft', tag: 'Action', fn: function () { savePage('draft'); } },
			{ label: 'Add New Section', tag: 'Layout', fn: function () { insertBlock('section'); } },
			{ label: 'Open Brand Styles', tag: 'Design', fn: openDesignModal },
			{ label: 'Check Accessibility', tag: 'Review', fn: function () { $('#kmbkpe-accessibility-modal').css('display', 'flex'); renderAccessibilityResults(); } },
			{ label: 'Browse Starter Layouts', tag: 'Templates', fn: function () { $('#kmbkpe-templates-modal').css('display', 'flex'); } },
			{ label: 'Switch Light / Dark Studio', tag: 'View', fn: toggleTheme }
		];
		cfgBlocks.forEach(function (b) {
			items.push({ label: 'Add ' + b.label, tag: 'Block', fn: function () { insertBlock(b.type); } });
		});
		items.filter(function (i) { return !q || i.label.toLowerCase().indexOf(q) !== -1; }).slice(0, 14).forEach(function (i) {
			var $row = $('<div class="kmbkpe-cmd-item"><span>' + escHtml(i.label) + '</span><span style="opacity:0.6;font-size:11px;">' + escHtml(i.tag) + '</span></div>');
			$row.on('click', function () { $('#kmbkpe-cmd-modal').hide(); i.fn(); });
			$list.append($row);
		});
	}

	function toggleTheme() {
		var $b = $('body.kmbkpe-studio');
		var toDark = $b.hasClass('theme-light');
		$b.toggleClass('theme-light', !toDark).toggleClass('theme-dark', toDark);
		try { localStorage.setItem('kmbk_page_engine_studio_theme', toDark ? 'dark' : 'light'); } catch (e) {}
		showToast(toDark ? 'Switched to Dark Studio' : 'Switched to Light Studio');
	}

	// =================================================================
	// BOOT & EVENTS
	// =================================================================
	$(function () {
		try {
			if (localStorage.getItem('kmbk_page_engine_studio_theme') === 'dark') {
				$('body.kmbkpe-studio').removeClass('theme-light').addClass('theme-dark');
			}
		} catch (e) {}

		renderBlocksGallery();

		function finishInitialLoad() {
			pushHistory();
			renderCanvas();
			refreshInspector();
		}

		// Load the saved builder tree, or bring existing WordPress content into an empty canvas.
		$.post(cfg.ajaxUrl, { action: 'kmbk_page_engine_get_page_data', nonce: cfg.nonce, post_id: cfg.postId })
			.done(function (res) {
				if (!res || !res.success || !res.data) {
					showToast('Could not load this page. Please refresh and try again.');
					finishInitialLoad();
					return;
				}

				var hasSavedTree = Array.isArray(res.data.data) && res.data.data.length > 0;
				if (Array.isArray(res.data.data)) {
					state.tree = res.data.data;
					state.selectedId = null;
				}
				if (res.data.title) $('#kmbkpe-page-title').val(res.data.title);
				if (res.data.pageTemplate) {
					state.pageTemplate = res.data.pageTemplate;
					$('#kmbkpe-page-template').val(res.data.pageTemplate);
				}

				if (!hasSavedTree && res.data.hasWordPressContent) {
					state.tree = [];
					state.selectedId = null;
					$.post(cfg.ajaxUrl, { action: 'kmbk_page_engine_import_blocks', nonce: cfg.nonce, post_id: cfg.postId })
						.done(function (importRes) {
							if (importRes && importRes.success && importRes.data && Array.isArray(importRes.data.children) && importRes.data.children.length) {
								var section = makeDefaultNode('section');
								section.children = importRes.data.children;
								state.tree = [section];
								state.selectedId = section.id;
								showToast('Loaded existing content. Save to convert it to a Page Engine layout.');
							} else {
								showToast('Could not import this page\'s existing content. Use Import Existing Page Content to retry.');
							}
							finishInitialLoad();
						})
						.fail(function () {
							showToast('Could not load this page\'s existing content. Please refresh and try again.');
							finishInitialLoad();
						});
					return;
				}

				finishInitialLoad();
			})
			.fail(function () {
				showToast('Could not load this page. Please refresh and try again.');
				finishInitialLoad();
			});

		$('#kmbkpe-page-template').on('change', function () {
			state.pageTemplate = $(this).val() || 'default';
			closeMoreMenu();
			showToast('Page layout set to ' + $(this).find('option:selected').text());
		});

		// Copy / Paste Style buttons
		$('#kmbkpe-copy-style').on('click', function () { if (state.selectedId) copyStyleFrom(state.selectedId); });
		$('#kmbkpe-paste-style').on('click', function () { if (state.selectedId) pasteStyleTo(state.selectedId); });

		// Floating Inline Rich-Text Formatting Toolbar
		$('#kmbkpe-inline-toolbar').on('mousedown', 'button', function (e) {
			e.preventDefault();
			var cmd = $(this).attr('data-cmd');
			if (cmd === 'createLink') {
				var href = window.prompt('Enter link URL (https://...):', 'https://');
				if (href) document.execCommand('createLink', false, href);
			} else if (cmd) {
				document.execCommand(cmd, false, null);
			}
		});

		// Right-Click Context Menu actions
		$('#kmbkpe-ctx-menu').on('click', '.kmbkpe-ctx-item', function (e) {
			e.stopPropagation();
			var act = $(this).attr('data-act');
			var id = state.ctxTargetId || state.selectedId;
			$('#kmbkpe-ctx-menu').attr('hidden', true);
			if (!id) return;
			if (act === 'edit') selectNode(id);
			else if (act === 'duplicate') duplicateNode(id);
			else if (act === 'copy-style') copyStyleFrom(id);
			else if (act === 'paste-style') pasteStyleTo(id);
			else if (act === 'move-up') moveNode(id, -1);
			else if (act === 'move-down') moveNode(id, 1);
			else if (act === 'delete') deleteNode(id);
		});

		// Sidebar mode & filters
		$('.kmbkpe-mode-btn').on('click', function () { setSidebarMode($(this).attr('data-mode')); });
		$('#kmbkpe-element-filter').on('input', renderBlocksGallery);
		$('.kmbkpe-cat-tab').on('click', function () {
			$('.kmbkpe-cat-tab').removeClass('active');
			$(this).addClass('active');
			state.activeCat = $(this).attr('data-cat') || 'all';
			renderBlocksGallery();
		});

		// Inspector tabs
		$('.kmbkpe-insp-tab').on('click', function () {
			$('.kmbkpe-insp-tab').removeClass('active');
			$(this).addClass('active');
			state.inspectorTab = $(this).attr('data-itab') || 'content';
			refreshInspector();
		});

		// Device preview
		$('.kmbkpe-dev-btn').on('click', function () {
			$('.kmbkpe-dev-btn').removeClass('active');
			$(this).addClass('active');
			state.device = $(this).attr('data-device') || 'desktop';
			$('#kmbkpe-custom-bp').val('');
			$('#kmbkpe-canvas-scaler').css('width', '').removeClass('device-desktop device-tablet device-mobile').addClass('device-' + state.device);
			renderCanvas();
			refreshInspector();
		});
		$('#kmbkpe-custom-bp').on('input', function () {
			var v = parseInt($(this).val(), 10);
			if (v >= 320 && v <= 2200) $('#kmbkpe-canvas-scaler').css('width', v + 'px');
			else $('#kmbkpe-canvas-scaler').css('width', '');
		});

		// Layers drawer & More menu
		$('#kmbkpe-toggle-layers').on('click', function () {
			var open = $('#kmbkpe-layers-drawer').toggleClass('is-open').hasClass('is-open');
			$(this).toggleClass('is-open', open).attr('aria-expanded', open ? 'true' : 'false');
		});
		$('#kmbkpe-close-layers').on('click', function () {
			$('#kmbkpe-layers-drawer').removeClass('is-open');
			$('#kmbkpe-toggle-layers').removeClass('is-open').attr('aria-expanded', 'false');
		});
		$('#kmbkpe-nav-search').on('input', renderLayersTree);

		function closeMoreMenu() {
			$('#kmbkpe-more-menu').removeClass('is-open');
			$('#kmbkpe-more-btn').attr('aria-expanded', 'false').removeClass('is-open');
		}

		$('#kmbkpe-more-btn').on('click', function (e) {
			e.stopPropagation();
			var open = !$('#kmbkpe-more-menu').hasClass('is-open');
			$('#kmbkpe-more-menu').toggleClass('is-open', open);
			$(this).attr('aria-expanded', open ? 'true' : 'false').toggleClass('is-open', open);
		});
		$('#kmbkpe-more-menu').on('click', function (e) {
			e.stopPropagation();
			if (!$(e.target).closest('select').length) closeMoreMenu();
		});
		$(document).on('click', function () {
			closeMoreMenu();
			$('#kmbkpe-ctx-menu').attr('hidden', true);
		});

		// Toolbar actions
		$('#kmbkpe-undo-btn').on('click', undo);
		$('#kmbkpe-redo-btn').on('click', redo);
		$('#kmbkpe-open-cmd').on('click', openCommandPalette);
		$('#kmbkpe-cmd-input').on('input', function () { renderCommandList($(this).val()); });
		$('#kmbkpe-open-design').on('click', openDesignModal);
		$('#kmbkpe-save-design-btn').on('click', saveBrandStyles);
		$('#kmbkpe-open-accessibility').on('click', function () {
			$('#kmbkpe-accessibility-modal').css('display', 'flex');
			renderAccessibilityResults();
		});
		$('#kmbkpe-run-accessibility').on('click', renderAccessibilityResults);
		$('#kmbkpe-open-revisions').on('click', openRevisionsModal);
		$('#kmbkpe-toggle-theme').on('click', toggleTheme);
		$('#kmbkpe-open-templates, #kmbkpe-quick-layouts-btn').on('click', function () { $('#kmbkpe-templates-modal').css('display', 'flex'); });
		$('.kmbkpe-btn-insert').on('click', function () { insertStarterTemplate($(this).attr('data-tpl')); });

		$('#kmbkpe-open-export').on('click', function () {
			$('#kmbkpe-export-textarea').val(JSON.stringify({ tree: state.tree, design: cfgDesign }, null, 2));
			$('#kmbkpe-export-modal').css('display', 'flex');
		});
		$('#kmbkpe-copy-export').on('click', function () {
			navigator.clipboard.writeText($('#kmbkpe-export-textarea').val());
			showToast('Backup copied to clipboard!');
		});
		$('#kmbkpe-apply-import').on('click', function () {
			try {
				var p = JSON.parse($('#kmbkpe-export-textarea').val());
				if (Array.isArray(p.tree)) state.tree = p.tree;
				else if (Array.isArray(p)) state.tree = p;
				pushHistory(); renderCanvas(); refreshInspector();
				$('#kmbkpe-export-modal').hide();
				showToast('Page imported successfully!');
			} catch (e) {
				showToast('That backup text does not look like valid JSON.');
			}
		});

		$('#kmbkpe-quick-add-section, #kmbkpe-add-section-nav').on('click', function () { insertBlock('section'); });
		$('#kmbkpe-duplicate-selected').on('click', function () { if (state.selectedId) duplicateNode(state.selectedId); });
		$('#kmbkpe-delete-selected').on('click', function () { if (state.selectedId) deleteNode(state.selectedId); });
		$('#kmbkpe-save-btn').on('click', function () { savePage('publish'); });
		$('#kmbkpe-draft-btn').on('click', function () { savePage('draft'); });

		// Pro: Save Selected as Synced Block
		$('#kmbkpe-save-as-comp').on('click', function () {
			var node = getSelectedNode();
			if (!node) return;
			var name = window.prompt('Name this reusable synced block:', friendlyName(node.type));
			if (!name) return;
			$.post(cfg.ajaxUrl, {
				action: 'kmbk_page_engine_pro_save_component',
				nonce: cfg.nonce,
				name: name,
				node: JSON.stringify(node)
			}, function (res) {
				if (res && res.success) {
					cfgComponents = res.data.components || cfgComponents;
					showToast('Saved "' + name + '" to Saved Blocks!');
				} else {
					showToast('Could not save reusable block.');
				}
			});
		});

		// Import existing WordPress blocks
		$('#kmbkpe-import-blocks-btn').on('click', function () {
			$.post(cfg.ajaxUrl, { action: 'kmbk_page_engine_import_blocks', nonce: cfg.nonce, post_id: cfg.postId }, function (res) {
				if (res && res.success && res.data.children && res.data.children.length) {
					var sec = makeDefaultNode('section');
					sec.children = res.data.children;
					state.tree.push(sec);
					pushHistory(); renderCanvas();
					showToast('Imported your existing WordPress content!');
				} else {
					showToast((res && res.data) || 'No existing content found to import.');
				}
			});
		});

		// Media upload & search
		$('#kmbkpe-media-search').on('input', function () { loadMediaGrid($(this).val()); });
		$('#kmbkpe-media-upload-input').on('change', function () {
			var file = this.files && this.files[0];
			if (!file) return;
			var fd = new FormData();
			fd.append('action', 'kmbk_page_engine_upload_media');
			fd.append('nonce', cfg.nonce);
			fd.append('file', file);
			$.ajax({
				url: cfg.ajaxUrl, type: 'POST', data: fd, processData: false, contentType: false,
				success: function (res) {
					if (res && res.success) {
						if (state.mediaCallback) state.mediaCallback(res.data);
						$('#kmbkpe-media-modal').hide();
						showToast('Image uploaded!');
					}
				}
			});
		});

		// Close modals
		$('#kmbkpe-close-media, #kmbkpe-close-design, #kmbkpe-close-accessibility, #kmbkpe-close-revisions, #kmbkpe-close-export, #kmbkpe-close-modal').on('click', function () {
			$(this).closest('.kmbkpe-modal-overlay').hide();
		});
		$('.kmbkpe-modal-overlay').on('click', function (e) { if (e.target === this) $(this).hide(); });

		// Keyboard shortcuts
		$(document).on('keydown', function (e) {
			if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openCommandPalette(); }
			else if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === 'c' && !$(e.target).is('input,textarea,[contenteditable]')) { e.preventDefault(); if (state.selectedId) copyStyleFrom(state.selectedId); }
			else if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === 'v' && !$(e.target).is('input,textarea,[contenteditable]')) { e.preventDefault(); if (state.selectedId) pasteStyleTo(state.selectedId); }
			else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z' && !$(e.target).is('input,textarea,[contenteditable]')) { e.preventDefault(); undo(); }
			else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y' && !$(e.target).is('input,textarea,[contenteditable]')) { e.preventDefault(); redo(); }
			else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); savePage('draft'); }
			else if (e.key === 'Escape') { $('.kmbkpe-modal-overlay').hide(); closeMoreMenu(); $('#kmbkpe-ctx-menu').attr('hidden', true); $('#kmbkpe-inline-toolbar').attr('hidden', true); }
		});
	});
})(jQuery);
