<?php
require_once 'db_connect.php';

if (!isset($_SESSION['RepID'])) {
    header("Location: project1.html");
    exit();
}

$repID = $_SESSION['RepID'];

$sql = "SELECT 
            r.RepFirstName, r.RepLastName, r.RepID, r.RepPhone, r.RepEmail,
            c.ClientFirstName, c.ClientLastName, c.ClientID,
            p.ClientStreetNumber, p.ClientStreetName, p.ClientCity, p.ClientState, p.ClientZipCode, p.ClientPhone,
            m.MoveToStreetNumber, m.MoveToStreetName, m.MoveToCity, m.MoveToState, m.MoveToZipCode,
            m.TotalCost, m.MovingDate, m.TotalWeight, m.MovingID,
            s.PackingSpecifications
        FROM MovingRepresentatives r
        INNER JOIN ClientMovingInformation m ON r.RepID = m.RepID
        INNER JOIN Clients c ON m.ClientID = c.ClientID
        LEFT JOIN ClientPersonalInformation p ON c.ClientID = p.ClientID
        LEFT JOIN ClientSpecialInstructions s ON m.MovingID = s.MovingID
        WHERE r.RepID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $repID);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Moving On Up - Search Accounts</title>
  <link rel="stylesheet" href="project1.css">
</head>
<body>
  <?php renderNavbar(); ?>
  <div class="center-wrapper">
    <div class="table-container">
      <h2 class="title">Moving On Up</h2>
      <table class="results-table">
        <thead>
          <tr>
            <th>Moving Rep First Name</th>
            <th>Moving Rep Last Name</th>
            <th>Moving Rep ID</th>
            <th>Moving Rep Phone</th>
            <th>Moving Rep Email</th>
            <th>Client First Name</th>
            <th>Client Last Name</th>
            <th>Client ID</th>
            <th>Client Street Number</th>
            <th>Client Street Name</th>
            <th>Client City</th>
            <th>Client State</th>
            <th>Client Zip Code</th>
            <th>Client Phone</th>
            <th>New Street Number</th>
            <th>New Street Name</th>
            <th>New City</th>
            <th>New State</th>
            <th>New Zip Code</th>
            <th>Weight</th>
            <th>Cost</th>
            <th>Date</th>
            <th>Instructions</th>
            <th>Moving ID</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['RepFirstName']) ?></td>
            <td><?= htmlspecialchars($row['RepLastName']) ?></td>
            <td><?= htmlspecialchars($row['RepID']) ?></td>
            <td><?= htmlspecialchars($row['RepPhone']) ?></td>
            <td><?= htmlspecialchars($row['RepEmail']) ?></td>
            <td><?= htmlspecialchars($row['ClientFirstName']) ?></td>
            <td><?= htmlspecialchars($row['ClientLastName']) ?></td>
            <td><?= htmlspecialchars($row['ClientID']) ?></td>
            <td><?= htmlspecialchars($row['ClientStreetNumber'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ClientStreetName'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ClientCity'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ClientState'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ClientZipCode'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['ClientPhone'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['MoveToStreetNumber']) ?></td>
            <td><?= htmlspecialchars($row['MoveToStreetName']) ?></td>
            <td><?= htmlspecialchars($row['MoveToCity']) ?></td>
            <td><?= htmlspecialchars($row['MoveToState']) ?></td>
            <td><?= htmlspecialchars($row['MoveToZipCode']) ?></td>
            <td><?= htmlspecialchars($row['TotalWeight']) ?></td>
            <td><?= htmlspecialchars($row['TotalCost']) ?></td>
            <td><?= htmlspecialchars($row['MovingDate']) ?></td>
            <td><?= htmlspecialchars($row['PackingSpecifications'] ?? 'None') ?></td>
            <td><?= htmlspecialchars($row['MovingID']) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>