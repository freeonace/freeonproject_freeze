<?php $theme = site_theme($menu, $section); ?>
<!DOCTYPE html>
<html lang="en"<?= $theme !== '' ? ' data-theme="' . e($theme) . '"' : '' ?>>
<head>
	<?php require __DIR__ . '/head.php'; ?>
</head>
<body<?= layout('body_class') ? ' class="' . e(layout('body_class')) . '"' : '' ?>>
	<div class="shell">
		<?php if (layout('header')) require __DIR__ . '/header.php'; ?>
		<main><?= $content ?></main>
		<?php if (layout('footer')) require __DIR__ . '/footer.php'; ?>
	</div>
	<?php require __DIR__ . '/scripts.php'; ?>
</body>
</html>