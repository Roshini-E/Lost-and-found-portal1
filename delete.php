<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Only delete own item
$sql = "DELETE FROM items WHERE id='$id' AND user_id='".$_SESSION['user_id']."'";
mysqli_query($conn, $sql);

header("Location: index.php");
?>