<?php
require 'dbconfig.php';

$sql = "SELECT 
            rv.variety_name, 
            s.supplier_name, 
            i.stock_quantity 
        FROM rice_varieties rv
        JOIN suppliers s ON rv.supplier_id = s.id
        JOIN inventory i ON rv.id = i.variety_id";

$stmt = $pdo->query($sql);

echo "<pre>";
print_r($stmt->fetchAll());
echo "</pre>";
?>