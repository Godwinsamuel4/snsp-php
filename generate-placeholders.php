
<?php
// Simple placeholder image generator
function createPlaceholder($width, $height, $text, $filename) {
    $image = imagecreate($width, $height);
    $bg_color = imagecolorallocate($image, 200, 200, 200);
    $text_color = imagecolorallocate($image, 100, 100, 100);
    
    imagestring($image, 5, ($width - strlen($text) * 10) / 2, ($height - 15) / 2, $text, $text_color);
    imagejpeg($image, $filename, 80);
    imagedestroy($image);
}

// Create missing placeholder images
createPlaceholder(400, 300, 'CEO Photo', 'assets/images/ceo-oluwaseun.jpg');
createPlaceholder(600, 400, 'Office Interior', 'assets/images/office-interior.jpg');
createPlaceholder(400, 250, 'Top Destinations', 'assets/images/blog-destinations.jpg');
createPlaceholder(400, 250, 'Travel Tips', 'assets/images/blog-tips.jpg');
createPlaceholder(400, 250, 'African Tourism', 'assets/images/blog-africa.jpg');

echo "Placeholder images generated successfully!";
?>
