<?php
declare(strict_types=1);

$products = require __DIR__ . '/products.php';
$backlog = require __DIR__ . '/backlog.php';
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Classic Comfort | Scrum project</title>
	<style>
		body { color: #24302a; font-family: Georgia, serif; line-height: 1.5; margin: 0 auto; max-width: 1000px; padding: 2rem; }
		header { border-bottom: 2px solid #24302a; margin-bottom: 2rem; }
		h1 { font-size: 2.5rem; margin-bottom: .25rem; }
		h2 { margin-top: 2rem; }
		.summary, .grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
		.summary article, .grid article { border: 1px solid #ccd4cc; padding: 1rem; }
		.summary strong { display: block; font-size: 1.8rem; }
		table { border-collapse: collapse; width: 100%; }
		th, td { border-bottom: 1px solid #ccd4cc; padding: .7rem; text-align: left; }
		.status { color: #52735c; font-weight: bold; }
	</style>
</head>
<body>
	<header>
		<p>Agile Development with Scrum | BSc. Comp 221</p>
		<h1>Classic Comfort</h1>
		<p>PHP e-commerce project foundation and Scrum delivery dashboard.</p>
	</header>

	<section class="summary" aria-label="Project summary">
		<article><strong><?= count($products) ?></strong>catalogue products</article>
		<article><strong><?= count($backlog) ?></strong>backlog items</article>
		<article><strong>PHP</strong>implementation language</article>
		<article><strong class="status">In progress</strong>delivery status</article>
	</section>

	<h2>Product catalogue foundation</h2>
	<div class="grid">
		<?php foreach ($products as $product): ?>
			<article>
				<strong><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></strong>
				<div><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></div>
				<div>$<?= number_format($product['price'], 2) ?></div>
				<small>Stock: <?= (int) $product['stock'] ?></small>
			</article>
		<?php endforeach; ?>
	</div>

	<h2>Current sprint focus</h2>
	<table>
		<thead><tr><th>Backlog item</th><th>Story points</th><th>State</th></tr></thead>
		<tbody>
			<?php foreach (array_slice($backlog, 0, 10) as $item): ?>
				<tr><td><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></td><td><?= (int) $item['points'] ?></td><td><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<p><a href="README.md">Read the project documentation</a> | <a href="api.php">Inspect the PHP API response</a></p>
</body>
</html>