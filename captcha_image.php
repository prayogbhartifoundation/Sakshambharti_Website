<?php
/**
 * captcha_image.php — Dynamic CAPTCHA Image Endpoint
 * Generates an obfuscated visual challenge with noise lines and background dots.
 */

// Disable error output in image stream
ini_set('display_errors', 0);
error_reporting(0);

require_once __DIR__ . '/includes/security.php';

$form_name = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['form'] ?? 'default');
$code = sb_generate_captcha($form_name);

$width  = 160;
$height = 50;

if (extension_loaded('gd')) {
    header('Content-Type: image/png');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $im = imagecreatetruecolor($width, $height);

    // Color palette
    $bg_color       = imagecolorallocate($im, 245, 247, 250);
    $text_color     = imagecolorallocate($im, 26, 34, 66);      // Dark navy
    $accent_color   = imagecolorallocate($im, 244, 160, 32);    // Gold / Orange
    $grid_color     = imagecolorallocate($im, 220, 226, 235);
    $noise_color    = imagecolorallocate($im, 180, 195, 215);

    imagefill($im, 0, 0, $bg_color);

    // Background grid / noise lines
    for ($i = 0; $i < 6; $i++) {
        imagesetthickness($im, random_int(1, 2));
        $line_color = ($i % 2 === 0) ? $grid_color : $noise_color;
        imageline($im, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $line_color);
    }

    // Noise dots
    for ($i = 0; $i < 120; $i++) {
        imagesetpixel($im, random_int(0, $width), random_int(0, $height), $noise_color);
    }

    // Render characters
    $font_size = 5; // Built-in GD font (1 to 5)
    $char_width = imagefontwidth($font_size);
    $char_height = imagefontheight($font_size);
    $total_width = strlen($code) * ($char_width + 12);
    $start_x = (int)(($width - $total_width) / 2);

    for ($i = 0; $i < strlen($code); $i++) {
        $char = $code[$i];
        $x = $start_x + ($i * ($char_width + 14)) + random_int(-2, 2);
        $y = (int)(($height - $char_height) / 2) + random_int(-4, 4);

        // Character color alternate
        $c = ($i % 2 === 0) ? $text_color : $accent_color;
        imagechar($im, $font_size, $x, $y, $char, $c);
    }

    // Foreground wave line
    imagesetthickness($im, 1);
    for ($x = 0; $x < $width - 1; $x++) {
        $y1 = (int)(sin($x / 10) * 5 + ($height / 2));
        $y2 = (int)(sin(($x + 1) / 10) * 5 + ($height / 2));
        imageline($im, $x, $y1, $x + 1, $y2, $accent_color);
    }

    imagepng($im);
    imagedestroy($im);
    exit;
} else {
    // Fallback SVG rendering
    header('Content-Type: image/svg+xml');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">';
    $svg .= '<rect width="100%" height="100%" fill="#f8fafc" stroke="#e2e8f0"/>';
    
    // Noise lines
    for ($i = 0; $i < 5; $i++) {
        $x1 = random_int(0, $width);
        $y1 = random_int(0, $height);
        $x2 = random_int(0, $width);
        $y2 = random_int(0, $height);
        $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="#cbd5e1" stroke-width="1.5"/>';
    }

    $chars = str_split($code);
    $step = $width / (count($chars) + 1);
    foreach ($chars as $idx => $char) {
        $cx = (int)(($idx + 1) * $step);
        $cy = random_int(30, 36);
        $rot = random_int(-15, 15);
        $col = ($idx % 2 === 0) ? '#1a2242' : '#f4a020';
        $svg .= '<text x="' . $cx . '" y="' . $cy . '" font-family="monospace" font-size="24" font-weight="bold" fill="' . $col . '" transform="rotate(' . $rot . ' ' . $cx . ' ' . $cy . ')">' . htmlspecialchars($char) . '</text>';
    }

    $svg .= '</svg>';
    echo $svg;
    exit;
}
