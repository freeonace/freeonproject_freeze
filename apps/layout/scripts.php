<script>
	(function () {
		var root = document.documentElement;
		var mq = matchMedia('(prefers-color-scheme: dark)');
		var label = document.getElementById('theme-selected');

		function getPref() {
			try { return localStorage.getItem('theme') || 'system'; } catch (e) { return 'system'; }
		}

		function apply(pref) {
			var dark = pref === 'dark' || (pref === 'system' && mq.matches);
			root.setAttribute('data-theme-pref', pref);
			root.style.colorScheme = dark ? 'dark' : 'light';
			document.querySelectorAll('[data-theme-value]').forEach(function (el) {
				var on = el.dataset.themeValue === pref;
				el.classList.toggle('active', on);
				if (on) {
					el.setAttribute('aria-current', 'true');
					if (label) label.textContent = el.firstChild.textContent.trim();
				} else {
					el.removeAttribute('aria-current');
				}
			});
		}

		document.addEventListener('click', function (e) {
			var btn = e.target.closest('[data-theme-value]');
			if (!btn) return;
			var pref = btn.dataset.themeValue;
			try { localStorage.setItem('theme', pref); } catch (err) {}
			apply(pref);
		});

		mq.addEventListener('change', function () {
			if (getPref() === 'system') apply('system');
		});

		addEventListener('storage', function (e) {
			if (e.key === 'theme') apply(e.newValue || 'system');
		});

		addEventListener('pageshow', function (e) {
			if (e.persisted) apply(getPref());
		});

		apply(getPref());
	})();
</script>

<script>
	(function () {
		var wrap = document.querySelector('.theme-menu');
		if (!wrap) return;

		var btn   = wrap.querySelector('.theme-button');
		var panel = wrap.querySelector('.theme-selector');

		function setOpen(open) {
			btn.setAttribute('aria-expanded', String(open));
			panel.hidden = !open;
		}

		btn.addEventListener('click', function () {
			setOpen(btn.getAttribute('aria-expanded') !== 'true');
		});

		panel.addEventListener('click', function (e) {
			if (e.target.closest('button')) setOpen(false);
		});

		document.addEventListener('click', function (e) {
			if (!wrap.contains(e.target)) setOpen(false);
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !panel.hidden) { setOpen(false); btn.focus(); }
		});
	})();
</script>