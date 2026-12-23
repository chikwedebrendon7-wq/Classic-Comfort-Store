<?php
declare(strict_types=1);

$sprintBacklog = [
    'Product catalogue' => 3,
    'Search and filter products' => 3,
    'Add product to cart' => 3,
    'Stock validation' => 3,
    'Shopping cart display' => 2,
    'Update cart quantity' => 2,
    'Remove cart item' => 1,
    'Calculate cart total' => 2,
    'Calculate VAT' => 2,
    'Checkout and create order' => 5,
];

$definitionOfDone = [
    'Acceptance criteria agreed by the Product Owner',
    'PHP code completed and reviewed through a pull request',
    'Input validation and stock validation work on the server',
    'Cart calculations and VAT are correct',
    'Checkout rejects an empty or invalid cart',
    'Relevant tests or demonstration checks pass',
    'Scrum artifact and contribution record are updated',
    'Product Owner accepts the increment at Sprint Review',
];
?>
<!doctype html>
<html lang="en">
<head><meta charset="UTF-8"><title>Classic Comfort Initial Sprint Backlog</title></head>
<body>
    <h1>Classic Comfort Initial Sprint Backlog</h1>
    <h2>Sprint Backlog</h2>
    <ul>
        <?php foreach ($sprintBacklog as $item => $points): ?>
            <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?> - <?= $points ?> story points</li>
        <?php endforeach; ?>
    </ul>
    <h2>Definition of Done</h2>
    <ul>
        <?php foreach ($definitionOfDone as $item): ?>
            <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Total story points: <?= array_sum($sprintBacklog) ?></p>
</body>
</html>
