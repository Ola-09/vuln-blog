<?php
// save_comment.php - store comments unsafely
$comments_file = __DIR__ . '/data/comments.json';
if (!is_dir(__DIR__ . '/data')) mkdir(__DIR__ . '/data', 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comments = [];
    if (file_exists($comments_file)) $comments = json_decode(file_get_contents($comments_file), true);

    $comment = [
        'id' => time() . rand(10,99),
        'post_id' => $_POST['post_id'] ?? '',
        'author' => $_POST['author'] ?? 'anon',
        // DANGEROUS: saving raw comment text (stored XSS)
        'text' => $_POST['text'] ?? '',
        'date' => date('Y-m-d H:i:s')
    ];
    $comments[] = $comment;
    file_put_contents($comments_file, json_encode($comments, JSON_PRETTY_PRINT));
    header('Location: post.php?id=' . urlencode($comment['post_id']));
    exit;
}
header('Location: index.php');
