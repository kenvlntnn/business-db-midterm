<?php
require 'dbconfig.php';

$newPrice = 1180.00;
$targetVariety = 'Fuji';

$sql = "UPDATE rice_varieties SET price_per_sack = :price WHERE variety_name = :name";
$stmt = $pdo->prepare($sql);

if($stmt->execute(['price' => $newPrice, 'name' => $targetVariety])) {
    echo "Price updated for $targetVariety.";
}
?>