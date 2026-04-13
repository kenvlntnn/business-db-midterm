<?php
require 'dbconfig.php';

// Fetching a single specific variety
$id = 1;
$stmt = $pdo->prepare("SELECT * FROM rice_varieties WHERE id = ?");
$stmt->execute([$id]);
$variety = $stmt->fetch();

echo "<pre>";
print_r($variety);
echo "</pre>";
?>