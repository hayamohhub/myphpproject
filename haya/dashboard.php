<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

echo "مرحباً " . $_SESSION['user_name'];
?>

<ul>
    <li><a href="add_category.php">إضافة فئة</a></li>
    <li><a href="view_categories.php">عرض الفئات</a></li>
    <li><a href="view_news.php">عرض جميع الأخبار</a></li>
    <li><a href="add_news.php">إضافة خبر</a></li>
    <li><a href="deleted_news.php">عرض الأخبار المحذوفة</a></li>
</ul>
