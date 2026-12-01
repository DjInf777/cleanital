<?php
/**
 * showcase/clientCard.php
 *
 * Scans the `cards/clients/` directory for all `*.php` files:
 *   • Derives a slug (filename without .php), e.g. "acme"
 *   • Looks for a logo under `imgs/logos/{slug}.png` or `.jpg`
 *   • Renders each client as a Bootstrap column with a clickable logo.
 *
 * USAGE (in index.php):
 *    <?php include __DIR__ . '/showcase/clientCard.php'; ?>
 */

$group = 'clients';

// 1) Locate the directory that holds all the PHP card templates for clients:
$cardsDir = realpath(__DIR__ . "/../cards/{$group}");
if ($cardsDir === false || !is_dir($cardsDir)) {
    trigger_error("clientCard.php: Directory not found: cards/{$group}", E_USER_WARNING);
    return;
}

// 2) Gather all .php filenames in that directory (e.g. acme.php, globex.php, etc.)
$files = [];
foreach (scandir($cardsDir) as $f) {
    if (substr(strtolower($f), -4) === '.php') {
        $files[] = $f;
    }
}
sort($files, SORT_NATURAL | SORT_FLAG_CASE);

// 3) Loop through each client file and output its logo card:
foreach ($files as $file) {
    // Slug = filename without .php (e.g. "acme")
    $slug  = pathinfo($file, PATHINFO_FILENAME);
    // Title for alt text ("Acme" instead of "acme")
    $title = ucwords(str_replace(['-','_'], ' ', $slug));

    // Build a link target if clicking the logo should load details:
    $href = '?showcase=' . urlencode("{$group}/{$slug}") . '#conshowcase';

    // By default, try .png first, then .jpg:
    $logoPathPng = realpath(__DIR__ . "/../imgs/logos/{$slug}.png");
    $logoPathJpg = realpath(__DIR__ . "/../imgs/logos/{$slug}.jpg");
    $logoRel     = '';

    if ($logoPathPng && file_exists($logoPathPng)) {
        $logoRel = "imgs/logos/{$slug}.png";
    } elseif ($logoPathJpg && file_exists($logoPathJpg)) {
        $logoRel = "imgs/logos/{$slug}.jpg";
    }

    // If no logo file found, skip rendering this card:
    if ($logoRel === '') {
        continue;
    }

    // 4) Output the column + clickable logo:
    echo '<div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4">';
      echo "<a href=\"{$href}\" class=\"text-decoration-none\">";

        // Container for each client logo
        echo '<div class="box-clientcard">';
          echo "<img src=\"{$logoRel}\" alt=\"{$title} logo\" class=\"client-logo img-fluid\">";
        echo '</div>'; // /.box-clientcard

      echo '</a>';
    echo '</div>';
}
