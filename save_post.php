<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" or $content === "") {
        header("Location: new_post.php");
        exit;
    }

    $dataFile = "posts.json";
    $posts = [];

    if (file_exists($dataFile)) {
        $decoded = json_decode(file_get_contents($dataFile), true);
        if (is_array($decoded)) {
            $posts =$decoded;
        }
    }

    $newId = uniqid("post_", true);
    $posts[$newId] = [
        "title" => $title,
        "content" => $content
    ];

    file_put_contents(
        $dataFile,
        json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    header("Location: index.php");
    exit;
}
