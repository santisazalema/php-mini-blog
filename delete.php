<?php
$id = $_GET["id"] ?? null;
$dataFile = "posts.json";

if ($id !== null && file_exists($dataFile)) {
    $posts = json_decode(file_get_contents($dataFile), true) ?? [];

    if (isset($posts[$id])) {
        unset($posts[$id]);
        // Reindexar el array para evitar huecos en los indices del JSON
        $posts = array_values($posts);
        file_put_contents($dataFile, json_encode($posts, JSON_PRETTY_PRINT), LOCK_EX);
    }
}

header("Location: index.php");
exit;