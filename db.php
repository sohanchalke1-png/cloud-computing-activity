<?php
$conn = mysqli_connect("localhost", "root", "" , "life_saverhub");


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>