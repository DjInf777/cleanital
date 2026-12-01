<?php
/**
 * /showcase/socialCard.php
 *
 * Dynamically reads all PHP files in /cards/social
 * and includes them as social link cards in a 2‐per‐row Bootstrap grid.
 */

$socialDir = __DIR__ . '/../cards/social';
// Ensure the directory exists
if (!is_dir($socialDir)) {
    trigger_error("Social directory not found: {$socialDir}", E_USER_WARNING);
    return false;
}

// Grab all PHP files in that directory
$allFiles = scandir($socialDir);
$socialFiles = array_filter($allFiles, function($file) use ($socialDir) {
    $path = $socialDir . '/' . $file;
    return is_file($path) && preg_match('/\.php$/i', $file);
});

// Sort alphabetically (optional)
sort($socialFiles, SORT_NATURAL | SORT_FLAG_CASE);

// Open one row; each icon will be in a .col-6
echo '<div class="row justify-content-center">';
foreach ($socialFiles as $socialFile) {
    // col-6 means two columns per row (12 / 6 = 2)
    echo '<div class="col-6 d-flex justify-content-center mb-3">';
      include $socialDir . '/' . $socialFile;
    echo '</div>';
}
echo '</div>';
?>
