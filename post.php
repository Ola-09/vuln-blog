<?php
// post.php - single post view + comment form (stored XSS via comments)
$id = $_GET['id'] ?? '';
$posts_file = __DIR__ . '/data/posts.json';
$comments_file = __DIR__ . '/data/comments.json';
$posts = [];
$comments = [];

if (file_exists($posts_file)) $posts = json_decode(file_get_contents($posts_file), true);
if (file_exists($comments_file)) $comments = json_decode(file_get_contents($comments_file), true);

// find post
$post = null;
foreach ($posts as $p) if ($p['id'] == $id) { $post = $p; break; }
if (!$post) {
    http_response_code(404);
    echo "Post not found. <a href='index.php'>Back</a>";
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title><?php echo $post['title']; ?></title><link rel="stylesheet" href="style.css"></head>
<body>
  <article>
    <h1><?php echo $post['title']; ?></h1>
    <div class="meta">By <?php echo $post['author']; ?> — <?php echo $post['date']; ?></div>

    <!-- DANGEROUS: raw content -->
    <div class="content"><?php echo $post['content']; ?></div>
  </article>

  <section class="comments">
    <h3>Comments</h3>
    <?php
      $post_comments = [];
      foreach ($comments as $c) if ($c['post_id'] == $post['id']) $post_comments[] = $c;
      if(empty($post_comments)) echo "<p>No comments yet.</p>";
      foreach($post_comments as $c) {
        // DANGEROUS: displaying comment text raw (stored XSS)
        echo "<div class='comment'><strong>{$c['author']}</strong> said:<div>{$c['text']}</div></div>";
      }
    ?>
    <h4>Leave a comment</h4>
    <form method="post" action="save_comment.php">
      <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>" />
      <label>Name: <input name="author" /></label><br/>
      <label>Comment (HTML allowed):<br/>
        <textarea name="text" rows="5" cols="60"></textarea>
      </label><br/>
      <button type="submit">Submit Comment</button>
    </form>
  </section>

  <p><a href="index.php">Back</a></p>
</body>
</html>
