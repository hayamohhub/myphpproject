<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'news_system');

if (!isset($_GET['id'])) {
    die("لا يوجد خبر محدد");
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = 'uploads/' . time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
        $stmt = $conn->prepare("UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?");
        $stmt->bind_param('sissi', $title, $category_id, $details, $image, $id);
    } else {
        $stmt = $conn->prepare("UPDATE news SET title=?, category_id=?, details=? WHERE id=?");
        $stmt->bind_param('sisi', $title, $category_id, $details, $id);
    }

    if ($stmt->execute()) {
        header('Location: view_news.php');
        exit;
    } else {
        echo "خطأ في التحديث.";
    }
}

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

$categories = $conn->query("SELECT * FROM categories");
?>

<form method="post" enctype="multipart/form-data">
    عنوان الخبر: <input type="text" name="title" value="<?php echo $news['title']; ?>" required><br>
    الفئة: 
    <select name="category_id" required>
        <?php while ($cat = $categories->fetch_assoc()) { ?>
            <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $news['category_id']) echo 'selected'; ?>><?php echo $cat['name']; ?></option>
        <?php } ?>
    </select><br>
    تفاصيل الخبر:<br>
    <textarea name="details" required><?php echo $news['details']; ?></textarea><br>
    صورة الخبر: <input type="file" name="image"><br>
    <?php if ($news['image']) { ?>
        <img src="<?php echo $news['image']; ?>" width="100"><br>
    <?php } ?>
    <button type="submit">تحديث الخبر</button>
</form>
