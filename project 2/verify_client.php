<?php
require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) { header("Location: project1.html"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cFirst = trim($_POST['clientFirstName'] ?? '');
    $cLast  = trim($_POST['clientLastName'] ?? '');
    $cID    = trim($_POST['clientID'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM Clients WHERE ClientID = ? AND LOWER(ClientFirstName) = LOWER(?) AND LOWER(ClientLastName) = LOWER(?)");
    $stmt->bind_param("iss", $cID, $cFirst, $cLast);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $_SESSION['VerifiedClientID'] = $row['ClientID'];
        header("Location: book_event.php");
        exit();
    } else {
        echo "<script>
            if (confirm('CLIENT CANNOT BE FOUND. WOULD YOU LIKE TO RE-ENTER THE DATA? CHOOSE OK TO RE-ENTER THE DATA OR CANCEL TO BE REDIRECTED CREATE AN ACCOUNT FOR CLIENT.')) {
                window.location.href = 'verify_client.php';
            } else {
                window.location.href = 'create_client.php';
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
  <title>Moving On Up: Verify Client Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Verify Client Form</h2>
      <form id="verifyClientForm" method="POST" action="verify_client.php">
        <div class="form-group">
          <label>Client's First Name:</label>
          <div class="field-wrap">
            <input type="text" id="clientFirstName" name="clientFirstName" placeholder="Example: Steve">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label>Client's Last Name:</label>
          <div class="field-wrap">
            <input type="text" id="clientLastName" name="clientLastName" placeholder="Example: Smith">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label>Client's ID Number:</label>
          <div class="field-wrap">
            <input type="text" id="clientID" name="clientID" placeholder="Example: 2001">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="action-footer" style="justify-content: flex-end;">
          <div class="buttons-wrap">
            <button type="submit">Submit</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <script>
    document.getElementById("verifyClientForm").addEventListener("submit", function(e) {
      const nameRegex = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;
      const idRegex = /^[0-9]+$/;
      const f = document.getElementById("clientFirstName").value.trim();
      const l = document.getElementById("clientLastName").value.trim();
      const id = document.getElementById("clientID").value.trim();
      if (!nameRegex.test(f)) { alert("Invalid Client First Name."); e.preventDefault(); return; }
      if (!nameRegex.test(l)) { alert("Invalid Client Last Name."); e.preventDefault(); return; }
      if (!idRegex.test(id))  { alert("Invalid Client ID Number."); e.preventDefault(); return; }
    });
  </script>
</body>
</html>