<?php
session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "smart_ecommerce"
);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>


