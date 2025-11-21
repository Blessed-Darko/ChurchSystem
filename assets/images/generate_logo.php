<?php
// Generate a temporary SVG logo if the image doesn't exist
// This creates a placeholder blue circle with a cross and dove symbol

$image_path = __DIR__ . '/../images/logo.png';
$images_dir = __DIR__ . '/../images';

// Create images directory if it doesn't exist
if (!is_dir($images_dir)) {
    mkdir($images_dir, 0755, true);
}

// Create placeholder PNG if logo doesn't exist
if (!file_exists($image_path)) {
    // Create a simple image with PHP GD
    $image = imagecreatetruecolor(200, 200);
    
    // Colors
    $blue = imagecolorallocate($image, 13, 110, 253);
    $white = imagecolorallocate($image, 255, 255, 255);
    $gold = imagecolorallocate($image, 255, 193, 7);
    $dark_blue = imagecolorallocate($image, 10, 80, 200);
    
    // Fill background
    imagefill($image, 0, 0, $blue);
    
    // Draw circle
    imagefilledellipse($image, 100, 100, 180, 180, $white);
    imagefilledellipse($image, 100, 100, 170, 170, $blue);
    
    // Draw cross (simple)
    imagefilledrectangle($image, 95, 70, 105, 130, $white);
    imagefilledrectangle($image, 70, 95, 130, 105, $white);
    
    // Draw dove shape (simplified as two circles)
    imagefilledellipse($image, 100, 85, 20, 25, $white);
    imagefilledellipse($image, 115, 80, 15, 15, $white);
    
    // Draw gold accent at bottom
    imagefilledellipse($image, 100, 140, 30, 20, $gold);
    
    // Save image
    imagepng($image, $image_path);
    imagedestroy($image);
}
?>
