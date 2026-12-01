<?php
require_once 'db.php';

if (isset($_GET['name'])) {
    $name = trim($_GET['name']);

    $stmt = $conn->prepare("SELECT CHAT_CONTENT FROM chat_table WHERE NAME = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->bind_result($chat_content);

    if ($stmt->fetch()) {
        echo $chat_content;
    } else {
        echo "User not found.";
    }

    $stmt->close();
}
$conn->close();
?>