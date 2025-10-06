<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $conn = new mysqli('localhost', 'root', '', 'news_system');

    $id = $_GET['id'];
    $stmt = $conn->prepare("UPDATE news SET deleted = 1 WHERE id = ?");
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        header('Location: view_news.php');
        exit;
    } else {
        echo "حدث خطأ.";
    }
}
