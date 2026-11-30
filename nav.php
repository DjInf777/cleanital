<?php
/**
 * nav.php
 * Dynamically generates the main navigation bar by scanning content directories.
 */

// Helper: scan a directory for PHP files and build menu items
function buildMenuItems($dir, $urlBuilder = null, $labelCallback = null) {
    $items = [];
    if (!is_dir($dir)) {
        return $items;
    }
    $files = array_filter(scandir($dir), function($file) use ($dir) {
        return is_file("{$dir}/{$file}") && preg_match('/\.php$/i', $file);
    });
    sort($files, SORT_NATURAL | SORT_FLAG_CASE);
    foreach ($files as $file) {
        $name = pathinfo($file, PATHINFO_FILENAME);
        // Label
        $label = $labelCallback
            ? call_user_func($labelCallback, $name)
            : ucwords(str_replace(['-', '_'], ' ', $name));
        // URL
        if ($urlBuilder) {
            $url = call_user_func($urlBuilder, $name);
        } else {
            // Default to page-{name}.php
            $url = "page-{$name}.php";
        }
        $items[] = [ 'url' => $url, 'label' => $label ];
    }
    return $items;
}

?>
<!-- Navigation Bar -->
<nav>
    <ul class="nav">
        <!-- Home -->
        <li><a href="index.php">Home</a></li>

        <!-- Company Dropdown -->
        <?php
        $companyDir = __DIR__ . '/cards/company';
        $companyMenu = buildMenuItems(
            $companyDir,
            function($name) {
                $path = "company/{$name}";
                return "index.php?showcase=" . urlencode($path) . "#conshowcase";
            }
        );
        if (!empty($companyMenu)): ?>
        <li class="dropdown">
            <a href="#" aria-haspopup="true" aria-expanded="false">Company</a>
            <ul class="dropdown-menu">
                <?php foreach ($companyMenu as $item): ?>
                <li>
                    <a href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['label']) ?></a>
                </li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endif; ?>

        <!-- Services Dropdown -->
        <?php
        $servicesDir = __DIR__ . '/cards/services';
        $servicesMenu = buildMenuItems(
            $servicesDir,
            function($name) {
                $path = "services/{$name}";
                return "index.php?showcase=" . urlencode($path) . "#conshowcase";
            }
        );
        if (!empty($servicesMenu)): ?>
        <li class="dropdown">
            <a href="#" aria-haspopup="true" aria-expanded="false">Services</a>
            <ul class="dropdown-menu">
                <?php foreach ($servicesMenu as $item): ?>
                <li>
                    <a href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['label']) ?></a>
                </li>
                <?php endforeach; ?>
            </ul>
        </li>
        <?php endif; ?>

        <!-- Static Links -->
        <li><a href="index.php#clients-heading">Our Clients</a></li>
        <li><a href="https://cleanital.com/crp/index.php?module=ext/public/form&id=2">Career</a></li>
        <li><a href="https://cleanital.com/crp/index.php">Log in</a></li>

        <!-- Mobile Toggle -->
        <li>
            <a href="javascript:void(0);" class="icon" onclick="toggleMenu()">
                <span id="menu-icon">Menu</span>
            </a>
        </li>
    </ul>
</nav>

<!-- Nav script -->
<script src="functions/nav.js"></script>
