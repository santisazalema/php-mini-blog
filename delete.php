<?php
$id =$_GET["id"] ?? null;
$dataFile = "posts.json";

if ($id !== null && file_exists($dataFile)) {
    $posts = json_decode(file_get_contents($dataFile), true);

    if (is_array($posts) && isset($posts[$id])) {
        unset($posts[$id]);
        file_put_contents(
            $dataFile,
            json_encode($posts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }
}

header("Location: index.php");
exit;
