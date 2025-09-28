<?php
$conn = mysqli_connect("localhost", "root", "rootpassword", "library_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>