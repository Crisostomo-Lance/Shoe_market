<?php
$conn = new mysqli("localhost", "root", "", "myd");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
