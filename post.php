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
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container"> <?php if ($id !== null && isset($posts[$id])): ?>
            <h1><?= htmlspecialchars($posts[$id]['title']) ?></h1>
            <p><?= nl2br(htmlspecialchars($posts[$id]['content'])) ?></p>
        <?php else: ?>
            <p>Post not found.</p>
        <?php endif; ?>
        <br>
        <a href="index.php">⬅ Go Back</a>
    </div> </body>
</html>