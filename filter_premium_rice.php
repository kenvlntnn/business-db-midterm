<?php
require 'dbconfig.php';

// Filter for rice priced above 1120
$minPrice = 1120;
$sql = "SELECT rv.variety_name, rv.price_per_sack, s.supplier_name 
        FROM rice_varieties rv
        JOIN suppliers s ON rv.supplier_id = s.id
        WHERE rv.price_per_sack > :price";

$stmt = $pdo->prepare($sql);
$stmt->execute(['price' => $minPrice]);

echo "<pre>";
print_r($stmt->fetchAll());
echo "</pre>";
?>