<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($name === '' || $password === '') {
        echo "WARNING - CHAT NOT UPDATED - WRONG CREDENTIALS";
        exit;
    }

    $stmt = $conn->prepare("UPDATE chat_table SET CHAT_CONTENT = ? WHERE NAME = ? AND PASSWORD = ?");
    $stmt->bind_param("sss", $message, $name, $password);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "OK";
    } else {
        $check = $conn->prepare("SELECT NAME FROM chat_table WHERE NAME = ? AND PASSWORD = ?");
        $check->bind_param("ss", $name, $password);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "OK";
        } else {
            echo "WARNING - CHAT NOT UPDATED - WRONG CREDENTIALS";
        }
        $check->close();
    }

    $stmt->close();
}
$conn->close();
?>