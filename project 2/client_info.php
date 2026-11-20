<?php
require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) { header("Location: project1.html"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $clientID   = $_SESSION['NewClientID'] ?? trim($_POST['clientID'] ?? '');
    $streetNum  = trim($_POST['streetNum'] ?? '');
    $streetName = trim($_POST['streetName'] ?? '');
    $city       = trim($_POST['city'] ?? '');
    $state      = trim($_POST['state'] ?? '');
    $zip        = trim($_POST['zip'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');

    $ins = $conn->prepare("INSERT INTO ClientPersonalInformation (ClientID, ClientStreetNumber, ClientStreetName, ClientCity, ClientState, ClientZipCode, ClientPhone) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $ins->bind_param("issssss", $clientID, $streetNum, $streetName, $city, $state, $zip, $phone);
    if ($ins->execute()) {
        echo "<script>
            alert('Client Information Record Created.');
            window.location.href = 'client_info.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Create Client Information Record Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Create Client Information Record Form</h2>
      <form id="clientInfoForm" method="POST" action="client_info.php">
        <div class="form-group"><label>Client Street Number:</label><div class="field-wrap"><input type="text" id="streetNum" name="streetNum" placeholder="1600"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Client Street Name:</label><div class="field-wrap"><input type="text" id="streetName" name="streetName" placeholder="Main Street"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Client City:</label><div class="field-wrap"><input type="text" id="city" name="city" placeholder="Newark"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Client State:</label><div class="field-wrap"><input type="text" id="state" name="state" placeholder="NJ"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Client Zip Code:</label><div class="field-wrap"><input type="text" id="zip" name="zip" placeholder="07102"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Client Phone Number:</label><div class="field-wrap"><input type="text" id="phone" name="phone" placeholder="555-555-5555"><span class="badge">REQUIRED</span></div></div>
        <div class="action-footer" style="justify-content: flex-end;">
          <div class="buttons-wrap"><button type="submit">Submit</button></div>
        </div>
      </form>
    </div>
  </div>
  <script>
    document.getElementById("clientInfoForm").addEventListener("submit", function(e) {
      const sNum = document.getElementById("streetNum").value.trim();
      const sName = document.getElementById("streetName").value.trim();
      const city = document.getElementById("city").value.trim();
      const state = document.getElementById("state").value.trim();
      const zip = document.getElementById("zip").value.trim();
      const phone = document.getElementById("phone").value.trim();

      if (!/^\d+$/.test(sNum) || !sName || !/^[A-Za-z\s]+$/.test(city) || !/^[A-Za-z\s]{2,20}$/.test(state) || !/^\d{4,5}$/.test(zip) || !/^\d{3}[- ]\d{3}[- ]\d{4}$/.test(phone)) {
        alert("Invalid personal information. Please check Street Number, City, State, 5-digit Zip Code, and 10-digit Phone Number (e.g., 555-555-5555).");
        e.preventDefault();
      }
    });
  </script>
</body>
</html>