<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(page_title() ?? $title) ?> | <?= e(site('name').site('site')) ?></title>
<link rel="icon" type="image/x-icon" href="<?= asset('favicon.ico') ?>" sizes="any">

<script>
	(function () {
		var pref = 'system';
		try { pref = localStorage.getItem('theme') || 'system'; } catch (e) {}
		var dark = pref === 'dark' ||
		(pref === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
		var root = document.documentElement;
		root.setAttribute('data-theme-pref', pref);
		root.style.colorScheme = dark ? 'dark' : 'light';
	})();
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geom:ital,wght@0,300..900;1,300..900&family=Google+Sans+Flex:opsz,wght@1..144,1..1000&family=Stack+Sans+Notch:wght@200..700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= asset('/css/default.css') ?>">