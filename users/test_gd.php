
<?php
if (extension_loaded('gd')) {
    echo "GD Extension is ENABLED!";
} else {
    echo "GD Extension is DISABLED!";
}

echo "<hr>";

if (function_exists('imagecreate')) {
    echo "ImageCreate function is working!";
} else {
    echo "ImageCreate function is NOT working!";
}
?>
