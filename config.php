<?php
session_start();

$conn = mysqli_connect("localhost", "root", "root", "lost_found_db");

if (!$conn) {
    die("Connection failed");
}
?>