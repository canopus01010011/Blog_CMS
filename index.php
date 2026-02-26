<?php
require_once 'inc/db.php';

$stmt = $pdo->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blog - Home</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .post {
            background: white;
            margin: 20px auto;
            max-width: 600px;
            padding: 15px;
            border-radius: 10px;
        }

        .post h3 {
            margin: 0 0 10px;
        }

        .post small {
            color: #555;
        }
    </style>
    <link rel="stylesheet" href="assets/style.css">

</head>

<body>
<?php include 'inc\auth.php'; ?>
<?php include 'inc\header.php'; ?>
    <h2 style="text-align:center;">📝 All Blog Posts</h2>

    <?php foreach ($posts as $post): ?>
        <div class="post">
            <h3><?= htmlspecialchars($post['title']) ?></h3>
            <small>By <?= htmlspecialchars($post['username']) ?> on
                <?= $post['created_at'] ?></small>
            <p><?= nl2br(htmlspecialchars(substr($post['content'], 0, 200))) ?>...</p>
            <a href="view_post.php?id=<?= $post['id'] ?>">Read More</a>
        </div>
<?php endforeach; ?>
<?php include 'inc\footer.php'; ?>

</body>
</html>
