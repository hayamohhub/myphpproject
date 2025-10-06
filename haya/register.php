<?php
// اتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "news_db");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);
    if ($stmt->execute()) {
        echo "تم إنشاء الحساب بنجاح";
    } else {
        echo "حدث خطأ";
    }
}
?>

<form method="POST">
    الاسم: <input type="text" name="name" required><br>
    الايميل: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit">تسجيل</button>
</form>
