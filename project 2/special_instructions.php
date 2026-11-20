<?php
require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) { header("Location: project1.html"); exit(); }

$prefillMovingID = $_GET['movingID'] ?? ($_SESSION['LastMovingID'] ?? '');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $movingID = trim($_POST['movingID'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');

    // 1. Check if Moving Event exist
    $stmt = $conn->prepare("SELECT * FROM ClientMovingInformation WHERE MovingID = ?");
    $stmt->bind_param("i", $movingID);
    $stmt->execute();
    $moveRes = $stmt->get_result();

    if ($moveRow = $moveRes->fetch_assoc()) {
        // 2. Check if Special Instructions already exist
        $chkInst = $conn->prepare("SELECT * FROM ClientSpecialInstructions WHERE MovingID = ?");
        $chkInst->bind_param("i", $movingID);
        $chkInst->execute();
        if ($chkInst->get_result()->num_rows > 0) {
            echo "<script>
                alert('SPECIAL INSTRUCTIONS ALREADY EXIST. YOU WILL BE RE-ROUTED TO UPDATE PAGE');
                window.location.href = 'update_instructions.php?movingID=$movingID';
            </script>";
            exit();
        }

        // 3. Add Special Instructions
        $clientID = $moveRow['ClientID'];
        $repID    = $moveRow['RepID'];
        $ins = $conn->prepare("INSERT INTO ClientSpecialInstructions (MovingID, ClientID, RepID, PackingSpecifications) VALUES (?, ?, ?, ?)");
        $ins->bind_param("iiis", $movingID, $clientID, $repID, $instructions);
        if ($ins->execute()) {
            echo "<script>
                alert('Special Instructions were added to your Moving Event.');
                window.location.href = 'special_instructions.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('MOVING INFORMATION CANNOT BE FOUND. RECHECK DATA ENTERED OTHERWISE YOU NEED TO MAKE SURE THE CLIENT HAS BOOK AN EVENT.');
            window.location.href = 'special_instructions.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Request Special Instructions Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Request Special Instructions Form</h2>
      <form id="specialInstForm" method="POST" action="special_instructions.php">
        <div class="form-group">
          <label>Client's Moving ID:</label>
          <div class="field-wrap">
            <input type="text" id="movingID" name="movingID" value="<?= htmlspecialchars($prefillMovingID) ?>" placeholder="Example: 5001">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label>Special Instructions:</label>
          <div class="field-wrap">
            <input type="text" id="instructions" name="instructions" placeholder="Example: Extra Bubble wrap">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="action-footer" style="justify-content: flex-end;">
          <div class="buttons-wrap"><button type="submit">Submit</button></div>
        </div>
      </form>
    </div>
  </div>
  <script>
    document.getElementById("specialInstForm").addEventListener("submit", function(e) {
      const mID = document.getElementById("movingID").value.trim();
      const inst = document.getElementById("instructions").value.trim();
      if (!/^\d+$/.test(mID) || inst.length < 3) {
        alert("Invalid data entered. Please provide a valid numeric Moving ID and Special Instructions.");
        e.preventDefault();
        return;
      }
      if (!confirm("You are about to REQUEST Special Instructions for your Client. Are you sure you want to do so?")) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>