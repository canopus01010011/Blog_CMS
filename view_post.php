<?php
session_start();
require_once 'inc/db.php';

$post_id = $_GET['id'] ?? null;

if (!$post_id) {
    header("Location: index.php");
    exit;
}

// Fetch post and author
$stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    echo "Post not found.";
    exit;
}

// Fetch comments
$commentStmt = $pdo->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? ORDER BY created_at ASC");
$commentStmt->execute([$post_id]);
$comments = $commentStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>
<?php include 'inc\auth.php'; ?>
<?php include 'inc\header.php'; ?>
    <div class="post">
        <h2><?= htmlspecialchars($post['title']) ?></h2>
        <small>By <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?></small>
        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
    </div>

    <div class="comment-box">
        <h3>💬 Comments</h3>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($comment['username']) ?></strong>
                <small><?= $comment['created_at'] ?></small>
                <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form action="comment.php" method="post" class="comment-box">
            <h4>Add a Comment</h4>
            <textarea name="content" rows="4" required></textarea>
            <input type="hidden" name="post_id" value="<?= $post_id ?>">
            <button type="submit">Post Comment</button>
        </form>
    <?php else: ?>
        <p style="text-align:center;">🔒 <a href="login.php">Login</a> to comment.</p>
    <?php endif; ?>
<?php include 'inc\footer.php'; ?>

</body>

</html>