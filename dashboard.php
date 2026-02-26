<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'inc/db.php';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Blog CMS</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'inc\auth.php'; ?>
<?php include 'inc\header.php'; ?>
<div class="container">
    <div class="dashboard-header">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
        <div class="dashboard-links">
            <a class="btn" href="create_post.php">➕ Create New Post</a>
            <a class="btn" href="index.php">📚 View All Posts</a>
            <a class="btn logout" href="logout.php">🚪 Log Out</a>
        </div>
    </div>

    <h3>Your Posts</h3>
    <div class="post-list">
        <?php if (empty($posts)): ?>
            <p>No posts yet.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <strong><?= htmlspecialchars($post['title']) ?></strong>
                    <div class="post-actions">
                        <a class="btn small" href="edit_post.php?id=<?= $post['id'] ?>">✏️ Edit</a>
                        <a class="btn small danger" href="delete_post.php?id=<?= $post['id'] ?>" onclick="return confirm('Delete this post?')">🗑️ Delete</a>
                        <a class="btn small view" href="view_post.php?id=<?= $post['id'] ?>">👁️ View</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php include 'inc\footer.php'; ?>

</body>
</html>
