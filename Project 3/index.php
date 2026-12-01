<?php
require_once 'db.php';

$users = [];
$sql = "SELECT NAME FROM chat_table";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row['NAME'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IT202 Project 3 - Simple AJAX Chat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 680px;
            margin: 30px auto;
            background-color: #f4f6f9;
        }
        .header-box {
            background-color: #e8eef5;
            border: 2px solid #4a6b82;
            padding: 12px 15px;
            margin-bottom: 15px;
            font-weight: bold;
            color: #1f4e78;
        }
        .section-box {
            background-color: #fff5eb;
            border: 2px solid #4a6b82;
            padding: 18px;
            margin-bottom: 15px;
        }
        .form-row {
            margin-bottom: 10px;
        }
        label {
            display: inline-block;
            width: 230px;
            font-weight: bold;
            color: #2e7d32;
        }
        input[type="text"], input[type="password"] {
            width: 220px;
            padding: 6px;
            border: 1px solid #4a6b82;
            font-size: 14px;
        }
        textarea {
            width: 100%;
            height: 110px;
            padding: 8px;
            margin-top: 8px;
            border: 1px solid #4a6b82;
            box-sizing: border-box;
            font-size: 14px;
            resize: vertical;
        }
        button {
            padding: 12px 18px;
            margin-left: 15px;
            border-radius: 50%;
            border: 2px solid #4a6b82;
            background-color: #ffffff;
            color: #2e7d32;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #e8f5e9;
        }
        #warningSpan {
            display: block;
            margin-top: 8px;
            color: #c62828;
            font-weight: bold;
            min-height: 20px;
        }
    </style>
</head>
<body>

    <!-- Chapter 1: Current Users -->
    <div class="header-box">
        LIST CURRENT NAMES IN DATABASE CHAT TABLE: 
        <span style="color: #000; font-weight: normal;">
            <?php echo !empty($users) ? implode(", ", array_map('htmlspecialchars', $users)) : "No users found"; ?>
        </span>
    </div>

    <!-- Chapter 2: Send Message -->
    <div class="section-box">
        <div class="form-row">
            <label for="senderName">ENTER YOUR NAME:</label>
            <input type="text" id="senderName" placeholder="e.g., joe">
        </div>
        <div class="form-row">
            <label for="senderPass">ENTER YOUR PASSWORD:</label>
            <input type="password" id="senderPass" placeholder="e.g., 007">
        </div>

        <label style="width: 100%; margin-top: 6px;" for="senderMessage">CONTENT TRANSMITTED AS TYPED:</label>
        <textarea id="senderMessage" onkeyup="sendChat()" placeholder="Type your message here..."></textarea>

        <span id="warningSpan"></span>
    </div>

    <!-- Chapter 3: Listen for Messages -->
    <div class="section-box">
        <div class="form-row">
            <label for="targetName">ENTER VALID NAME TO CHAT WITH:</label>
            <input type="text" id="targetName" placeholder="e.g., moe">
            <button type="button" onclick="retrieveChat()">listen</button>
        </div>

        <textarea id="receivedMessage" readonly placeholder="Chat retrieved from named person goes here..."></textarea>
    </div>

    <script>
    
        let http1 = new XMLHttpRequest();

        function sendChat() {
            const name = document.getElementById("senderName").value.trim();
            const password = document.getElementById("senderPass").value.trim();
            const message = document.getElementById("senderMessage").value;

            http1.open("POST", "update_chat.php", true);
            http1.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            http1.onreadystatechange = function () {
                if (http1.readyState === 4 && http1.status === 200) {
                    const response = http1.responseText.trim();
                    const warningSpan = document.getElementById("warningSpan");
                    if (response !== "OK") {
                        warningSpan.textContent = response;
                    } else {
                        warningSpan.textContent = "";
                    }
                }
            };

            const params = "name=" + encodeURIComponent(name) +
                           "&password=" + encodeURIComponent(password) +
                           "&message=" + encodeURIComponent(message);
            http1.send(params);
        }


        let http2 = new XMLHttpRequest();

        function retrieveChat() {
            const target = document.getElementById("targetName").value.trim();
            if (target === "") {
                document.getElementById("receivedMessage").value = "";
                return;
            }

            http2.open("GET", "get_chat.php?name=" + encodeURIComponent(target), true);

            http2.onreadystatechange = function () {
                if (http2.readyState === 4 && http2.status === 200) {
                    document.getElementById("receivedMessage").value = http2.responseText;
                }
            };

            http2.send();
        }

        function pollChat() {
            retrieveChat();
            setTimeout(pollChat, 1500);
        }

        window.onload = function () {
            pollChat();
        };
    </script>

</body>
</html>