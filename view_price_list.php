<?php
require 'dbconfig.php';

$stmt = $pdo->query("SELECT variety_name, price_per_sack FROM rice_varieties");
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        table { width: 50%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>The Golden Grain Co. Price List</h2>

<table>
    <tr>
        <th>Rice Variety</th>
        <th>Price per Sack (PHP)</th>
    </tr>
    <?php while($row = $stmt->fetch()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['variety_name']); ?></td>
        <td><?php echo number_format($row['price_per_sack'], 2); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>