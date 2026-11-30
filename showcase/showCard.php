<?php
/**
 * showcase/showCard.php
 *
 * Dynamically renders a horizontal, scroll‐snap “card carousel” for either:
 *   • cards/services/*.php   (if $group === 'services')
 *   • cards/company/*.php    (if $group === 'company')
 *
 * USAGE (in index.php):
 *   // Before including this file, set $group = 'services' or 'company'
 *   include __DIR__ . '/showcase/showCard.php';
 */

if (!isset($group) || !in_array($group, ['services','company'], true)) {
    trigger_error(
        "showCard.php: You must set \$group to 'services' or 'company' before including this file.",
        E_USER_WARNING
    );
    return;
}

// 1) Determine the directory where the PHP “card templates” live:
$cardsDir = realpath(__DIR__ . "/../cards/{$group}");
if ($cardsDir === false || !is_dir($cardsDir)) {
    trigger_error("showCard.php: Directory not found: cards/{$group}", E_USER_WARNING);
    return;
}

// 2) Gather all *.php filenames (e.g. carpet.php, about.php, partners.php, etc.)
$files = [];
foreach (scandir($cardsDir) as $f) {
    if (substr(strtolower($f), -4) === '.php') {
        $files[] = $f;
    }
}
sort($files, SORT_NATURAL | SORT_FLAG_CASE);

// 3) Loop through each file and output a “col-3” flex‐item for each card:
foreach ($files as $file) {
    // slug = filename without .php (e.g. 'carpet', 'about')
    $slug  = pathinfo($file, PATHINFO_FILENAME);
    // Title for overlay/text: "Carpet" or "About"
    $title = ucwords(str_replace(['-','_'], ' ', $slug));

    // Build the link: ?section=services&showcase=services/carpet#conshowcase
    $href = '?section=' . urlencode($group)
          . '&showcase=' . urlencode("{$group}/{$slug}")
          . '#conshowcase';

    // 4) Determine the image path based on $group
    $imgHtml = '';
    if ($group === 'services') {
        // Pull from imgs/serv/{slug}.jpg
        $imgRelPath = "imgs/serv/{$slug}.jpg";
        $absolute   = realpath(__DIR__ . "/../{$imgRelPath}");
        if ($absolute && file_exists($absolute)) {
            $imgHtml  = "<img src=\"{$imgRelPath}\" alt=\"{$title}\" class=\"service-image img-fluid\">\n";
        }
    } else { // $group === 'company'
        // Pull from imgs/company/{slug}.jpg
        $imgRelPath = "imgs/company/{$slug}.jpg";
        $absolute   = realpath(__DIR__ . "/../{$imgRelPath}");
        if ($absolute && file_exists($absolute)) {
            $imgHtml  = "<img src=\"{$imgRelPath}\" alt=\"{$title}\" class=\"company-image img-fluid\">\n";
        }
    }

    // 5) Output the flex‐item wrapper + card container:
    echo '<div class="col-3">';
      // Wrap the card in an <a> so clicking loads the detail view
      echo "<a href=\"{$href}\" class=\"text-decoration-none\">";
        // .box-servicecard is your shared wrapper (applies box‐shadow, border‐radius, etc.)
        echo '<div class="box-servicecard">';
          // If we found an image, echo it
          if ($imgHtml !== '') {
              echo $imgHtml;
          }
          // Always echo the overlayed title
          echo "<div class=\"showcase-print\">{$title}</div>";
        echo '</div>'; // /.box-servicecard
      echo '</a>';
    echo '</div>'; // /.col-3
}
