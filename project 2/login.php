<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName   = trim($_POST['repFirstName'] ?? '');
    $lastName    = trim($_POST['repLastName'] ?? '');
    $password    = $_POST['repPassword'] ?? '';
    $repID       = trim($_POST['repID'] ?? '');
    $repPhone    = preg_replace('/\s+/', ' ', trim($_POST['repPhone'] ?? ''));
    $repEmail    = trim($_POST['repEmail'] ?? '');
    $emailCheck  = isset($_POST['emailConfirmCheck']);
    $transaction = $_POST['repTransaction'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM MovingRepresentatives WHERE RepID = ? AND LOWER(RepFirstName) = LOWER(?) AND LOWER(RepLastName) = LOWER(?) AND RepPassword = ?");
    $stmt->bind_param("isss", $repID, $firstName, $lastName, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $dbPhone = preg_replace('/\s+/', ' ', trim($row['RepPhone']));
        $phoneMatch = (strcasecmp($dbPhone, $repPhone) === 0);
        $emailMatch = true;

        if ($emailCheck) {
            $emailMatch = (strcasecmp(trim($row['RepEmail']), $repEmail) === 0);
        }

        if ($phoneMatch && $emailMatch) {
            $_SESSION['RepID']        = $row['RepID'];
            $_SESSION['RepFirstName'] = $row['RepFirstName'];
            $_SESSION['RepLastName']  = $row['RepLastName'];

            switch ($transaction) {
                case "Search A Moving Representative's Accounts":
                    header("Location: search_accounts.php");
                    break;
                case "Book a Client's Moving Event":
                    header("Location: verify_client.php");
                    break;
                case "Cancel A Client's Moving Event":
                    header("Location: cancel_event.php");
                    break;
                case "Special Instructions for the Move":
                    header("Location: special_instructions.php");
                    break;
                case "Update Special Instructions for Move":
                    header("Location: update_instructions.php");
                    break;
                case "Create A New Client Account":
                    header("Location: create_client.php");
                    break;
                default:
                    header("Location: search_accounts.php");
            }
            exit();
        }
    }

    echo "<script>
        alert('An account for Moving Representative " . addslashes($firstName . " " . $lastName) . " cannot be found. Please check your credentials.');
        window.location.href = 'project1.html';
    </script>";
    exit();
}
?>