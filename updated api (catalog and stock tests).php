```php
<?php

$sprintBacklog = [
    "Product Catalogue" => 3,
    "Catalog Tests" => 2,
    "Stock Validation" => 2,
    "Stock Tests" => 2,
    "Add Product to Cart" => 3,
    "Shopping Cart" => 3,
    "Checkout" => 5,
    "VAT Calculation" => 2
];

$definitionOfDone = [
    "Catalogue works correctly",
    "Catalog tests pass",
    "Stock validation works",
    "Stock tests pass",
    "Cart works correctly",
    "Checkout works",
    "VAT is calculated correctly",
    "No major errors"
];

echo "<h2>Sprint Backlog</h2>";
foreach ($sprintBacklog as $item => $points) {
    echo "$item - $points points<br>";
}

echo "<h2>Definition of Done</h2>";
foreach ($definitionOfDone as $done) {
    echo "✓ $done<br>";
}

echo "<h3>Total Story Points: "
     . array_sum($sprintBacklog) . "</h3>";
?>
```
