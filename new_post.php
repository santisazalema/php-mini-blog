<!DOCTYPE html>
<html>
<head>
    <title>New Post</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container"> <h1>Create New Post</h1>
        <form action="save_post.php" method="POST">
            <label>Title:</label><br>
            <input type="text" name="title" required><br><br>
            <label>Content:</label><br>
            <textarea name="content" rows="6" cols="40" required></textarea><br><br>
            <button type="submit">Save</button>
        </form>
        <br>
        <a href="index.php">⬅ Go Back</a>
    </div> </body>
</html>