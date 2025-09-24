<?php
// save_bio.php - store bio unsafely
$user = $_POST['user'] ?? 'guest';
$bio = $_POST['bio'] ?? '';
$profiles_file = __DIR__ . '/data/profiles.json';
$profiles = [];
if (file_exists($profiles_file)) $profiles = json_decode(file_get_contents($profiles_file), true);
$profiles[$user] = ['user'=>$user, 'bio'=>$bio];
file_put_contents($profiles_file, json_encode($profiles, JSON_PRETTY_PRINT));
header('Location: profile.php?user=' . urlencode($user));
