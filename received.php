<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check ownership and existance
$check = mysqli_query($conn, "SELECT id FROM items WHERE id='$id' AND user_id='$user_id'");
if (mysqli_num_rows($check) > 0) {
    mysqli_query($conn, "UPDATE items SET status='Returned' WHERE id='$id'");
}

header("Location: index.php");
exit();
?>
