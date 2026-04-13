<?php
require 'dbconfig.php';

$newVariety = 'Good Hope';
$supplierId = 1;
$price = 1050.00;

$sql = "INSERT INTO rice_varieties (variety_name, supplier_id, price_per_sack) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);

if($stmt->execute([$newVariety, $supplierId, $price])) {
    echo "Successfully added $newVariety to the catalog.";
}
?>