<?php
require_once 'db_connect.php';
if (!isset($_SESSION['RepID'])) { header("Location: project1.html"); exit(); }

$prefillMovingID = $_GET['movingID'] ?? ($_SESSION['LastMovingID'] ?? '');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $movingID = trim($_POST['movingID'] ?? '');
    $newInst  = trim($_POST['updateInstructions'] ?? '');

    $stmt = $conn->prepare("SELECT * FROM ClientMovingInformation WHERE MovingID = ?");
    $stmt->bind_param("i", $movingID);
    $stmt->execute();
    $moveRes = $stmt->get_result();

    if ($moveRow = $moveRes->fetch_assoc()) {
        $chk = $conn->prepare("SELECT * FROM ClientSpecialInstructions WHERE MovingID = ?");
        $chk->bind_param("i", $movingID);
        $chk->execute();
        $instRes = $chk->get_result();

        if ($instRes->num_rows > 0) {
            $upd = $conn->prepare("UPDATE ClientSpecialInstructions SET PackingSpecifications = ? WHERE MovingID = ?");
            $upd->bind_param("si", $newInst, $movingID);
            $upd->execute();
        } else {
            $cID = $moveRow['ClientID'];
            $rID = $moveRow['RepID'];
            $ins = $conn->prepare("INSERT INTO ClientSpecialInstructions (MovingID, ClientID, RepID, PackingSpecifications) VALUES (?, ?, ?, ?)");
            $ins->bind_param("iiis", $movingID, $cID, $rID, $newInst);
            $ins->execute();
        }

        echo "<script>
            alert('Client Addition Services Updated.');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('MOVING INFORMATION CANNOT BE FOUND. Please re-enter the data.');
            window.location.href = 'update_instructions.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Update Special Instructions Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Update Special Instructions Form</h2>
      <form id="updateInstForm" method="POST" action="update_instructions.php">
        <div class="form-group">
          <label>Client's Moving ID:</label>
          <div class="field-wrap">
            <input type="text" id="movingID" name="movingID" value="<?= htmlspecialchars($prefillMovingID) ?>" placeholder="Example: 5001">
            <span class="badge">REQUIRED</span>
          </div>
        </div>
        <div class="form-group">
          <label>Update Special Instructions Needed:</label>
          <div class="field-wrap">
            <input type="text" id="updateInstructions" name="updateInstructions" placeholder="Example: Extra Bubble Wrap and Boxes">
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
    document.getElementById("updateInstForm").addEventListener("submit", function(e) {
      const mID = document.getElementById("movingID").value.trim();
      const inst = document.getElementById("updateInstructions").value.trim();
      if (!/^\d+$/.test(mID) || inst.length < 3) {
        alert("Invalid data entered. Please check the Moving ID and Special Instructions.");
        e.preventDefault();
        return;
      }
      if (!confirm("You are about to UPDATE the Special Instructions of the Client. Are you sure you want to do so?")) {
        e.preventDefault();
      }
    });
  </script>
</body>
</html>