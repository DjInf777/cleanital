<?php
// index.php
// ─── Error Handling Configuration ────────────────────────────────────────────
// Disable on-screen error display (for production)
ini_set('display_errors', 0);
// Enable error logging
ini_set('log_errors', 1);
// Log file will be located at /path/to/your/project/error.log
ini_set('error_log', __DIR__ . '/error.log');
// Report all types of errors (they will be logged, not displayed)
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Preconnect to CDNs -->
  <link rel="preconnect" href="https://cdn.jsdelivr.net" />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" />
<!-- Favicon -->
  <link rel="icon" type="image/jpeg" href="imgs/favicon.jpg" />


  <!-- SEO Meta -->
  <meta name="description" content="Cleanital is your one-stop shop for all your cleaning needs, offering top-notch facility services and janitorial solutions to meet your commercial and residential cleaning demands." />
  <meta name="keywords" content="Cleanital, facility services, janitorial, commercial cleaning, residential cleaning, cleaning services" />

  <!-- Open Graph / Twitter Cards -->
  <meta property="og:title" content="Cleanital – Janitorial & Facility Services" />
  <meta property="og:description" content="Top-notch facility services and janitorial solutions for commercial and residential spaces." />
  <meta property="og:image" content="/assets/social-preview.jpg" />
  <meta name="twitter:card" content="summary_large_image" />

  <title>Cleanital</title>

  <!-- Styles (versioned for cache busting) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="temp25.css?v=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="functions/scroll.js" defer></script>
  <script src="cleanital-schema.js" defer></script>
</head>
<body>

  <!-- Header -->
  <header class="header mb-3">
    <div class="container-fluid">
      <h1 class="visually-hidden">Cleanital</h1>
      <div class="row">
        <div class="col-12 conlogo" aria-label="Cleanital logo">
          <?php include __DIR__ . '/header/conlogo.php'; ?>
        </div>
        <div class="col-12 contitle" aria-label="Site title">
          <?php include __DIR__ . '/header/contitle.php'; ?>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 conad">
          <div class="box"><?php include __DIR__ . '/header/conad.php'; ?></div>
        </div>
        <div class="col-12 col-md-6 concontact">
          <div class="box"><?php include __DIR__ . '/header/concontact.php'; ?></div>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation -->
  <nav aria-label="Main navigation" class="conmenu mb-4">
    <div class="container-fluid">
      <?php include __DIR__ . '/nav.php'; ?>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="main">
    <div class="container-fluid">

      <!-- =============================
           SHOWCASE SECTION (conshowcase)
           ============================= -->
      <section id="conshowcase" class="conshowcase mb-5">
        <div class="row">
          <div class="col-12">

            <?php
            // Always wrap whatever we include inside <div class="box">…</div>
            echo '<div class="box">';
            
            // Determine which detail or feature to show
            $raw   = $_GET['showcase'] ?? '';
            $clean = str_replace(['..','\\'], '', $raw);
            $parts = explode('/', $clean, 2);

            if (count($parts) === 2) {
                // Expecting “services/slug” or “company/slug”
                list($grp, $slug) = $parts;
                $detailFile = __DIR__ . "/cards/{$grp}/{$slug}.php";

                if (in_array($grp, ['services','company'], true) && file_exists($detailFile)) {
                    include $detailFile;
                } else {
                    // Invalid or missing → fallback to feature
                    include __DIR__ . '/cards/feature.php';
                }
            } else {
                // No ?showcase=… query → show default feature
                include __DIR__ . '/cards/feature.php';
            }

            echo '</div>'; // close .box for either detail or feature
            ?>

          </div> <!-- /.col-12 -->
        </div> <!-- /.row -->
      </section> <!-- /#conshowcase -->


<!-- =========================
     SERVICES SCROLL‐CAROUSEL
     ========================= -->
<section class="service mb-5" aria-labelledby="services-heading">
  <div class="container-fluid">
    <h2 id="services-heading" class="text-center mb-4">Our Services</h2>

    <!-- Replace .row with .scroll-container -->
    <div class="scroll-container" id="service-scroll">
      <?php
      // Pass $group to showCard.php as before
      $group = 'services';
      include __DIR__ . '/showcase/showCard.php';
      ?>
    </div>
  </div>
</section>

<!-- ==============================
     COMPANY INFORMATION SCROLL‐CAROUSEL
     ============================== -->
<section class="company mb-5" aria-labelledby="about-heading">
  <div class="container-fluid">
    <h2 id="about-heading" class="text-center mb-4">Company Information</h2>

    <!-- Replace .row with .scroll-container -->
    <div class="scroll-container" id="company-scroll">
      <?php
      $group = 'company';
      include __DIR__ . '/showcase/showCard.php';
      ?>
    </div>
  </div>
</section>


  <!-- =========================
       CLIENTS SECTION
       ========================= -->
    <section class="client mb-5" aria-labelledby="clients-heading">
        <div class="container-fluid">
            <h2 id="clients-heading" class="text-center mb-4">Our Clients</h2>
            <div class="scroll-container">
                <div class="col-12 conclient">
                    <?php include __DIR__ . '/showcase/clientCard.php'; ?>
                </div>
            </div>
        </div>
    </section>

  <!-- =========================
       SOCIAL FOLLOW SECTION
       ========================= -->
  <section class="consocial-container mb-5" aria-labelledby="follow-heading">
    <div class="container-fluid">
      <h2 id="follow-heading" class="text-center mb-4">Follow Us</h2>
      <div class="row">
        <div class="consocial">
          <?php include __DIR__ . '/showcase/socialCard.php'; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================
       FOOTER / SITEMAP
       ========================= -->
  <footer class="footer py-5" aria-labelledby="sitemap-heading">
    <div class="container-fluid">
      <h2 id="sitemap-heading" class="text-center mb-4">Sitemap</h2>
      <div class="row">
        <div class="consitemap">
          <?php include __DIR__ . '/showcase/sitemap.php'; ?>
        </div>
      </div>
    </div>
  </footer>

 <script src="functions/scroll.js"></script>

  <!-- Click‐and‐drag snippet for horizontal dragging -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.scroll-container').forEach(slider => {
        let isDown = false, startX, scrollLeft;
        slider.addEventListener('mousedown', e => {
          isDown = true;
          slider.classList.add('active');
          startX = e.pageX - slider.offsetLeft;
          scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
          isDown = false;
          slider.classList.remove('active');
        });
        slider.addEventListener('mouseup', () => {
          isDown = false;
          slider.classList.remove('active');
        });
        slider.addEventListener('mousemove', e => {
          if (!isDown) return;
          e.preventDefault();
          const x = e.pageX - slider.offsetLeft;
          const walk = (x - startX) * 1.5; // adjust scroll speed
          slider.scrollLeft = scrollLeft - walk;
        });
      });
    });
  </script>
</body>
</html>
