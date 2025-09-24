<?php
// index.php - vulnerable blog homepage (stored XSS via posts)
$posts_file = __DIR__ . '/data/posts.json';
$posts = [];
if (file_exists($posts_file)) {
    $posts = json_decode(file_get_contents($posts_file), true);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>VulnBlog — Learn XSS</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header>
    <h1>VulnBlog</h1>
    <nav>
      <a href="/">Home</a> |
      <a href="/create_post.php">Create Post</a> |
      <a href="/search.php">Search</a> |
      <a href="/profile.php?user=alice">Profile</a> |
      <a href="/rss.php">RSS</a>
    </nav>
  </header>

  <main>
    <section class="intro">
      <h2>Welcome to VulnBlog</h2>
      <p>This intentionally vulnerable blog demonstrates <strong>reflected</strong> and <strong>stored XSS</strong> for learning.</p>
    </section>

    <section class="posts">
      <?php if (empty($posts)): ?>
        <p>No posts yet. <a href="/create_post.php">Create one</a>.</p>
      <?php else: foreach (array_reverse($posts) as $post): ?>
        <article class="post">
          <h3><a href="post.php?id=<?php echo $post['id']; ?>"><?php echo $post['title']; ?></a></h3>
          <div class="meta">By <?php echo $post['author']; ?> — <?php echo $post['date']; ?></div>

          <!-- DANGEROUS: displaying raw post content (stored XSS) -->
          <div class="excerpt"><?php echo $post['content']; ?></div>

          <p><a href="post.php?id=<?php echo $post['id']; ?>">Read more →</a></p>
        </article>
      <?php endforeach; endif; ?>
    </section>
  </main>

  <footer>
    <p>VulnBlog — for safe lab use only.</p>
  </footer>
</body>
</html>
