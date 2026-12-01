<?php
$hostname = "sql1.njit.edu";
$username = "ad2587";
$password = "ZHpswv%G>FZ1|9bOL_=C";
$project  = "ad2587";  

$conn = new mysqli($hostname, $username, $password, $project);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>