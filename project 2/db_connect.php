<?php
session_start();

$servername = "sql1.njit.edu"; 
$username   = "ad2587";     
$password   = "ZHpswv%G>FZ1|9bOL_=C";
$dbname     = "ad2587";       

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function renderNavbar() {
    echo '
    <nav class="top-navbar">
      <a href="project1.html" class="home-link">Home</a>
      <a href="search_accounts.php">Search A Moving Representative\'s Account</a>
      <a href="verify_client.php">Book a Client\'s Moving Event</a>
      <a href="cancel_event.php">Cancel a Client\'s Moving Event</a>
      <a href="special_instructions.php">Special Moving Instructions</a>
      <a href="update_instructions.php">Update Special Moving Instructions</a>
      <a href="create_client.php">Create A New Client\'s Account</a>
    </nav>';
}
?>