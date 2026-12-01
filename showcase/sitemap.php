<?php
// 1. Locate all card files in /cards/<group>/*.php
$cardsDir = __DIR__ . '/../cards';
$files    = glob($cardsDir . '/*/*.php');

// 2. Build an array of [url => label]
$items = [];
foreach ($files as $file) {
    // e.g. /path/to/cards/services/window-cleaning.php
    $relPath = str_replace($cardsDir . '/', '', $file); // services/window-cleaning.php
    list($group, $fileName) = explode('/', $relPath, 2);
    $slug  = pathinfo($fileName, PATHINFO_FILENAME);
    $url   = 'index.php?showcase=' . urlencode("{$group}/{$slug}");
    // now label is just the file name, human-friendly
    $label = ucwords(str_replace(['-', '_'], ' ', $slug));
    $items[$url] = $label;
}

// 3. Sort items alphabetically by label (optional)
asort($items, SORT_NATURAL | SORT_FLAG_CASE);

// 4. Determine how many columns (e.g., 3 columns)
$total    = count($items);
$perCol   = max(1, ceil($total / 3)); // ensure at least 1 item per column
$columns  = array_chunk($items, $perCol, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Showcase Sitemap</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
  <!-- Make sure temp25.css is loaded after Bootstrap -->
  <link rel="stylesheet" href="temp25.css">
</head>
<body>
  <div class="container py-5">

    <?php if ($total === 0): ?>
      <p>No card files found in your <code>cards/</code> directory.</p>
    <?php else: ?>
      <div class="row sitemap">
        <?php foreach ($columns as $col): ?>
          <div class="col-md-4 sitemap-col">
            <ul class="list-unstyled">
              <?php foreach ($col as $href => $label): ?>
                <li class="mb-2">
                  <!-- Use <h5> to ensure font-size is smaller than <p> -->
                  <h5 class="sitemap-link">
                    <a href="<?= htmlspecialchars($href, ENT_QUOTES) ?>">
                      <?= htmlspecialchars($label, ENT_QUOTES) ?>
                    </a>
                  </h5>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
