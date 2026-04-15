<?php
include 'config.php';
$sql = "ALTER TABLE items ADD COLUMN item_date DATETIME NULL AFTER location";
if (mysqli_query($conn, $sql)) {
    echo "Column 'item_date' added successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
