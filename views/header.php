<?php
$base = '/public/';
$current = basename($_SERVER['SCRIPT_NAME']);
$links = [
	'mainlist.php'        => 'Main List',
	'unlimitedlist.php'   => 'Unlimited List',
	'leaderboard.php'     => 'Leaderboard',
	'roulette.php'        => 'LA ROULETTE',
];
?>
<style>

	html,
	body {
		margin: 0;
		padding: 0;
	}

	.header {
		background-color: #283593;
		height: 64px;
	}

	.header-inner {
		display: grid;
		grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
		align-items: stretch;
		height: 100%;
		padding: 0 1rem;
	}

	.brand {
		justify-self: start;
		display: flex;
		align-items: center;
		color: #fff;
		font-size: 1.5rem;
		font-weight: 700;
		text-decoration: none;
		white-space: nowrap;
	}

	.nav {
		display: flex;
		align-items: stretch;
	}

	.nav a {
		position: relative;
		display: flex;
		align-items: center;
		padding: 0 1rem;
		color: #fff;
		font-size: 1rem;
		font-weight: 500;
		text-decoration: none;
		transition: background-color 0.15s;
	}

	.nav a::before {
		content: '';
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 3px;
		background-color: rgba(255, 255, 255, 0.7);
		transform: scaleX(0);
		transition: transform 0.15s ease;
	}

	.nav a:not(.active):hover::before,
	.nav a:not(.active):focus-visible::before {
		transform: scaleX(1);
	}

	.nav a:hover {
		color: rgba(255, 255, 255, 0.7);
		transition: 0.15s ease;
	}

	.nav a.active::after {
		content: '';
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 3px;
		background-color: #fff;
	}

	.actions {
		justify-self: end;
		display: flex;
		align-items: center;
		gap: 1rem;
	}

	.icon-btn {
		display: flex;
		align-items: center;
		padding: 0;
		border: 0;
		background: none;
		color: #fff;
		cursor: pointer;
	}

	.actions img {
		display: block;
		width: 32px;
		height: 32px;
	}
</style>

<header class="header">
	<div class="header-inner">
		<h1 class="brand">The French MML</h1>

		<nav class="nav">
			<?php foreach ($links as $page => $label): ?>
				<a href="<?= $base . $page ?>"<?= $current === $page ? ' class="active"' : '' ?>><?= $label ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="actions">
			<button class="icon-btn" type="button" aria-label="Changer de thème">
			</button>
			<a href="https://discord.gg/zpvhkVzVPB" aria-label="Discord">
				<img src="<?= $base ?>/assets/discord.png" alt="Discord" />
			</a>
		</div>
	</div>
</header>