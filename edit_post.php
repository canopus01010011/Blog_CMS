<?php
session_start();
require_once 'inc/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$post_id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->execute([$post_id, $_SESSION['user_id']]);
$post = $stmt->fetch();

if (!$post) {
    echo "You cannot edit this post.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $updateStmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        $updateStmt->execute([$title, $content, $post_id]);
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>
    <?php include 'inc\auth.php'; ?>
    <?php include 'inc\header.php'; ?>
<h2>Edit Post</h2>
<form method="post">
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
    <textarea name="content" rows="8" required><?= htmlspecialchars($post['content']) ?></textarea>
    <button type="submit">Update</button>
</form>
<?php include 'inc\footer.php'; ?>

</body>
</html>
