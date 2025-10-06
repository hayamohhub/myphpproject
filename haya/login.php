<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'news_system');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $hashed_password, $name);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header('Location: dashboard.php');
            exit;
        } else {
            echo "كلمة المرور غير صحيحة";
        }
    } else {
        echo "الايميل غير موجود";
    }
}
?>

<form method="post">
    الايميل: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit">تسجيل الدخول</button>
</form>
