<?php
session_start();
require_once 'inc/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $errors[] = "All fields are required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $content]);
        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        form { background: white; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; }
        .error { color: red; }
    </style>

</head>
<body>
<?php include 'inc\auth.php'; ?>
<?php include 'inc\header.php'; ?>
<h2 style="text-align:center;">Create New Post</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post">
    <input type="text" name="title" placeholder="Post Title" required value="<?= htmlspecialchars($title ?? '') ?>">
    <textarea name="content" rows="8" placeholder="Post Content" required><?= htmlspecialchars($content ?? '') ?></textarea>
    <button type="submit">Publish</button>
</form>
<?php include 'inc\footer.php'; ?>

</body>
</html>
