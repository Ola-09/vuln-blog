<?php
// rss.php - raw feed (demonstrates another content sink)
header('Content-Type: application/xml; charset=utf-8');
$posts_file = __DIR__ . '/data/posts.json';
$posts = [];
if (file_exists($posts_file)) $posts = json_decode(file_get_contents($posts_file), true);
echo "<?xml version=\"1.0\"?>\n<rss version=\"2.0\"><channel>\n";
echo "<title>VulnBlog Feed</title>\n<link>http://localhost:8000/</link>\n";
foreach(array_reverse($posts) as $p) {
    // DANGEROUS: content included raw inside XML
    echo "<item>\n<title>" . htmlspecialchars($p['title']) . "</title>\n";
    echo "<description><![CDATA[" . $p['content'] . "]]></description>\n";
    echo "<link>http://localhost:8000/post.php?id={$p['id']}</link>\n</item>\n";
}
echo "</channel></rss>";
