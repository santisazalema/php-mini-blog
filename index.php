<?php

$posts = [];

// Check if the posts data file exists

if (file_exists("posts.json")) {

    // Decode the JSON data into a PHP associative array

    $posts = json_decode(file_get_contents("posts.json"), true);

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Mini Blog in PHP</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container"> <h1>Mini Blog in PHP</h1>

        <a href="new_post.php">➕ New Post</a>

        <hr>

        <?php if (empty($posts)): ?>

            <p>No posts available yet.</p>

        <?php else: ?>

            <?php foreach ($posts as $id => $post): ?>

                <h2><a href="post.php?id=<?= $id ?>"><?= htmlspecialchars($post['title']) ?></a></h2>

                <p><?= nl2br(htmlspecialchars(substr($post['content'], 0, 100))) ?>...</p>

                <hr>

            <?php endforeach; ?>

        <?php endif; ?>

    </div> </body>

</html>

