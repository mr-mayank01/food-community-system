<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'receiver') {
    header("Location: ../login.php");
    exit();
}

$current_user = $_SESSION['user_id']; // Receiver ki ID
$other_user_id = intval($_GET['donor']); // Donor ki ID jo URL se aa rahi hai
$food_id = intval($_GET['food']);

$food_res = mysqli_query($conn, "SELECT title FROM food_items WHERE id='$food_id'");
$food = mysqli_fetch_assoc($food_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat with Donor</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f2f5; margin: 0; }
        .chat-container { max-width: 500px; margin: 20px auto; background: #fff; height: 90vh; display: flex; flex-direction: column; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .chat-header { background: #1abc9c; color: white; padding: 15px; display: flex; align-items: center; gap: 10px; }
        .messages-area { flex: 1; overflow-y: auto; padding: 20px; background: #e5ddd5; display: flex; flex-direction: column; }
        
        .message-wrapper { display: flex; margin-bottom: 10px; width: 100%; }
        .message-content { max-width: 75%; padding: 8px 12px; border-radius: 12px; font-size: 14px; position: relative; }
        .me { justify-content: flex-end; }
        .me .message-content { background: #dcf8c6; border-bottom-right-radius: 2px; }
        .other { justify-content: flex-start; }
        .other .message-content { background: white; border-bottom-left-radius: 2px; }
        .time { font-size: 10px; opacity: 0.5; text-align: right; margin-top: 4px; }

        .input-area { padding: 15px; background: #f0f0f0; display: flex; gap: 10px; }
        .input-area input { flex: 1; border: none; padding: 10px 15px; border-radius: 20px; outline: none; }
        .input-area button { background: #1abc9c; color: white; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">
        <i class="fas fa-arrow-left" onclick="window.history.back()"></i>
        <div>
            <div style="font-weight: 700;"><?= htmlspecialchars($food['title']) ?></div>
            <small>Donor (ID: <?= $other_user_id ?>)</small>
        </div>
    </div>

    <div class="messages-area" id="chatArea"></div>

    <form class="input-area" method="POST" action="/food_community_system/chat_system/send_message.php">
        <input type="hidden" name="receiver_id_to_send" value="<?= $other_user_id ?>">
        <input type="hidden" name="food_id" value="<?= $food_id ?>">
        
        <input type="text" name="message" placeholder="Ask for pickup details..." required autocomplete="off">
        <button type="submit"><i class="fas fa-paper-plane"></i></button>
    </form>
</div>

<script>
    function loadMessages() {
        // IMPORTANT: Fetch mein 'donor' aur 'receiver' wahi honi chahiye jo database columns hain
        const donorID = <?= $other_user_id ?>; 
        const receiverID = <?= $current_user ?>;
        const foodID = <?= $food_id ?>;

        const url = `/food_community_system/chat_system/fetch_message.php?donor=${donorID}&receiver=${receiverID}&food=${foodID}`;

        fetch(url)
            .then(r => r.text())
            .then(data => {
                const area = document.getElementById("chatArea");
                if(area && area.innerHTML !== data) {
                    area.innerHTML = data;
                    area.scrollTop = area.scrollHeight;
                }
            });
    }
    setInterval(loadMessages, 2000);
    loadMessages();
</script>
</body>
</html>