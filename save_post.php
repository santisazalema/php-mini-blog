<?php
// Check if the request method is POST (i.e., the form was submitted)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];

    $posts = [];
    if (file_exists("posts.json")) {
        // Loads existing posts
        $posts = json_decode(file_get_contents("posts.json"), true);
        // If decoding fails or is empty, initialize as an array
        if (!is_array($posts)) {
            $posts = [];
        }
    }

    // The ID is generated using the current timestamp to ensure uniqueness
    $new_id = time(); 
    
    // Adds the new post
    $posts[$new_id] = ["title" => $title, "content" => $content]; 
    
    // Saves the complete array back to the JSON file
    file_put_contents("posts.json", json_encode($posts, JSON_PRETTY_PRINT));

    // Redirects to the homepage
    header("Location: index.php");
    exit;
}
?>