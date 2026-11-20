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
    $movingID  = intval(trim($_POST['movingID'] ?? '0'));
    $confirmed = $_POST['confirmed'] ?? '0';

    $stmt = $conn->prepare("SELECT MovingID, ClientID, RepID FROM ClientMovingInformation WHERE MovingID = ?");
    $stmt->bind_param("i", $movingID);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $clientID = intval($row['ClientID']);
        $repID    = intval($row['RepID']);

        if ($confirmed === '1') {
            $delInst = $conn->prepare("DELETE FROM ClientSpecialInstructions WHERE MovingID = ?");
            if ($delInst) {
                $delInst->bind_param("i", $movingID);
                $delInst->execute();
                $delInst->close();
            }

            $delMove = $conn->prepare("DELETE FROM ClientMovingInformation WHERE MovingID = ?");
            if ($delMove) {
                $delMove->bind_param("i", $movingID);
                $delMove->execute();
                $delMove->close();
            }

            $msg = "Moving Event and Requested Instructions are Cancelled for Client ID: " . $clientID . " whose Moving Representative is: " . $repID . " and whose MovingID is : " . $movingID;
            echo "<script>
                alert(" . json_encode($msg) . ");
                window.location.href = 'cancel_event.php';
            </script>";
            $stmt->close();
            exit();
        } else {
            $confirmMsg = "You are about to CANCEL this moving event. Canceling this moving event will also cancel any special instructions associated with the moving event. Are you sure you want to do so?";
            echo "<script>
                if (confirm(" . json_encode($confirmMsg) . ")) {
                    const f = document.createElement('form');
                    f.method = 'POST';
                    f.action = 'cancel_event.php';

                    const i1 = document.createElement('input');
                    i1.type = 'hidden';
                    i1.name = 'movingID';
                    i1.value = " . json_encode((string)$movingID) . ";

                    const i2 = document.createElement('input');
                    i2.type = 'hidden';
                    i2.name = 'confirmed';
                    i2.value = '1';

                    f.appendChild(i1);
                    f.appendChild(i2);
                    document.body.appendChild(f);
                    f.submit();
                } else {
                    window.location.href = 'cancel_event.php';
                }
            </script>";
            $stmt->close();
            exit();
        }
    } else {
        $notFoundMsg = "Moving ID Does not Exist for the Client. Please Check and Re-enter Moving ID.";
        echo "<script>
            alert(" . json_encode($notFoundMsg) . ");
            window.location.href = 'cancel_event.php';
        </script>";
        $stmt->close();
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up: Cancel A Moving Event Form</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="form-container">
      <h2 class="title">Moving On Up: Cancel A Moving Event Form</h2>
      <form id="cancelForm" method="POST" action="cancel_event.php">
        <div class="form-group">
          <label>Client's Moving ID:</label>
          <div class="field-wrap">
            <input type="text" id="movingID" name="movingID" placeholder="Example: 5001">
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
    document.getElementById("cancelForm").addEventListener("submit", function(e) {
      const mID = document.getElementById("movingID").value.trim();
      if (!/^\d+$/.test(mID)) {
        alert("Please enter a valid numeric Moving ID.");
        e.preventDefault();
      }
    });
  </script>
</body>
</html>