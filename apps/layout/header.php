<?php
$brandKey = (!empty($menu['sections'][$section]) && empty($menu['sections'][$section]['hidden']))
	? $section
	: 'home';
$brandSec = $menu['sections'][$brandKey];
$brandTo  = $brandSec['url'] ?? $brandKey;
?>
<header>
	<nav class="nav-primary">
		<div class="lg-container">
			<div class="nav-item">
				<a class="nav-link" href="">Nav 1</a>
			</div>
			<div class="nav-item">
				<a class="nav-link" href="">Nav 2</a>
			</div>
			<div class="nav-item">
				<a class="brand"
				data-site="<?= e(site('name')) ?>"
				data-nav="<?= e($brandSec['name']) ?>"
				aria-label="<?= e(site('name')).' '.e($brandSec['name']) ?>"
				href="<?= e(url($brandTo)) ?>">Home</a>
			</div>
			<div class="nav-item">
				<a class="nav-link" href="">Nav 3</a>
			</div>
			<div class="nav-item">
				<a class="nav-link" href="">Nav 4</a>
			</div>
		</div>
	</nav>
	<nav class="nav-secondary">
		<div class="lg-container">
			<div class="nav-button">
				<button class="button-menu" type="button">
					<span class="material-symbols-outlined">menu</span>
				</button>
			</div>
			<div class="nav-center">
				<a class="brand" data-site="Brand" data-nav="Nav" href="">Home</a>
			</div>
			<div class="nav-user">
				<a class="button-user" role="button" href="">
					<span class="material-icons">account_circle</span>
				</a>
			</div>
			<ul class="nav-menu">
				<li class="nav-item">
					<a class="nav-link active" href="">Menu 1</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="">Menu 2</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="">Menu 3</a>
				</li>
			</ul>
			<div class="nav-widget">
				<div class="theme-menu">
					<button class="theme-button" type="button" aria-expanded="false">
						<div class="flex items-center">
							<span id="theme-selected"></span>
							<span class="material-symbols-rounded caretBtn">arrow_drop_down</span>
						</div>
					</button>
					<div class="theme-selector" hidden>
						<button class="theme-select" data-theme-value="light">
							Light <span class="material-symbols-outlined">light_mode</span>
						</button>
						<button class="theme-select" data-theme-value="dark">
							Dark <span class="material-symbols-outlined">dark_mode</span>
						</button>
						<button class="theme-select" data-theme-value="system">
							System <span class="material-symbols-outlined">contrast</span>
						</button>
					</div>
				</div>
				<div class="user-menu">
					<a class="user-button" href="">
						<div class="flex items-center g-1">
							<span>Log In</span>
							<div class="avatar-display">
								<span class="material-symbols-outlined">account_circle</span>
							</div>
						</div>
					</a>
				</div>
			</div>
		</div>
	</nav>
</header>