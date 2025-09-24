<?php
// create_post.php - simple post creation (no sanitization)
$posts_file = __DIR__ . '/data/posts.json';
if (!is_dir(__DIR__ . '/data')) mkdir(__DIR__ . '/data', 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posts = [];
    if (file_exists($posts_file)) $posts = json_decode(file_get_contents($posts_file), true);

    $id = time() . rand(100,999);
    $post = [
        'id' => $id,
        'title' => $_POST['title'] ?? 'Untitled',
        'author' => $_POST['author'] ?? 'anon',
        // NOTE: content is saved raw (stored XSS)
        'content' => $_POST['content'] ?? '',
        'date' => date('Y-m-d H:i:s'),
    ];
    $posts[] = $post;
    file_put_contents($posts_file, json_encode($posts, JSON_PRETTY_PRINT));
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Post</title><link rel="stylesheet" href="style.css"></head>
<body>
  <h2>Create Post</h2>
  <form method="post">
    <label>Author: <input name="author" /></label><br/>
    <label>Title: <input name="title" /></label><br/>
    <label>Content (HTML allowed):<br/>
      <textarea name="content" rows="10" cols="80"></textarea>
    </label><br/>
    <button type="submit">Save Post</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
