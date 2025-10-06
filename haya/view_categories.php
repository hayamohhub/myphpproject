<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'news_system');

$result = $conn->query("SELECT * FROM categories");

echo "<table border='1'>";
echo "<tr><th>رقم</th><th>اسم الفئة</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "</tr>";
}
echo "</table>";
