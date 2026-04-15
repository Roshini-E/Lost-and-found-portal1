<?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn, "UPDATE items SET status='Resolved' WHERE id=$id");

header("Location: index.php");
?>