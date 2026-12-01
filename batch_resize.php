<?php
/**
 * batch_resize.php
 *
 * Batch‐process all images in an input directory (imgs/serv), resize them to a uniform max width/height,
 * set JPEG quality, and (if Imagick is available) set DPI metadata.  Results are saved in imgs/serv_resized.
 *
 * USAGE:
 *   1. Put this file in your project’s root (e.g. alongside index.php).
 *   2. Adjust the $config array below to match your folder names and desired sizes.
 *   3. Open “https://your-domain.com/batch_resize.php” in a browser, or run “php batch_resize.php” on CLI.
 *   4. Watch the output messages in-browser or in the console—when it finishes, check imgs/serv_resized/.
 */

set_time_limit(0);
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ─── CONFIGURATION ────────────────────────────────────────────────────────────
$config = [
    // Relative (or absolute) path to the folder with your original service images:
    'input_dir'    => __DIR__ . '/imgs/serv',
    // Where to put the processed images (will be created if it doesn’t exist):
    'output_dir'   => __DIR__ . '/imgs/serv_resized',
    // Maximum dimensions (pixels) to constrain each image within:
    'max_width'    => 247,
    'max_height'   => 180,
    // JPEG quality (0–100). 90–95 yields high quality with reasonable file sizes.
    'jpeg_quality' => 90,
    // Desired DPI (x, y). Only applied if Imagick is available.
    'dpi'          => [300, 300],
];


// ────────────────────────────────────────────────────────────────────────────────

// 1) Check that the input folder exists:
if (!is_dir($config['input_dir'])) {
    die("ERROR: Input directory not found: {$config['input_dir']}\n");
}

// 2) Ensure the output folder exists (or create it):
if (!is_dir($config['output_dir'])) {
    if (!mkdir($config['output_dir'], 0755, true)) {
        die("ERROR: Could not create output directory: {$config['output_dir']}\n");
    }
}

// 3) Decide whether Imagick is available:
$use_imagick = extension_loaded('imagick');
if ($use_imagick) {
    echo "INFO: Using Imagick for high-quality resizing & DPI metadata.\n";
} else {
    echo "INFO: Imagick NOT found; falling back to GD for resizing (no DPI metadata).\n";
}

// 4) Fetch all image files in the input directory:
$allFiles = scandir($config['input_dir']);
$images = array_filter($allFiles, function($f) {
    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg','jpeg','png','bmp','tif','tiff'], true);
});

// 5) Loop through each image and process it:
foreach ($images as $file) {
    $srcPath = $config['input_dir'] . '/' . $file;
    $baseName = pathinfo($file, PATHINFO_FILENAME);
    // Always save as .jpg in the output folder:
    $dstPath = $config['output_dir'] . '/' . $baseName . '.jpg';

    try {
        if ($use_imagick) {
            // ─── Imagick path ─────────────────────────────────────────────────
            $img = new Imagick($srcPath);

            // 1) Convert any PNG/transparency to a solid RGB background (white):
            if ($img->getImageAlphaChannel() || $img->getImageFormat() === 'PNG') {
                $img = $img->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
                $img->setImageFormat('jpeg');
            }

            // 2) Resize (maintaining aspect ratio) so neither dimension exceeds max:
            $img->thumbnailImage(
                $config['max_width'],
                $config['max_height'],
                true // the third argument = “fit within these dimensions”
            );

            // 3) Set DPI metadata:
            // NOTE: setImageResolution() sets the dpx/dpx.  setResolutionUnit() → 1=inches.
            $img->setImageResolution($config['dpi'][0], $config['dpi'][1]);
            $img->setResolution($config['dpi'][0], $config['dpi'][1]); 
            $img->setImageUnits(Imagick::RESOLUTION_PIXELSPERINCH);

            // 4) Set JPEG quality & write to disk:
            $img->setImageCompressionQuality($config['jpeg_quality']);
            if (!$img->writeImage($dstPath)) {
                throw new Exception("Imagick: Failed to write {$dstPath}");
            }
            $img->clear();
            $img->destroy();
        } else {
            // ─── GD path ─────────────────────────────────────────────────────────
            // Load the source image into GD:
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            switch ($ext) {
                case 'jpg':
                case 'jpeg':
                    $srcImg = imagecreatefromjpeg($srcPath);
                    break;
                case 'png':
                    $srcImg = imagecreatefrompng($srcPath);
                    break;
                case 'bmp':
                    $srcImg = imagecreatefrombmp($srcPath);
                    break;
                case 'tif':
                case 'tiff':
                    // Some GD builds can’t handle TIFF—skip if unsupported.
                    echo "WARN: Skipping TIFF (not supported by GD): {$file}\n";
                    continue 2;
                default:
                    echo "WARN: Unsupported extension “{$ext}” for GD: {$file}\n";
                    continue 2;
            }

            if (!$srcImg) {
                echo "WARN: Could not open (GD) {$srcPath}\n";
                continue;
            }

            // Get original dimensions:
            $origW = imagesx($srcImg);
            $origH = imagesy($srcImg);

            // Compute new dimensions, preserving aspect ratio:
            $ratio = min(
                $config['max_width'] / $origW,
                $config['max_height'] / $origH,
                1  // never upscale: if the image is already smaller, keep its size
            );
            $newW = (int)($origW * $ratio);
            $newH = (int)($origH * $ratio);

            // Create a blank truecolor image at newW × newH:
            $dstImg = imagecreatetruecolor($newW, $newH);
            // If source is PNG, preserve alpha by a white background:
            $white = imagecolorallocate($dstImg, 255, 255, 255);
            imagefill($dstImg, 0, 0, $white);

            // Resample (resize) the source into the destination:
            imagecopyresampled(
                $dstImg, $srcImg,
                0, 0, 0, 0,
                $newW, $newH,
                $origW, $origH
            );

            // Save as JPEG at specified quality:
            if (!imagejpeg($dstImg, $dstPath, $config['jpeg_quality'])) {
                echo "ERROR: GD failed to save {$dstPath}\n";
            }
            // Clean up GD resources:
            imagedestroy($srcImg);
            imagedestroy($dstImg);
        }

        echo "OK: Processed {$file} → {$dstPath}\n";

    } catch (Exception $e) {
        echo "ERROR: {$file} → “{$e->getMessage()}”\n";
    }
}

echo "\nDONE: All images processed. Check {$config['output_dir']}\n";
