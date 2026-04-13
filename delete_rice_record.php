<?php
require 'dbconfig.php';

// Note: Ensure child records in inventory are handled first if FK constraints exist
$idToDelete = 4; // Example ID for 'Good Hope'

$sql = "DELETE FROM rice_varieties WHERE id = ?";
$stmt = $pdo->prepare($sql);

if($stmt->execute([$idToDelete])) {
    echo "Record deleted successfully.";
}
?>