<?php
// profile.php - stored user bio (dangerous if bio contains HTML)
$user = $_GET['user'] ?? 'guest';
$profiles_file = __DIR__ . '/data/profiles.json';
$profiles = [];
if (file_exists($profiles_file)) $profiles = json_decode(file_get_contents($profiles_file), true);

// make a profile if missing
if (!isset($profiles[$user])) {
    $profiles[$user] = [
        'user' => $user,
        // default bio includes raw HTML capability (stored XSS if edited)
        'bio' => "<p>Hello, I'm {$user}.</p>"
    ];
    file_put_contents($profiles_file, json_encode($profiles, JSON_PRETTY_PRINT));
}

$bio = $profiles[$user]['bio'];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Profile: <?php echo $user; ?></title><link rel="stylesheet" href="style.css"></head>
<body>
  <h2>Profile: <?php echo $user; ?></h2>

  <!-- DANGEROUS: displaying bio raw -->
  <div class="bio"><?php echo $bio; ?></div>

  <h3>Edit bio</h3>
  <form method="post" action="save_bio.php">
    <input type="hidden" name="user" value="<?php echo htmlspecialchars($user); ?>" />
    <textarea name="bio" rows="6" cols="60"><?php echo $bio; ?></textarea><br/>
    <button type="submit">Save Bio</button>
  </form>

  <p><a href="index.php">Back</a></p>
</body>
</html>
