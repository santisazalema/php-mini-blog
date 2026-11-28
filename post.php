<?php
$posts = [];
// Check if the posts data file exists
if (file_exists("posts.json")) {
    // Decode the JSON data into a PHP associative array
    $posts = json_decode(file_get_contents("posts.json"), true);
}
// Gets the post ID from the URL
$id = $_GET["id"] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if ($id !== null && isset($posts[$id])): ?>
            <h1><?= htmlspecialchars($posts[$id]['title']) ?></h1>
            <p><?= nl2br(htmlspecialchars($posts[$id]['content'])) ?></p>
            <br>
            <a href="index.php">⬅ Go Back</a> | 
            <a href="delete.php?id=<?= $id ?>" 
               onclick="return confirm('Are you sure you want to delete this post?');" 
               style="color: #dc3545; text-decoration: none; font-weight: bold;">
               🗑️ Delete Post
            </a>
        <?php else: ?>
            <p>Post not found.</p>
            <br>
            <a href="index.php">⬅ Go Back</a>
        <?php endif; ?>
    </div>
</body>
</html>