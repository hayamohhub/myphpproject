<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'news_system');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    // رفع الصورة
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = 'uploads/' . time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $stmt = $conn->prepare("INSERT INTO news (title, category_id, details, image, user_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('sissi', $title, $category_id, $details, $image, $user_id);

    if ($stmt->execute()) {
        echo "تم إضافة الخبر بنجاح";
    } else {
        echo "خطأ: " . $conn->error;
    }
}

$categories = $conn->query("SELECT * FROM categories");
?>

<form method="post" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="title" required><br>
    الفئة: 
    <select name="category_id" required>
        <?php while ($cat = $categories->fetch_assoc()) { ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
        <?php } ?>
    </select><br>
    تفاصيل الخبر:<br>
    <textarea name="details" required></textarea><br>
    صورة الخبر: <input type="file" name="image"><br>
    <button type="submit">إضافة الخبر</button>
</form>
