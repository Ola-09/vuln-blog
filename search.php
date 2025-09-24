<?php
// search.php - reflected XSS via the q parameter
$q = $_GET['q'] ?? '';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Search</title><link rel="stylesheet" href="style.css"></head>
<body>
  <h2>Search Posts</h2>
  <form method="get">
    <input name="q" placeholder="Search..." value="<?php echo $q; ?>" />
    <button type="submit">Search</button>
  </form>

  <h3>Results for: <?php echo $q; ?></h3>

  <?php
  // naive search that just echoes results (and is intentionally unsafe)
  $posts_file = __DIR__ . '/data/posts.json';
  if (file_exists($posts_file)) {
    $posts = json_decode(file_get_contents($posts_file), true);
    foreach ($posts as $p) {
        if ($q !== '' && stripos($p['title'] . ' ' . $p['content'], $q) !== false) {
            echo "<div class='result'><a href='post.php?id={$p['id']}'>{$p['title']}</a><div>" . $p['content'] . "</div></div>";
        }
    }
  }
  ?>
  <p><a href="index.php">Back</a></p>
</body>
</html>
