<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'news_system');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param('s', $name);

    if ($stmt->execute()) {
        echo "تم إضافة الفئة بنجاح";
    } else {
        echo "حدث خطأ: " . $conn->error;
    }
}
?>

<form method="post">
    اسم الفئة: <input type="text" name="name" required><br>
    <button type="submit">إضافة</button>
</form>
