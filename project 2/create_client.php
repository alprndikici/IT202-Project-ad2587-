<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) {
    header("Location: project1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cFirst = trim($_POST['clientFirstName'] ?? '');
    $cLast  = trim($_POST['clientLastName'] ?? '');
    $cID    = intval(trim($_POST['clientID'] ?? '0'));
    $repID  = intval($_SESSION['RepID']);

    
    $chk =$conn->prepare("SELECT ClientID FROM Clients WHERE ClientID = ?");
    $chk->bind_param("i", $cID);$chk->execute();
    $chkRes =$chk->get_result();

    if ($chkRes && $chkRes->num_rows > 0) {$existsMsg = "Client Already Has an Account";
        echo "<script>
            alert(" . json_encode($existsMsg) . ");
            window.location.href = 'create_client.php';
        </script>";
        $chk->close();
        exit();
    }
    $chk->close();

    
    $ins =$conn->prepare("INSERT INTO Clients (ClientID, ClientFirstName, ClientLastName, RepID) VALUES (?, ?, ?, ?)");
    $ins->bind_param("issi", $cID,$cFirst, $cLast,$repID);

    if ($ins->execute()) {
        $_SESSION['NewClientID'] =$cID;
        $_SESSION['VerifiedClientID'] =$cID;
        $createdMsg = "Client Account Created. You will be redirected to a form to enter the Personal Information for the Client.";
        echo "<script>
            alert(" . json_encode($createdMsg) . ");
            window.location.href = 'client_info.php';
        </script>";
        $ins->close();
        exit();
    } else {
        $errMsg = "Error creating client account: " . $conn->error;
        echo "<script>
            alert(" . json_encode($errMsg) . ");
            window.location.href = 'create_client.php';
        </script>";
        $ins->close();
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Create An Account</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Create An Account</h2>
      <form id="createClientForm" method="POST" action="create_client.php">
        <div class="form-group">
          <label for="clientFirstName">Client's First Name:</label>
          <div class="field-wrap">
            <input type="text" id="clientFirstName" name="clientFirstName" placeholder="Example: John">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label for="clientLastName">Client's Last Name:</label>
          <div class="field-wrap">
            <input type="text" id="clientLastName" name="clientLastName" placeholder="Example: Doe">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label for="clientID">Client's ID Number:</label>
          <div class="field-wrap">
            <input type="text" id="clientID" name="clientID" placeholder="Example: 4982">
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
    document.getElementById("createClientForm").addEventListener("submit", function(e) {
      const nameRegex = /^[A-Za-z]+([ '-][A-Za-z]+)*$/;
      const f = document.getElementById("clientFirstName").value.trim();
      const l = document.getElementById("clientLastName").value.trim();
      const id = document.getElementById("clientID").value.trim();

      if (!nameRegex.test(f)) {
        alert("Client's First Name must contain only valid letters. Please re-enter.");
        e.preventDefault();
        return;
      }
      if (!nameRegex.test(l)) {
        alert("Client's Last Name must contain only valid letters. Please re-enter.");
        e.preventDefault();
        return;
      }
      if (!/^\d+$/.test(id)) {
        alert("Client's ID Number must contain only numbers. Please re-enter.");
        e.preventDefault();
        return;
      }
    });