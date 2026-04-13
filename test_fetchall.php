<?php
require 'dbconfig.php';

$stmt = $pdo->query("SELECT * FROM rice_varieties");
$varieties = $stmt->fetchAll();

echo "<pre>";
print_r($varieties);
echo "</pre>";
?>