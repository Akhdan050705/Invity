<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

$action = isset($_POST['action']) ? $_POST['action'] : '';

// 1. KIRIM PESAN
if ($action == 'send') {
    $order_id = $_POST['order_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $sender = $_POST['sender']; // 'user' atau 'admin'

    if (!empty($message)) {
        $query = "INSERT INTO chat_messages (order_id, sender_type, message) VALUES ('$order_id', '$sender', '$message')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }
    exit;
}

// 2. AMBIL PESAN (LOAD CHAT)
if ($action == 'fetch') {
    $order_id = $_POST['order_id'];
    
    $query = "SELECT * FROM chat_messages WHERE order_id = '$order_id' ORDER BY created_at ASC";
    $result = mysqli_query($conn, $query);
    
    $chats = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $chats[] = $row;
    }
    
    echo json_encode($chats);
    exit;
}
?>