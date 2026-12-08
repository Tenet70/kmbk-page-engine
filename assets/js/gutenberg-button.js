(function () {
	'use strict';

	function injectHeaderButton() {
		if (!window.PAGECRAFT_GB || !window.PAGECRAFT_GB.launchUrl) return;
		if (document.getElementById('pagecraft-gb-btn')) return;

		var toolbar =
			document.querySelector('.editor-header__toolbar') ||
			document.querySelector('.edit-post-header-toolbar') ||
			document.querySelector('.edit-post-header__toolbar') ||
			document.querySelector('.editor-header__settings');

		if (!toolbar) return;

		var btn = document.createElement('a');
		btn.id = 'pagecraft-gb-btn';
		btn.href = window.PAGECRAFT_GB.launchUrl;
		btn.className = 'components-button is-primary';
		btn.style.cssText = 'margin-left:10px;background:#4f46e5;color:#fff;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px;padding:0 14px;height:36px;border-radius:8px;white-space:nowrap;';
		btn.textContent = window.PAGECRAFT_GB.label || 'Edit with PageCraft';

		btn.addEventListener('click', function (e) {
			if (window.wp && window.wp.data && window.wp.data.select('core/editor')) {
				try {
					var title = window.wp.data.select('core/editor').getEditedPostAttribute('title');
					if (title && window.PAGECRAFT_GB.launchUrl.indexOf('pagecraft_title=') === -1) {
						e.preventDefault();
						window.location.href = window.PAGECRAFT_GB.launchUrl + '&pagecraft_title=' + encodeURIComponent(title);
					}
				} catch (err) {}
			}
		});

		toolbar.appendChild(btn);
	}

	function boot() {
		injectHeaderButton();
		var observer = new MutationObserver(function () {
			if (!document.getElementById('pagecraft-gb-btn')) injectHeaderButton();
		});
		observer.observe(document.body, { childList: true, subtree: true });
	}

	if (window.wp && window.wp.domReady) window.wp.domReady(boot);
	else if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
	else boot();
})();
