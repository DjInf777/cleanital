<?php
/**
 * showcase/companyCard.php
 *
 * Dynamically includes every PHP file in cards/company/, 
 * inserting their contents under the “Company Information” section.
 *
 * USAGE (in index.php):
 *    <?php include __DIR__ . '/showcase/companyCard.php'; ?>
 */

$companyDir = realpath(__DIR__ . "/../cards/company");
if ($companyDir === false || !is_dir($companyDir)) {
    trigger_error("companyCard.php: Directory not found: cards/company", E_USER_WARNING);
    return;
}

// Gather all .php files in cards/company (sorted alphabetically):
$files = [];
foreach (scandir($companyDir) as $f) {
    if (substr(strtolower($f), -4) === '.php') {
        $files[] = $f;
    }
}
sort($files, SORT_NATURAL | SORT_FLAG_CASE);

// Loop through each file and include it:
foreach ($files as $file) {
    // Build the full path, then include it
    $fullPath = $companyDir . "/" . $file;
    if (file_exists($fullPath)) {
        include $fullPath;
    }
}
