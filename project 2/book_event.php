<?php
require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) { header("Location: project1.html"); exit(); }
if (!isset($_SESSION['VerifiedClientID'])) { header("Location: verify_client.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $clientID   = $_SESSION['VerifiedClientID'];
    $repID      = $_SESSION['RepID'];
    $movingDate = trim($_POST['movingDate']);
    $streetNum  = trim($_POST['streetNum']);
    $streetName = trim($_POST['streetName']);
    $city       = trim($_POST['city']);
    $state      = trim($_POST['state']);
    $zip        = trim($_POST['zip']);
    $weight     = intval($_POST['weight']);
    $miles      = intval($_POST['miles']);
    $cost       = floatval($_POST['cost']);

    // Generate a unique MovingID
    do {
        $movingID = rand(100, 9999);
        $chk = $conn->query("SELECT MovingID FROM ClientMovingInformation WHERE MovingID = $movingID");
    } while ($chk && $chk->num_rows > 0);

    $stmt = $conn->prepare("INSERT INTO ClientMovingInformation (MovingID, ClientID, RepID, MoveToStreetNumber, MoveToStreetName, MoveToCity, MoveToState, MoveToZipCode, MovingDate, TotalWeight, MilesForMove, TotalCost) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiissssssiid", $movingID, $clientID, $repID, $streetNum, $streetName, $city, $state, $zip, $movingDate, $weight, $miles, $cost);

    if ($stmt->execute()) {
        $_SESSION['LastMovingID'] = $movingID;
        echo "<script>
            alert('Moving Event Booked. Your Moving ID is : $movingID');
            if (confirm('Would you like to give Moving Instructions?')) {
                window.location.href = 'special_instructions.php?movingID=$movingID';
            } else {
                window.location.href = 'book_event.php';
            }
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Book A Moving Event Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Book A Moving Event Form</h2>
      <form id="bookEventForm" method="POST" action="book_event.php">
        <div class="form-group"><label>Date of Moving Event:</label><div class="field-wrap"><input type="text" id="movingDate" name="movingDate" placeholder="Example: 10/01/26"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Street Number:</label><div class="field-wrap"><input type="text" id="streetNum" name="streetNum" placeholder="Example: 9"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Street Name:</label><div class="field-wrap"><input type="text" id="streetName" name="streetName" placeholder="Example: Maple Road"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery City:</label><div class="field-wrap"><input type="text" id="city" name="city" placeholder="Example: Maplewood"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery State:</label><div class="field-wrap"><input type="text" id="state" name="state" placeholder="Example: NJ"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Zip Code:</label><div class="field-wrap"><input type="text" id="zip" name="zip" placeholder="Example: 07040"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Weight:</label><div class="field-wrap"><input type="text" id="weight" name="weight" placeholder="Example: 2500"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Miles:</label><div class="field-wrap"><input type="text" id="miles" name="miles" placeholder="Example: 35"><span class="badge">REQUIRED</span></div></div>
        <div class="form-group"><label>Delivery Cost:</label><div class="field-wrap"><input type="text" id="cost" name="cost" placeholder="Example: 3500"><span class="badge">REQUIRED</span></div></div>
        <div class="action-footer" style="justify-content: flex-end;">
          <div class="buttons-wrap"><button type="submit">Submit</button></div>
        </div>
      </form>
    </div>
  </div>
  <script>
    document.getElementById("bookEventForm").addEventListener("submit", function(e) {
      const date = document.getElementById("movingDate").value.trim();
      const sNum = document.getElementById("streetNum").value.trim();
      const sName = document.getElementById("streetName").value.trim();
      const city = document.getElementById("city").value.trim();
      const state = document.getElementById("state").value.trim();
      const zip = document.getElementById("zip").value.trim();
      const weight = document.getElementById("weight").value.trim();
      const miles = document.getElementById("miles").value.trim();
      const cost = document.getElementById("cost").value.trim();

      if (!date || !/^\d+$/.test(sNum) || !sName || !/^[A-Za-z\s]+$/.test(city) || !/^[A-Za-z\s]{2,20}$/.test(state) || !/^\d{4,5}$/.test(zip) || !/^\d+$/.test(weight) || !/^\d+$/.test(miles) || !/^\d+(\.\d{1,2})?$/.test(cost)) {
        alert("Invalid input detected. Please check all fields and correct before proceeding.");
        e.preventDefault();
        return;
      }
      if (!confirm("You are about to REQUEST a Moving Event. Are you sure you want to do so?")) {
        e.preventDefault();
        window.location.href = "book_event.php";
      }
    });
  </script>
</body>
</html>