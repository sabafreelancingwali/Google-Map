<?php
include 'db.php';
echo "Connected successfully! If you see this, DB is working.<br>";
// Quick test query
$result = $conn->query("SHOW TABLES");
if ($result->num_rows > 0) {
    echo "Tables exist: " . $result->num_rows . " tables found.";
} else {
    echo "No tables? Run create_tables.sql in phpMyAdmin.";
}
$conn->close();
?>