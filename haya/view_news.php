<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'news_system');

$sql = "SELECT news.*, categories.name AS category_name, users.name AS user_name 
        FROM news 
        LEFT JOIN categories ON news.category_id = categories.id
        LEFT JOIN users ON news.user_id = users.id
        WHERE news.deleted = 0";

$result = $conn->query($sql);

echo "<table border='1'>";
echo "<tr><th>عنوان</th><th>الفئة</th><th>المستخدم</th><th>صورة</th><th>تعديل</th><th>حذف</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['category_name']."</td>";
    echo "<td>".$row['user_name']."</td>";
    echo "<td>";
    if ($row['image']) {
        echo "<img src='".$row['image']."' width='100'>";
    }
    echo "</td>";
    echo "<td><a href='edit_news.php?id=".$row['id']."'>تعديل</a></td>";
    echo "<td><a href='delete_news.php?id=".$row['id']."'>حذف</a></td>";
    echo "</tr>";
}
echo "</table>";
