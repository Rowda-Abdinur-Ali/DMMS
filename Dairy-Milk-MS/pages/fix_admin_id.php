<?php
include 'dbconnect.php';

$query = "ALTER TABLE Admin MODIFY id INT(11) NOT NULL AUTO_INCREMENT";

if (mysqli_query($conn, $query)) {
    echo "✅ Column 'id' in Admin table is now AUTO_INCREMENT.";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}
?>